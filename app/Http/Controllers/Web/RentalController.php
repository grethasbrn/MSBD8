<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\RentalOrderService;
use App\Services\RentalReturnService;
use App\Support\DbErrors;
use App\Support\Validasi;
use Carbon\Carbon;
use DomainException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Alur rental untuk pelanggan dan staf:
 *   /rental                     : katalog barang + pilih tanggal sewa + ringkasan biaya
 *   /rental/pesanan/{code}      : detail pesanan rental, unggah DP/pelunasan, batalkan
 *   /rental/pesanan/{code}/pengembalian : pencatatan pengembalian (Owner/Korlap/Helper)
 *
 * Semua aturan bisnis divalidasi ulang di database; galat PostgreSQL
 * diterjemahkan menjadi pesan Bahasa Indonesia.
 */
class RentalController extends Controller
{
    private const TZ = 'Asia/Jakarta';

    public function __construct(
        private RentalOrderService $rental,
        private RentalReturnService $returns,
    ) {}

    /* -------------------------------------------------------------- Katalog */

    public function index(Request $request)
    {
        [$mulai, $selesai] = $this->rentangTanggal($request);

        return view('rental.katalog', [
            'barang'  => $this->rental->katalog($mulai, $selesai),
            'kuota'   => $this->rental->kalenderKuota(now(self::TZ)->toDateString(), now(self::TZ)->copy()->addDays(13)->toDateString()),
            'mulai'   => $mulai,
            'selesai' => $selesai,
        ]);
    }

    /** Ringkasan biaya untuk halaman katalog (JSON). */
    public function quote(Request $request)
    {
        $d = $request->validate([
            'items'    => 'required|array|min:1',
            'start_date' => 'required|date_format:Y-m-d',
            'end_date'   => 'required|date_format:Y-m-d',
        ]);

        try {
            $quote = $this->rental->quote($d['items'], $d['start_date'], $d['end_date']);
        } catch (Throwable $e) {
            return response()->json([
                'ok'      => false,
                'message' => $this->pesanGalat($e),
            ], 422);
        }

        return response()->json(['ok' => true, 'quote' => $quote]);
    }

    /* ------------------------------------------------------------ Pemesanan */

    public function store(Request $request)
    {
        $d = $request->validate([
            'items'            => 'required|array|min:1',
            'items.*.item_id'  => 'required|integer|exists:inventory_items,id',
            'items.*.quantity' => 'required|integer|min:1|max:100',
            'start_date'       => 'required|date_format:Y-m-d',
            'end_date'         => 'required|date_format:Y-m-d|after_or_equal:start_date',
            'notes'            => 'nullable|string|max:1000',
            'payment_method'   => 'required|in:transfer,qris,ewallet',
            'dp_amount'        => 'nullable|numeric|min:1',
            'proof'            => 'required|file|mimes:jpg,jpeg,png,webp,heic,heif,pdf|max:10240',
        ], Validasi::pesan(), Validasi::nama() + [
            'start_date' => 'Tanggal mulai sewa',
            'end_date'   => 'Tanggal selesai sewa',
            'items'      => 'Barang sewa',
        ]);

        [$mulai, $selesai] = $this->rentangTanggal($request, $d['start_date'], $d['end_date']);
        if ($mulai < now(self::TZ)->toDateString()) {
            throw ValidationException::withMessages([
                'start_date' => 'Tanggal mulai sewa tidak boleh di masa lalu.',
            ]);
        }

        $order = $this->terjemahkan(fn () => \App\Support\Tx::run($request->user(), function () use ($request, $d, $mulai, $selesai) {
            $order = $this->rental->create($request->user(), [
                'items'      => $d['items'],
                'start_date' => $mulai,
                'end_date'   => $selesai,
                'notes'      => isset($d['notes']) ? trim($d['notes']) : null,
            ]);

            $this->rental->uploadDpProof(
                $order,
                $request->user(),
                $request->file('proof'),
                $d['payment_method'],
                isset($d['dp_amount']) ? (float) $d['dp_amount'] : null,
            );

            return $order;
        }));

        return redirect()
            ->route('rental.show', ['code' => $order->code])
            ->with('status', 'Pesanan rental dibuat. Bukti DP rental menunggu verifikasi Owner.');
    }

    /* --------------------------------------------------------------- Detail */

    public function show(Request $request, string $code)
    {
        $order = Order::query()->where('code', $code)->firstOrFail();

        abort_unless(
            (int) $order->customer_id === (int) $request->user()->id
                || $this->bolehRekamPengembalian($request->user(), $order),
            404,
        );

        $order->load([
            'rentals.inventoryItem',
            'rentals.returns.returnedBy',
            'payments' => fn ($q) => $q->orderByDesc('id'),
        ]);

        $dpPending   = $order->payments->where('type', 'rental_dp')->where('status', 'pending')->isNotEmpty();
        $lunasPending = $order->payments->where('type', 'rental_pelunasan')->where('status', 'pending')->isNotEmpty();

        return view('rental.show', [
            'order'      => $order,
            'dibayar'    => $this->rental->rentalPaid($order),
            'sisa'       => $this->rental->remaining($order),
            'minDp'      => $this->rental->minDp($order),
            'bisaDp'     => $order->status === 'pending_verification'
                            && !$order->payments->contains(fn ($p) => $p->type === 'rental_dp' && $p->status === 'verified')
                            && !$dpPending,
            'bisaLunas'  => in_array($order->status, ['approved', 'completed'], true)
                            && !$lunasPending
                            && $this->rental->remaining($order) > 0,
            'bisaBatalkan' => $order->status === 'pending_verification'
                            && $order->lunas_at === null,
            'bolehRekamKembali' => $this->bolehRekamPengembalian($request->user(), $order),
        ]);
    }

    /* ------------------------------------------------------------ Pembayaran */

    public function uploadPembayaran(Request $request, string $code)
    {
        $order = Order::query()->where('code', $code)->firstOrFail();
        abort_unless($order->customer_id === $request->user()->id || $request->user()->role === 'owner', 404);

        $d = $request->validate([
            'type'           => 'required|in:rental_dp,rental_pelunasan',
            'payment_method' => 'required|in:transfer,qris,ewallet',
            'amount'         => 'nullable|numeric|min:1',
            'proof'          => 'required|file|mimes:jpg,jpeg,png,webp,heic,heif,pdf|max:10240',
        ], Validasi::pesan(), Validasi::nama() + ['type' => 'Jenis pembayaran']);

        $this->terjemahkan(function () use ($request, $order, $d) {
            if ($d['type'] === 'rental_dp') {
                $this->rental->uploadDpProof(
                    $order, $request->user(), $request->file('proof'),
                    $d['payment_method'],
                    isset($d['amount']) ? (float) $d['amount'] : null,
                );
                return;
            }

            $this->rental->uploadPelunasan(
                $order, $request->user(), $request->file('proof'),
                $d['payment_method'],
                isset($d['amount']) ? (float) $d['amount'] : null,
            );
        });

        return back()->with('status', 'Bukti pembayaran rental terkirim dan menunggu verifikasi Owner.');
    }

    /* ----------------------------------------------------------- Pembatalan */

    public function batalkan(Request $request, string $code)
    {
        $order = Order::query()->where('code', $code)->firstOrFail();
        abort_unless($order->customer_id === $request->user()->id || $request->user()->role === 'owner', 404);

        $d = $request->validate(['reason' => 'required|string|min:5|max:500']);

        $this->terjemahkan(fn () => $this->rental->cancel($order, $request->user(), $d['reason']));

        return back()->with('status', 'Pesanan rental dibatalkan. Kuota rental tanggal terkait telah dilepas.');
    }

    /* -------------------------------------------------------- Pengembalian */

    public function catatPengembalian(Request $request, string $code)
    {
        $order = Order::query()->where('code', $code)->firstOrFail();
        abort_unless($this->bolehRekamPengembalian($request->user(), $order), 404);

        $d = $request->validate([
            'returns'                   => 'required|array|min:1',
            'returns.*.order_rental_id' => 'required|integer|min:1',
            'returns.*.quantity'        => 'nullable|integer|min:1',
            'returns.*.condition'       => 'nullable|in:baik,rusak,hilang',
            'returns.*.notes'           => 'nullable|string|max:1000',
        ]);

        $returns = [];
        foreach ($d['returns'] as $entry) {
            if (empty($entry['quantity'])) {
                continue; // baris tanpa jumlah dilewati
            }
            if (empty($entry['condition'])) {
                throw ValidationException::withMessages([
                    'returns' => 'Pilih kondisi untuk setiap barang yang dikembalikan.',
                ]);
            }
            $returns[] = [
                'order_rental_id' => (int) $entry['order_rental_id'],
                'quantity'        => (int) $entry['quantity'],
                'condition'       => $entry['condition'],
                'notes'           => $entry['notes'] ?? null,
            ];
        }

        if ($returns === []) {
            throw ValidationException::withMessages([
                'returns' => 'Isi minimal satu jumlah barang yang dikembalikan.',
            ]);
        }

        $order = $this->terjemahkan(fn () => $this->returns->record($order, $request->user(), $returns));

        return back()->with(
            'status',
            $order->status === 'completed'
                ? 'Seluruh barang rental sudah direkonsiliasi. Pesanan selesai.'
                : 'Pengembalian barang rental berhasil dicatat.'
        );
    }

    /* --------------------------------------------------------------- Bantu */

    /** Jalankan aksi dan terjemahkan galat database menjadi pesan validasi. */
    private function terjemahkan(callable $aksi): mixed
    {
        try {
            return $aksi();
        } catch (DomainException $e) {
            throw ValidationException::withMessages(['umum' => $e->getMessage()]);
        } catch (QueryException $e) {
            throw ValidationException::withMessages(['umum' => $this->pesanGalat($e)]);
        }
    }

    private function pesanGalat(Throwable $e): string
    {
        return DbErrors::message($e)
            ?? (method_exists($e, 'getMessage') && $e instanceof DomainException ? $e->getMessage() : 'Terjadi kesalahan. Coba beberapa saat lagi.');
    }

    /** Rentang tanggal dari query/input, dengan nilai bawaan besok s/d besok+2. */
    private function rentangTanggal(Request $request, ?string $mulai = null, ?string $selesai = null): array
    {
        $mulai   = $mulai   ?? $request->query('start_date', now(self::TZ)->copy()->addDay()->toDateString());
        $selesai = $selesai ?? $request->query('end_date', now(self::TZ)->copy()->addDays(3)->toDateString());

        try {
            $a = Carbon::createFromFormat('Y-m-d', $mulai, self::TZ);
            $b = Carbon::createFromFormat('Y-m-d', $selesai, self::TZ);
        } catch (Throwable) {
            $a = now(self::TZ)->copy()->addDay();
            $b = now(self::TZ)->copy()->addDays(3);
        }

        if ($b->lt($a)) {
            [$a, $b] = [$b, $a];
        }

        return [$a->toDateString(), $b->toDateString()];
    }

    private function bolehRekamPengembalian($user, Order $order): bool
    {
        if ($user->role === 'owner') {
            return true;
        }

        return $order->assignments()
            ->where('user_id', $user->id)
            ->whereIn('role', ['korlap', 'helper'])
            ->where('status', 'diterima')
            ->exists();
    }
}

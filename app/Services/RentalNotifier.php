<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Notifikasi rental kepada Owner (dan pelanggan terkait).
 *
 * Semua notifikasi ditulis ke tabel app_notifications sehingga muncul di
 * dashboard Owner, konsisten dengan alur notifikasi yang sudah ada.
 * Dipanggil DI DALAM transaksi yang sama dengan perubahan datanya, sehingga
 * notifikasi tidak pernah "kabur" ketika transaksi dibatalkan.
 */
class RentalNotifier
{
    private const PEMBATAYAN = [
        'rental_dp'       => 'DP Rental',
        'rental_pelunasan' => 'Pelunasan Rental',
        'dp'              => 'DP',
        'pelunasan'       => 'Pelunasan',
    ];

    private function kirim(array $userIds, string $judul, string $isi, ?int $orderId = null): void
    {
        foreach ($userIds as $userId) {
            AppNotification::create([
                'user_id'  => $userId,
                'title'    => $judul,
                'body'     => $isi,
                'type'     => 'rental',
                'order_id' => $orderId,
            ]);
        }
    }

    private function owners(): array
    {
        return User::query()
            ->where('role', 'owner')
            ->where('is_active', true)
            ->pluck('id')
            ->all();
    }

    private function jenisPembayaran(Payment $payment): string
    {
        return self::PEMBATAYAN[$payment->type] ?? ucfirst((string) $payment->type);
    }

    /* --------------------------------------------------- Owner */

    /** Pesanan rental baru dibuat pelanggan — menunggu verifikasi DP rental. */
    public function rentalBaru(Order $order): void
    {
        $rincian = $order->rentals()
            ->get(['item_name_snapshot', 'quantity'])
            ->map(fn ($r) => "{$r->item_name_snapshot} x{$r->quantity}")
            ->implode(', ');

        $this->kirim(
            $this->owners(),
            'Pesanan rental baru',
            sprintf(
                '%s memesan rental %s (Rp %s) untuk %s s/d %s. Menunggu verifikasi DP rental.',
                optional($order->customer)->name ?? 'Pelanggan',
                $rincian,
                number_format((float) $order->rentals_total, 0, ',', '.'),
                optional($order->rentals()->min('start_date'))->format('d-m-Y') ?? '-',
                optional($order->rentals()->max('end_date'))->format('d-m-Y') ?? '-',
            ),
            $order->id,
        );
    }

    /** Pelanggan mengunggah bukti pembayaran rental — perlu diverifikasi Owner. */
    public function pembayaranMenunggu(Payment $payment): void
    {
        $order = $payment->order;

        $this->kirim(
            $this->owners(),
            'Pembayaran rental menunggu verifikasi',
            sprintf(
                'Bukti %s sebesar Rp %s untuk pesanan rental %s menunggu verifikasi Anda.',
                $this->jenisPembayaran($payment),
                number_format((float) $payment->amount, 0, ',', '.'),
                $order->code ?? '-',
            ),
            $order->id ?? null,
        );
    }

    /** Pengembalian barang rental dicatat (sebagian atau seluruh). */
    public function pengembalianDicatat(Order $order, bool $selesai): void
    {
        if ($selesai) {
            $this->kirim(
                $this->owners(),
                'Barang rental telah direkonsiliasi',
                sprintf(
                    'Seluruh barang rental pesanan %s sudah dikembalikan.%s',
                    $order->code,
                    $order->status === 'completed' ? ' Pesanan selesai.' : '',
                ),
                $order->id,
            );
            return;
        }

        $this->kirim(
            $this->owners(),
            'Pengembalian barang rental dicatat',
            sprintf('Sebagian barang rental pesanan %s sudah dikembalikan.', $order->code),
            $order->id,
        );
    }

    /* ------------------------------------------------ Pelanggan */

    private function pelanggan(Order $order): array
    {
        return $order->customer_id ? [$order->customer_id] : [];
    }

    public function pembayaranTerverifikasi(Payment $payment): void
    {
        $order = $payment->order;

        $rentalMandiriDisetujui = (
            $payment->type === 'rental_dp'
            && $order->package_id === null
            && $order->status === 'approved'
        );

        $judul = $rentalMandiriDisetujui
            ? 'DP rental diverifikasi, pesanan disetujui'
            : 'Pembayaran rental diverifikasi';

        $isi = $rentalMandiriDisetujui
            ? sprintf(
                'DP Rental Rp %s untuk pesanan rental %s telah diverifikasi. Pesanan Anda sekarang disetujui. Terima kasih.',
                number_format((float) $payment->amount, 0, ',', '.'),
                $order->code ?? '-',
            )
            : sprintf(
                '%s Rp %s untuk pesanan rental %s telah diverifikasi. Terima kasih.',
                $this->jenisPembayaran($payment),
                number_format((float) $payment->amount, 0, ',', '.'),
                $order->code ?? '-',
            );

        $this->kirim(
            $this->pelanggan($order),
            $judul,
            $isi,
            $order->id ?? null,
        );
    }

    public function pembayaranDitolak(Payment $payment, string $alasan): void
    {
        $order = $payment->order;

        $this->kirim(
            $this->pelanggan($order),
            'Pembayaran rental ditolak',
            sprintf(
                '%s Rp %s untuk pesanan rental %s ditolak. Alasan: %s. Silakan unggah ulang bukti.',
                $this->jenisPembayaran($payment),
                number_format((float) $payment->amount, 0, ',', '.'),
                $order->code ?? '-',
                $alasan,
            ),
            $order->id ?? null,
        );
    }

    /* --------------------------------------------------- Keduanya */

    public function rentalDibatalkan(Order $order): void
    {
        $penerima = array_values(array_unique(array_merge(
            $this->owners(),
            $this->pelanggan($order),
        )));

        $this->kirim(
            $penerima,
            'Pesanan rental dibatalkan',
            sprintf(
                'Pesanan rental %s dibatalkan. Alasan: %s. Kuota rental untuk tanggal terkait sudah dilepas.',
                $order->code,
                $order->cancel_reason ?? '-',
            ),
            $order->id,
        );
    }
}

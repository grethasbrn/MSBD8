<?php

namespace Tests\Feature;

use App\Models\InventoryItem;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Services\RentalOrderService;
use App\Services\RentalReturnService;
use App\Support\DbErrors;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Throwable;
use Tests\TestCase;

/**
 * Test seluruh alur rental:
 *   perhitungan harga → pemesanan (stok & kuota) → pembayaran DP →
 *   pelunasan & lunas → pengembalian barang → penyelesaian → pembatalan →
 *   pemisahan kuota rental vs kuota acara → notifikasi Owner → API.
 *
 * MEMBUTUHKAN DATABASE TESTING POSTGRESQL yang telah dimuat skema dasar
 * (migrasi proyek Anda sudah memuatnya). Uji dijalankan dengan
 * RefreshDatabase agar tidak menyisakan data.
 */
class RentalFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $pelanggan;
    private InventoryItem $barang;
    private RentalOrderService $rental;
    private RentalReturnService $pengembalian;

    protected function setUp(): void
    {
        parent::setUp();

        // Pastikan fungsi dasar (02) dan modul rental (05) benar-benar ada.
        $this->pastikanFungsiDatabase();

        $this->owner        = $this->buatUser('owner', 'owner-selftest@example.test');
        $this->pelanggan    = $this->buatUser('customer', 'cust-selftest@example.test');
        $this->barang       = $this->buatBarang(stok: 4, harga: 25000);
        $this->rental       = app(RentalOrderService::class);
        $this->pengembalian = app(RentalReturnService::class);
    }

    /* ================================================================ Util */

    private function pastikanFungsiDatabase(): void
    {
        $adaSetting = DB::selectOne("select to_regprocedure('fn_setting(text)') is not null as ada")->ada;
        if (!$adaSetting && File::exists(database_path('sql/02_functions_triggers.sql'))) {
            DB::unprepared((string) File::get(database_path('sql/02_functions_triggers.sql')));
        }

        $adaRental = DB::selectOne("select to_regprocedure('fn_rental_quote(jsonb,date,date)') is not null as ada")->ada;
        if (!$adaRental && File::exists(database_path('sql/05_rental_module.sql'))) {
            // Nilai enum harus dikomit sebelum dipakai.
            foreach (['rental_dp', 'rental_pelunasan'] as $nilai) {
                DB::statement("ALTER TYPE payment_type ADD VALUE IF NOT EXISTS '{$nilai}'");
            }
            DB::unprepared((string) File::get(database_path('sql/05_rental_module.sql')));
        }
    }

    private function buatUser(string $peran, string $email): User
    {
        return User::create([
            'name'     => ucfirst($peran) . ' Selftest',
            'email'    => $email,
            'phone'    => '62' . random_int(81100000000, 89999999999),
            'password' => 'rahasia123',
            'role'     => $peran,
            'is_active' => true,
        ]);
    }

    private function buatBarang(int $stok = 4, float $harga = 25000): InventoryItem
    {
        return InventoryItem::create([
            'code'           => 'ST-' . random_int(10000, 99999),
            'name'           => 'Gitar Selftest',
            'category'       => 'alat_musik',
            'status'         => 'tersedia',
            'stock_quantity' => $stok,
            'rental_price'   => $harga,
        ]);
    }

    private function besok(int $tambah = 1): string
    {
        return now('Asia/Jakarta')->copy()->addDays($tambah)->toDateString();
    }

    private function buatPesananRental(int $jumlah = 2, int $mulaiH = 1, int $selesaiH = 3): Order
    {
        return $this->rental->create($this->pelanggan, [
            'items'      => [['item_id' => $this->barang->id, 'quantity' => $jumlah]],
            'start_date' => $this->besok($mulaiH),
            'end_date'   => $this->besok($selesaiH),
        ]);
    }

    /** Jalankan callable, harapkan ditolak; kembalikan pesan galatnya. */
    private function galat(callable $aksi, string $berisi = ''): string
    {
        $pesan = null;
        try {
            $aksi();
            $this->fail('Seharusnya ditolak' . ($berisi !== '' ? " (mengandung: {$berisi})" : '') . '.');
        } catch (\PHPUnit\Framework\AssertionFailedError $e) {
            throw $e;
        } catch (Throwable $e) {
            $pesan = DbErrors::message($e) ?? ($e instanceof DomainException ? $e->getMessage() : null);
        }

        $this->assertNotNull($pesan, 'Galat database harus punya pesan.');
        if ($berisi !== '') {
            $this->assertStringContainsStringIgnoringCase($berisi, $pesan, "Pesan: {$pesan}");
        }

        return $pesan;
    }

    private function verifikasiDp(Order $order): void
    {
        // Pembayaran uji memakai metode tunai (tanpa berkas bukti).
        $this->rental->uploadDpProof($order, $this->pelanggan, null, 'tunai');
        $payment = Payment::query()->where('order_id', $order->id)->where('type', 'rental_dp')->firstOrFail();
        $this->rental->verifyPayment($payment, $this->owner);
    }

    /* ============================================================== Pengujian */

    public function test_kutipan_menghitung_harga_dan_hari_dengan_benar(): void
    {
        $quote = $this->rental->quote(
            [['item_id' => $this->barang->id, 'quantity' => 2]],
            $this->besok(1),
            $this->besok(3),
        );

        // 25.000 x 2 unit x 3 hari (inklusif) = 150.000; DP 50% = 75.000
        $this->assertSame(150000.0, (float) $quote['rentals_total']);
        $this->assertSame(3, (int) $quote['days']);
        $this->assertSame(75000.0, (float) $quote['min_dp_amount']);
        $this->assertTrue($quote['is_available']);
    }

    public function test_kutipan_menolak_jumlah_lebih_dari_stok(): void
    {
        $this->galat(
            fn () => $this->rental->quote(
                [['item_id' => $this->barang->id, 'quantity' => 5]],
                $this->besok(1), $this->besok(3),
            ),
            'tidak cukup',
        );
    }

    public function test_pemesanan_menghitung_total_mengambil_kuota_rental_dan_memberi_notifikasi_owner(): void
    {
        $order = $this->buatPesananRental(jumlah: 3);

        $this->assertSame('pending_verification', $order->status);
        $this->assertSame(225000.0, (float) $order->refresh()->rentals_total);
        $this->assertSame(25000.0, (float) $order->rentals->first()->price_at_order, 'Harga harus dari database.');

        // Kuota rental terpakai, kuota acara TIDAK tersentuh.
        $this->assertSame(3, (int) DB::table('rental_quota')->whereDate('quota_date', $this->besok(1))->value('booked_units'));
        $this->assertSame(0, DB::table('daily_quota')->count());

        // Notifikasi Owner masuk.
        $this->assertTrue(
            DB::table('app_notifications')
                ->where('user_id', $this->owner->id)
                ->where('order_id', $order->id)
                ->where('title', 'Pesanan rental baru')
                ->exists(),
            'Owner harus menerima notifikasi pesanan rental baru.'
        );
    }

    public function test_stok_beririsan_ditolak_dan_non_beririsan_diterima(): void
    {
        $this->buatPesananRental(jumlah: 3, mulaiH: 1, selesaiH: 3);

        // Sisa stok 1 pada rentang sama → minta 2 harus ditolak.
        $this->galat(
            fn () => $this->buatPesananRental(jumlah: 2, mulaiH: 1, selesaiH: 3),
            'tidak cukup',
        );

        // Di luar rentang → diterima, kuota tanggal lain naik.
        $order = $this->buatPesananRental(jumlah: 2, mulaiH: 10, selesaiH: 11);
        $this->assertSame(2, (int) DB::table('rental_quota')->whereDate('quota_date', $this->besok(10))->value('booked_units'));
        $this->assertSame(100000.0, (float) $order->rentals_total);
    }

    public function test_kuota_rental_penuh_menolak_sewa_baru_dan_terpisah_dari_kuota_acara(): void
    {
        DB::table('app_settings')->where('key', 'max_rental_units_per_day')->update(['value' => '2']);

        $this->buatPesananRental(jumlah: 2, mulaiH: 5, selesaiH: 6);

        $this->galat(
            fn () => $this->buatPesananRental(jumlah: 1, mulaiH: 5, selesaiH: 6),
            'Kuota rental',
        );

        // Pesanan ACARA (dengan paket) tetap mengambil kuota ACARA.
        $paketId = DB::table('packages')->insertGetId([
            'name' => 'SELFTEST Paket', 'category' => 'musik', 'price' => 100000,
            'dancers_needed' => 0, 'musicians_needed' => 0, 'helpers_needed' => 0, 'is_active' => true,
        ]);
        $acara = Order::create([
            'customer_id'    => $this->pelanggan->id,
            'package_id'     => $paketId,
            'event_date'     => $this->besok(7),
            'event_location' => 'Lokasi Selftest',
            'package_price'  => 100000, 'addons_total' => 0,
            'total_amount'   => 100000, 'min_dp_amount' => 50000,
        ]);
        Payment::create([
            'order_id'    => $acara->id,
            'type'        => 'dp',
            'method'      => 'transfer',
            'amount'      => 50000,
            'proof_path'  => 'selftest/bukti.png',
            'received_by' => $this->pelanggan->id,
            'status'      => 'verified',
            'verified_by' => $this->owner->id,
            'verified_at' => now(),
        ]);

        $acara->update(['status' => 'approved']);

        $this->assertSame(1, (int) DB::table('daily_quota')->whereDate('event_date', $this->besok(7))->value('booked_slots'),
            'Kuota acara harus terambil oleh pesanan acara.');
        $this->assertNull(DB::table('daily_quota')->whereDate('event_date', $this->besok(5))->first(),
            'Pesanan rental tidak boleh menyentuh kuota acara di tanggal mulai sewanya.');
    }

    public function test_pembayaran_dp_pelunasan_sampai_lunas(): void
    {
        $order = $this->buatPesananRental(jumlah: 2, mulaiH: 1, selesaiH: 3); // total 150.000

        // DP di bawah 50% ditolak database.
        $this->galat(
            fn () => $this->rental->uploadDpProof($order, $this->pelanggan, null, 'tunai', 10000),
            'kurang dari minimal',
        );

        $this->verifikasiDp($order);

        $order->refresh();
        $order->update(['status' => 'approved']);
        $this->assertSame('approved', $order->refresh()->status);

        // Pelunasan kurang dari sisa ditolak.
        $this->galat(
            fn () => $this->rental->uploadPelunasan($order, $this->pelanggan, null, 'tunai', 1000),
            'kurang dari sisa',
        );

        $this->rental->uploadPelunasan($order, $this->pelanggan, null, 'tunai'); // sisa 75.000
        $pelunasan = Payment::query()->where('order_id', $order->id)->where('type', 'rental_pelunasan')->firstOrFail();
        $this->rental->verifyPayment($pelunasan, $this->owner);

        $this->assertNotNull($order->refresh()->lunas_at, 'lunas_at harus terisi otomatis.');
    }

    public function test_pesanan_tidak_bisa_disetujui_tanpa_dp_rental_terverifikasi(): void
    {
        $order = $this->buatPesananRental(jumlah: 1, mulaiH: 2, selesaiH: 3);

        $this->galat(
            fn () => $order->update(['status' => 'approved']),
            'DP rental belum diverifikasi',
        );
    }

    public function test_pembatalan_melepas_kuota_menghitung_kompensasi_dan_menolak_pending(): void
    {
        $order = $this->buatPesananRental(jumlah: 2, mulaiH: 5, selesaiH: 6);
        $this->verifikasiDp($order); // DP 50.000 terverifikasi
        $order->update(['status' => 'approved']);

        $order = $this->rental->cancel($order, $this->pelanggan, 'Berubah rencana');

        $this->assertSame('cancelled', $order->status);
        $this->assertSame(50000.0, (float) $order->compensation_amount, 'DP terverifikasi menjadi kompensasi.');
        $this->assertSame(0, (int) DB::table('rental_quota')->whereDate('quota_date', $this->besok(5))->value('booked_units'), 'Kuota rental harus dilepas.');
        $this->assertSame(0, Payment::query()->where('order_id', $order->id)->where('status', 'pending')->count());
    }

    public function test_pengembalian_rekonsiliasi_rusak_mengurangi_stok_dan_selesai(): void
    {
        $order = $this->buatPesananRental(jumlah: 3, mulaiH: 1, selesaiH: 2);
        $this->verifikasiDp($order);
        $order->update(['status' => 'approved']);

        $rentalBaris = $order->rentals->firstOrFail();

        // Melebihi jumlah sewa ditolak.
        $this->galat(
            fn () => $this->pengembalian->record($order, $this->owner, [[
                'order_rental_id' => $rentalBaris->id, 'quantity' => 4, 'condition' => 'baik',
            ]]),
            'melebihi jumlah sewa',
        );

        // Kembalikan 2 baik + 1 rusak → stok 4 menjadi 3, pesanan selesai.
        $order = $this->pengembalian->record($order, $this->owner, [
            ['order_rental_id' => $rentalBaris->id, 'quantity' => 2, 'condition' => 'baik'],
            ['order_rental_id' => $rentalBaris->id, 'quantity' => 1, 'condition' => 'rusak', 'notes' => 'Fret bengkok'],
        ]);

        $this->assertSame('completed', $order->status, 'Pesanan rental murni selesai saat rekonsiliasi.');
        $this->assertSame(3, (int) $this->barang->refresh()->stock_quantity, 'Unit rusak mengurangi stok.');
        $this->assertNotNull($order->completed_at);
    }

    public function test_penyelesaian_otomatis_setelah_semua_barang_kembali(): void
    {
        // Pesanan rental murni yang belum kembali tidak bisa completed.
        $order = $this->buatPesananRental(jumlah: 1, mulaiH: 1, selesaiH: 2);
        $this->verifikasiDp($order);
        $order->update(['status' => 'approved']);

        $rentalBaris = $order->rentals->firstOrFail();
        $this->pengembalian->record($order, $this->owner, [[
            'order_rental_id' => $rentalBaris->id, 'quantity' => 1, 'condition' => 'baik',
        ]]);

        $this->assertSame('completed', $order->refresh()->status);
    }

    public function test_api_alur_rental_lengkap(): void
    {
        $token = $this->pelanggan->createToken('selftest')->plainTextToken;
        $header = ['Authorization' => "Bearer {$token}"];

        // 1. Katalog barang + ketersediaan.
        $res = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/rental/items?start_date=' . $this->besok(1) . '&end_date=' . $this->besok(3));
        $res->assertOk()->assertJsonPath('ok', true);
        $this->assertNotEmpty($res->json('data.items'));

        // 2. Kutipan harga.
        $res = $this->postJson('/api/rental/kutipan', [
            'items'      => [['item_id' => $this->barang->id, 'quantity' => 2]],
            'start_date' => $this->besok(1),
            'end_date'   => $this->besok(3),
        ], $header);
        $res->assertOk()->assertJsonPath('ok', true);
        $this->assertEquals(150000.0, $res->json('data.rentals_total'));

        // 3. Buat pesanan.
        $res = $this->postJson('/api/rental/pesanan', [
            'items'      => [['item_id' => $this->barang->id, 'quantity' => 2]],
            'start_date' => $this->besok(1),
            'end_date'   => $this->besok(3),
        ], $header);
        $res->assertCreated()->assertJsonPath('ok', true);
        $kode = $res->json('data.code');
        $this->assertNotEmpty($kode);

        // 4. Detail.
        $res = $this->getJson("/api/rental/pesanan/{$kode}", $header);
        $res->assertOk();
        $this->assertEquals(150000, $res->json('data.rentals_total'));

        // 5. Daftar milik pelanggan.
        $res = $this->getJson('/api/rental/pesanan', $header);
        $res->assertOk();
        $this->assertGreaterThanOrEqual(1, count($res->json('data')));

        // 6. Kalender kuota.
        $res = $this->getJson('/api/rental/kuota?from=' . $this->besok(1) . '&to=' . $this->besok(7), $header);
        $res->assertOk()->assertJsonPath('ok', true);
    }

    public function test_api_verifikasi_owner_menolak_non_owner(): void
    {
        $order = $this->buatPesananRental(jumlah: 1, mulaiH: 2, selesaiH: 3);
        $this->rental->uploadDpProof($order, $this->pelanggan, null, 'tunai');
        $payment = Payment::query()->where('order_id', $order->id)->where('type', 'rental_dp')->firstOrFail();

        $token = $this->pelanggan->createToken('selftest')->plainTextToken;

        $this->postJson("/api/rental/pembayaran/{$payment->id}/verifikasi", [], [
            'Authorization' => "Bearer {$token}",
        ])->assertStatus(403);
    }
}

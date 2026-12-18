<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\BerandaController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\KatalogController;
use App\Http\Controllers\Web\PesanController;
use App\Http\Controllers\Web\PesananController;
use App\Http\Controllers\Web\LogistikController;
use App\Http\Controllers\Web\HonorariumController;
use App\Http\Controllers\Web\LaporanController;
use App\Http\Controllers\Web\OwnerPesananController;
use App\Http\Controllers\Web\RentalReturnController;
use App\Http\Controllers\Web\RentalController;
use App\Http\Controllers\Web\RentalPaymentAdminController;
use App\Http\Controllers\Web\OwnerPembayaranController;
use App\Http\Controllers\Web\HelperPeminjamanController;
use App\Http\Controllers\Web\OwnerPeminjamanController;
use App\Http\Controllers\Web\OwnerBarangController;
use App\Http\Controllers\Web\KorlapTugasBarangController;
use App\Http\Middleware\EnsureWebRole;
use Illuminate\Support\Facades\Route;


/* =========================================================
   HALAMAN PUBLIK
========================================================= */

Route::get('/', [BerandaController::class, 'index'])
    ->name('beranda');

Route::get('/alat-musik', [KatalogController::class, 'alatMusik'])
    ->name('katalog.alat');

Route::get('/kostum', [KatalogController::class, 'kostum'])
    ->name('katalog.kostum');


/* =========================================================
   LOGIN, REGISTER, LOGOUT
========================================================= */

Route::get('/login', [AuthController::class, 'formLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('login.proses');

Route::get('/register', [AuthController::class, 'formDaftar'])
    ->name('register');

Route::post('/register', [AuthController::class, 'daftar'])
    ->middleware('throttle:10,1')
    ->name('register.proses');

Route::get('/login-pekerja', [AuthController::class, 'formLoginPekerja'])
    ->name('login.pekerja');

Route::post('/login-pekerja', [AuthController::class, 'loginPekerja'])
    ->middleware('throttle:10,1')
    ->name('login.pekerja.proses');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


/* =========================================================
   PEMESANAN PAKET DAN PESANAN (KHUSUS CUSTOMER)
========================================================= */

Route::middleware(EnsureWebRole::class . ':customer')->group(function () {

    Route::get('/pesan', [PesanController::class, 'form'])
        ->name('pesan');

    Route::post('/pesan', [PesanController::class, 'rincian'])
        ->name('pesan.rincian');

    Route::get('/pesan/pembayaran', [PesanController::class, 'pembayaran'])
        ->name('pesan.pembayaran');

    Route::post('/pesan/kirim', [PesanController::class, 'kirim'])
        ->name('pesan.kirim');

    Route::get('/pesanan', [PesananController::class, 'index'])
        ->name('pesanan.index');

    Route::get('/pesanan/{order:code}', [PesananController::class, 'show'])
        ->name('pesanan.show');

    Route::post('/pesanan/{order:code}/dp', [PesananController::class, 'unggahDp'])
        ->name('pesanan.dp');

    Route::post('/pesanan/{order:code}/pelunasan', [PesananController::class, 'unggahPelunasan'])
        ->name('pesanan.pelunasan');

    Route::post('/pesanan/{order:code}/batalkan', [PesananController::class, 'batalkan'])
        ->name('pesanan.batalkan');

});


/* =========================================================
   DASHBOARD PEKERJA
========================================================= */

foreach (['owner', 'korlap', 'helper', 'penari', 'pemusik'] as $peran) {

    Route::get("/dashboard/{$peran}", [DashboardController::class, 'dashboard'])
        ->defaults('peran', $peran)
        ->middleware(EnsureWebRole::class . ":{$peran}")
        ->name("dashboard.{$peran}");

}


/* =========================================================
   DASHBOARD OWNER
========================================================= */

Route::middleware(EnsureWebRole::class . ':owner')
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {

        /* ================= PESANAN ================= */

        Route::get('/pesanan', [DashboardController::class, 'ownerPesanan'])
            ->name('pesanan.index');

        Route::post('/pesanan/{order}/tolak', [DashboardController::class, 'tolakPesanan'])
            ->name('pesanan.tolak');

        Route::post('/pesanan/{order}/rental-returns', [RentalReturnController::class, 'store'])
            ->name('rental-returns.store');


        /* ================= BUAT PESANAN ================= */

        Route::get('/pesanan/buat', [OwnerPesananController::class, 'create'])
            ->name('pesanan.create');

        Route::post('/pesanan/kutipan', [OwnerPesananController::class, 'quote'])
            ->name('pesanan.quote');

        Route::post('/pesanan', [OwnerPesananController::class, 'store'])
            ->name('pesanan.store');


        /* ================= DETAIL PESANAN ================= */

        Route::get('/pesanan/{order}', [DashboardController::class, 'ownerDetail'])
            ->name('pesanan.show');

        Route::post('/pesanan/{order}/dp/setujui', [DashboardController::class, 'setujuiDp'])
            ->name('dp.setujui');

        Route::post('/pesanan/{order}/dp/tolak', [DashboardController::class, 'tolakDp'])
            ->name('dp.tolak');

        Route::post('/pembayaran/{payment}/pelunasan/verifikasi', [DashboardController::class, 'verifikasiPelunasan'])
            ->name('pelunasan.verifikasi');

        Route::post('/pembayaran/{payment}/pelunasan/tolak', [DashboardController::class, 'tolakPelunasan'])
            ->name('pelunasan.tolak');

        Route::post('/pesanan/{order}/korlap', [DashboardController::class, 'tugaskanKorlap'])
            ->name('korlap.tugaskan');


        /* ================= HONORARIUM ================= */

        // Halaman daftar seluruh honorarium berdasarkan pesanan acara
        Route::get('/honorarium', [HonorariumController::class, 'daftar'])
            ->name('honorarium.daftar');

        // Detail honorarium berdasarkan satu pesanan
        Route::get('/pesanan/{order}/honorarium', [HonorariumController::class, 'index'])
            ->name('honorarium.index');

        // Owner mempresensikan Korlap
        Route::post('/pesanan/{order}/honorarium/presensi-korlap', [HonorariumController::class, 'presensiKorlap'])
            ->name('honorarium.presensi-korlap');

        // Pencairan honorarium
        Route::post('/pesanan/{order}/honorarium/cairkan', [HonorariumController::class, 'cairkan'])
            ->name('honorarium.cairkan');


        /* ================= LAPORAN ================= */

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        // Export PDF laporan bulanan, contoh: /owner/laporan/bulanan/pdf?bulan=2026-12
        Route::get('/laporan/bulanan/pdf', [LaporanController::class, 'exportBulanan'])
            ->name('laporan.bulanan.pdf');

        // Export PDF rekap job per pesanan
        Route::get('/pesanan/{order}/pdf', [LaporanController::class, 'exportPesanan'])
            ->name('pesanan.pdf');


        /* ================= PEMBAYARAN ================= */

        Route::get('/pembayaran', [OwnerPembayaranController::class, 'index'])
            ->name('pembayaran.index');


        /* ================= PEMINJAMAN BARANG ================= */

        Route::get('/peminjaman', [OwnerPeminjamanController::class, 'index'])
            ->name('peminjaman.index');

        Route::patch('/peminjaman/{peminjaman}', [OwnerPeminjamanController::class, 'updateStatus'])
            ->name('peminjaman.status');

        Route::get('/barang', [OwnerBarangController::class, 'index'])
            ->name('barang.index');

        Route::post('/barang', [OwnerBarangController::class, 'store'])
            ->name('barang.store');

        Route::put('/barang/{barang}', [OwnerBarangController::class, 'update'])
            ->name('barang.update');

        Route::delete('/barang/{barang}', [OwnerBarangController::class, 'destroy'])
            ->name('barang.destroy');

    });


/* =========================================================
   DASHBOARD KORLAP
========================================================= */

Route::middleware(EnsureWebRole::class . ':korlap')
    ->prefix('korlap')
    ->name('korlap.')
    ->group(function () {

        Route::post('/acara/{order}/pelunasan-tunai', [DashboardController::class, 'catatPelunasanTunai'])
            ->name('pelunasan.tunai');

        Route::get('/acara/{order}', [DashboardController::class, 'detailKorlap'])
            ->name('acara.show');

        // Laporan acara (PDF) per acara untuk Korlap
        Route::get('/acara/{order}/pdf', [LaporanController::class, 'exportPesananKorlap'])
            ->name('acara.pdf');

        Route::post('/acara/{order}/tim', [DashboardController::class, 'tugaskanTim'])
            ->name('tim.tugaskan');

        Route::delete('/tugas/{assignment}', [DashboardController::class, 'batalTugas'])
            ->name('tim.batal');

        Route::post('/acara/{order}/presensi', [DashboardController::class, 'simpanPresensi'])
            ->name('presensi.simpan');

        Route::post('/acara/{order}/laporan', [DashboardController::class, 'simpanLaporanAcara'])
            ->name('laporan.simpan');

        // Korlap membagi peminjaman barang antar Helper (kostum / alat musik)
        Route::post('/acara/{order}/tugas-barang', [KorlapTugasBarangController::class, 'simpan'])
            ->name('tugas-barang.simpan');

    });


/* =========================================================
   RESPONS TUGAS PENARI, PEMUSIK, HELPER
========================================================= */

foreach (['penari', 'pemusik', 'helper'] as $peran) {

    Route::middleware(EnsureWebRole::class . ":{$peran}")
        ->prefix($peran)
        ->name("{$peran}.")
        ->group(function () {

            Route::post('/tugas/{assignment}/respons', [DashboardController::class, 'responsTugas'])
                ->name('tugas.respond');

        });

}


/* =========================================================
   PEMINJAMAN BARANG (HELPER)
========================================================= */

Route::middleware(EnsureWebRole::class . ':helper')
    ->prefix('helper')
    ->name('helper.')
    ->group(function () {

        Route::get('/peminjaman', [HelperPeminjamanController::class, 'index'])
            ->name('peminjaman.index');

        Route::post('/peminjaman', [HelperPeminjamanController::class, 'store'])
            ->name('peminjaman.store');

        Route::delete('/peminjaman/{peminjaman}', [HelperPeminjamanController::class, 'cancel'])
            ->name('peminjaman.cancel');

        // Helper mencatat pengembalian barang (setelah diserahkan owner)
        Route::patch('/peminjaman/{peminjaman}/kembalikan', [HelperPeminjamanController::class, 'kembalikan'])
            ->name('peminjaman.kembalikan');

    });


/* =========================================================
   LOGISTIK HELPER DAN KORLAP
========================================================= */

foreach (['helper', 'korlap'] as $peran) {

    Route::middleware(EnsureWebRole::class . ":{$peran}")
        ->prefix($peran)
        ->name("{$peran}.")
        ->group(function () {

            Route::get('/logistik', [LogistikController::class, 'index'])
                ->name('logistik.index');

            Route::get('/logistik/{order}', [LogistikController::class, 'show'])
                ->name('logistik.show');

            Route::post('/logistik/{order}/borrow', [LogistikController::class, 'borrow'])
                ->name('logistik.borrow');

            Route::post('/logistik/{order}/return', [LogistikController::class, 'returnItems'])
                ->name('logistik.return');

        });

}


/* =========================================================
   MODUL RENTAL
========================================================= */

// Katalog rental dapat dilihat semua pengunjung
Route::get('/rental', [RentalController::class, 'index'])
    ->name('rental.katalog');


// Semua aktivitas transaksi rental wajib login dan akun aktif
Route::middleware(EnsureWebRole::class . ':customer,owner,korlap,helper,penari,pemusik')->group(function () {

    Route::post('/rental/kutipan', [RentalController::class, 'quote'])
        ->name('rental.quote');

    Route::post('/rental/pesan', [RentalController::class, 'store'])
        ->name('rental.store');

    Route::get('/rental/pesanan/{code}', [RentalController::class, 'show'])
        ->name('rental.show');

    Route::post('/rental/pesanan/{code}/pembayaran', [RentalController::class, 'uploadPembayaran'])
        ->name('rental.pembayaran');

    Route::post('/rental/pesanan/{code}/batalkan', [RentalController::class, 'batalkan'])
        ->name('rental.batalkan');

    Route::post('/rental/pesanan/{code}/pengembalian', [RentalController::class, 'catatPengembalian'])
        ->name('rental.pengembalian');

});


/* =========================================================
   VERIFIKASI PEMBAYARAN RENTAL (OWNER)
========================================================= */

Route::middleware(EnsureWebRole::class . ':owner')
    ->prefix('dashboard/rental')
    ->group(function () {

        Route::get('/pesanan/{order}/pembayaran', [RentalPaymentAdminController::class, 'showOrderPayments'])
            ->name('rental.admin.pesanan.pembayaran');

        Route::get('/pembayaran', fn () => redirect()->route('owner.pembayaran.index'))
            ->name('rental.admin.pembayaran');

        Route::post('/pembayaran/{payment}/verifikasi', [RentalPaymentAdminController::class, 'verifikasi'])
            ->name('rental.admin.verifikasi');

        Route::post('/pembayaran/{payment}/tolak', [RentalPaymentAdminController::class, 'tolak'])
            ->name('rental.admin.tolak');

    });


/* =========================================================
   AKHIR ROUTE
========================================================= */
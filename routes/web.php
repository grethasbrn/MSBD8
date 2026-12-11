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
   (POST dibatasi 10 permintaan per menit untuk mencegah tebak password)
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

        Route::get('/pesanan', [DashboardController::class, 'ownerPesanan'])
            ->name('pesanan.index');

        Route::post('/pesanan/{order}/tolak', [DashboardController::class, 'tolakPesanan'])
            ->name('pesanan.tolak');

        Route::post('/pesanan/{order}/rental-returns', [RentalReturnController::class, 'store'])
            ->name('rental-returns.store');

        // Form buat pesanan pelanggan oleh Owner
        Route::get('/pesanan/buat', [OwnerPesananController::class, 'create'])
            ->name('pesanan.create');

        // Menghitung rincian harga secara dinamis
        Route::post('/pesanan/kutipan', [OwnerPesananController::class, 'quote'])
            ->name('pesanan.quote');

        // Menyimpan pesanan yang dibuat Owner
        Route::post('/pesanan', [OwnerPesananController::class, 'store'])
            ->name('pesanan.store');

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

        Route::get('/pesanan/{order}/honorarium', [HonorariumController::class, 'index'])
            ->name('honorarium.index');

        Route::post('/pesanan/{order}/honorarium/cairkan', [HonorariumController::class, 'cairkan'])
            ->name('honorarium.cairkan');

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        // Pusat verifikasi pembayaran
        Route::get('/pembayaran', [OwnerPembayaranController::class, 'index'])
            ->name('pembayaran.index');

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

        Route::post('/acara/{order}/tim', [DashboardController::class, 'tugaskanTim'])
            ->name('tim.tugaskan');

        Route::delete('/tugas/{assignment}', [DashboardController::class, 'batalTugas'])
            ->name('tim.batal');

        Route::post('/acara/{order}/presensi', [DashboardController::class, 'simpanPresensi'])
            ->name('presensi.simpan');

        Route::post('/acara/{order}/laporan', [DashboardController::class, 'simpanLaporanAcara'])
            ->name('laporan.simpan');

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


// Semua aktivitas transaksi rental wajib login DAN akun aktif
// (EnsureWebRole juga memeriksa is_active; 'auth' saja tidak).
Route::middleware(EnsureWebRole::class . ':customer,owner,korlap,helper,penari,pemusik')->group(function () {

    // Menghitung kutipan harga rental
    Route::post('/rental/kutipan', [RentalController::class, 'quote'])
        ->name('rental.quote');

    // Membuat pesanan rental
    Route::post('/rental/pesan', [RentalController::class, 'store'])
        ->name('rental.store');

    // Melihat detail pesanan rental
    Route::get('/rental/pesanan/{code}', [RentalController::class, 'show'])
        ->name('rental.show');

    // Upload bukti pembayaran rental
    Route::post('/rental/pesanan/{code}/pembayaran', [RentalController::class, 'uploadPembayaran'])
        ->name('rental.pembayaran');

    // Membatalkan pesanan rental
    Route::post('/rental/pesanan/{code}/batalkan', [RentalController::class, 'batalkan'])
        ->name('rental.batalkan');

    // Mencatat pengembalian barang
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

        // Halaman lama diarahkan ke pusat verifikasi pembayaran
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

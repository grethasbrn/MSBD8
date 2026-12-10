<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use PDOException;
use Throwable;

/**
 * rental:verify — menguji seluruh alur rental DI DALAM DATABASE.
 *
 * Menjalankan database/sql/97_rental_test_scenarios.sql (23 skenario:
 * perhitungan harga, validasi stok, kuota rental vs kuota acara, DP/pelunasan,
 * pelunasan otomatis, pengembalian, penyelesaian, pembatalan) di dalam satu
 * transaksi yang kemudian di-ROLLBACK — data sungguhan tidak tersentuh.
 *
 * Keluar: 0 bila semua skenario lulus, 1 bila ada yang gagal.
 */
class RentalVerify extends Command
{
    protected $signature = 'rental:verify';

    protected $description = 'Uji seluruh alur rental di level database (skenario dijalankan lalu di-rollback)';

    public function handle(): int
    {
        // Prasyarat: skema dasar + modul rental sudah ada.
        if (!DB::selectOne("select to_regprocedure('fn_setting(text)') is not null as ada")->ada) {
            $this->error('Fungsi database belum ada. Jalankan "php artisan migrate" atau muat database/sql/01-03 terlebih dahulu.');

            return self::FAILURE;
        }

        $berkas = database_path('sql/97_rental_test_scenarios.sql');
        if (!File::exists($berkas)) {
            $this->error('Berkas skenario tidak ditemukan: ' . $berkas);

            return self::FAILURE;
        }

        $sql = (string) File::get($berkas);

        // ALTER TYPE ... ADD VALUE harus dikomit sebelum nilainya dipakai —
        // jalankan terpisah (skenario tidak mengubah enum; pola ini konsisten
        // dengan cara migration memuat 05_rental_module.sql).
        $lines = preg_split('/\R/', $sql);
        $early = [];
        $rest  = [];
        foreach ($lines as $line) {
            if (preg_match('/^\s*ALTER TYPE .* ADD VALUE/i', $line)) {
                $early[] = $line;
            } else {
                $rest[] = $line;
            }
        }

        $this->info('Menjalankan skenario uji rental (rollback otomatis — data aman)...');

        DB::beginTransaction();
        try {
            foreach ($early as $statement) {
                DB::unprepared($statement);
            }
            DB::unprepared(implode("\n", $rest));

            $hasil = DB::table('rental_selftest_results')->orderBy('id')->get();
            DB::rollBack();
        } catch (Throwable $e) {
            DB::rollBack();
            $this->error('Skenario berhenti di tengah: ' . $e->getMessage());

            return self::FAILURE;
        }

        $this->line('');
        $gagal = 0;
        foreach ($hasil as $row) {
            $lulus = filter_var($row->berhasil, FILTER_VALIDATE_BOOLEAN);
            if (!$lulus) {
                $gagal++;
            }
            $this->line(sprintf(
                '  <fg=%s>%s</>  %-56s %s',
                $lulus ? 'green' : 'red',
                $lulus ? 'PASS' : 'GAGAL',
                $row->step,
                $row->detail ?? '',
            ));
        }

        $this->line('');
        if ($gagal > 0) {
            $this->error("{$gagal} dari " . count($hasil) . " skenario tidak lulus.");

            return self::FAILURE;
        }

        $this->info('Semua ' . count($hasil) . ' skenario rental LULUS. Modul rental siap dipakai.');

        return self::SUCCESS;
    }
}

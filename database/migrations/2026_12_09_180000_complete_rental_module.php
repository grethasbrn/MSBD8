<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\File;

/**
 * MODUL RENTAL LENGKAP — Sanggar Tri Arga.
 *
 * Membangun seluruh bagian database khusus rental:
 *   1. Nilai enum pembayaran rental  : 'rental_dp' dan 'rental_pelunasan'
 *   2. Tabel kuota rental            : rental_quota (TERPISAH dari daily_quota acara)
 *   3. Setting aplikasi rental       : max_rental_units_per_day, rental_dp_percent
 *   4. Fungsi, trigger, dan view     : dimuat dari database/sql/05_rental_module.sql
 *      (perhitungan harga, validasi stok/ketersediaan, pemakaian kuota,
 *       aturan pembayaran, pembatalan, penyelesaian, v_rental_ringkas)
 *
 * Catatan: migrasi ini berjalan TANPA transaksi ($withinTransaction = false)
 * karena ALTER TYPE ... ADD VALUE pada PostgreSQL tidak boleh digabung dengan
 * pemakaiannya dalam satu transaksi. Berkas 05 sudah idempotent, jadi migrasi
 * ini juga aman dijalankan ulang.
 */
return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        // 1) Nilai enum baru untuk pembayaran rental (dikomit satu per satu)
        DB::statement("ALTER TYPE payment_type ADD VALUE IF NOT EXISTS 'rental_dp'");
        DB::statement("ALTER TYPE payment_type ADD VALUE IF NOT EXISTS 'rental_pelunasan'");

        // 2) Tabel kuota rental — terpisah dari daily_quota milik acara
        if (!Schema::hasTable('rental_quota')) {
            Schema::create('rental_quota', function (Blueprint $table) {
                $table->date('quota_date')->primary();
                $table->integer('booked_units')->default(0);
                $table->timestampTz('updated_at')->useCurrent();
            });
            DB::statement('ALTER TABLE rental_quota ADD CONSTRAINT rental_quota_booked_units_check CHECK (booked_units >= 0)');
        }

        // 3) Setting aplikasi khusus rental
        DB::table('app_settings')->insertOrIgnore([
            [
                'key'         => 'max_rental_units_per_day',
                'value'       => '5',
                'description' => 'Kuota maksimal unit barang rental yang mulai disewa per hari',
            ],
            [
                'key'         => 'rental_dp_percent',
                'value'       => '50',
                'description' => 'Persentase minimal DP untuk pembayaran rental',
            ],
        ]);

        // 4) Fungsi, trigger, dan view rental dari berkas SQL
        $berkas = database_path('sql/05_rental_module.sql');
        if (File::exists($berkas)) {
            DB::unprepared((string) File::get($berkas));
        }
    }

    public function down(): void
    {
        $berkas = database_path('sql/96_drop_rental_module.sql');
        if (File::exists($berkas)) {
            DB::unprepared((string) File::get($berkas));
        }
        Schema::dropIfExists('rental_quota');

        // Nilai enum 'rental_dp'/'rental_pelunasan' tidak dapat dihapus pada
        // PostgreSQL; biarkan (tidak berpengaruh bila modul tidak dipakai).
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Perbaikan hasil audit: pesanan rental mandiri bisa dibuat kembali dan proteksi UPDATE
 * pada tabel payments dipulihkan. Isi lengkap + penjelasan: database/sql/06_fix_rental_dan_guard_pembayaran.sql
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(file_get_contents(database_path('sql/06_fix_rental_dan_guard_pembayaran.sql')));
    }

    public function down(): void
    {
        // Sengaja kosong: mengembalikan constraint lama akan membuat pesanan rental tidak bisa dibuat lagi.
    }
};

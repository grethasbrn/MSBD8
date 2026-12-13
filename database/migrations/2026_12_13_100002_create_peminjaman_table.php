<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel belum ada: buat lengkap.
        if (!Schema::hasTable('peminjaman')) {
            Schema::create('peminjaman', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('barang_id')->constrained('barang');
                $table->unsignedInteger('jumlah');
                $table->string('keperluan')->nullable();
                $table->date('tanggal_pinjam');
                $table->string('status', 20)->default('menunggu');
                $table->string('catatan_owner')->nullable();
                $table->string('kondisi_kembali', 20)->nullable();   // baik | rusak | hilang
                $table->string('catatan_kembali')->nullable();
                $table->date('tanggal_kembali')->nullable();
                $table->timestamps();
            });

            return;
        }

        // Tabel sudah ada: lengkapi kolom yang belum ada.
        Schema::table('peminjaman', function (Blueprint $table) {
            if (!Schema::hasColumn('peminjaman', 'catatan_owner')) {
                $table->string('catatan_owner')->nullable();
            }
            if (!Schema::hasColumn('peminjaman', 'kondisi_kembali')) {
                $table->string('kondisi_kembali', 20)->nullable();
            }
            if (!Schema::hasColumn('peminjaman', 'catatan_kembali')) {
                $table->string('catatan_kembali')->nullable();
            }
            if (!Schema::hasColumn('peminjaman', 'tanggal_kembali')) {
                $table->date('tanggal_kembali')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Sengaja kosong agar data peminjaman tidak hilang saat rollback.
    }
};

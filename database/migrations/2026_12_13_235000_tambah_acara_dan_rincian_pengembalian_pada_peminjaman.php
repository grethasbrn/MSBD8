<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            // Peminjaman terkait acara (pesanan) yang ditugaskan ke helper
            if (!Schema::hasColumn('peminjaman', 'order_id')) {
                $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            }

            // Tanggal barang benar-benar diserahkan owner (diisi sistem)
            if (!Schema::hasColumn('peminjaman', 'tanggal_serah')) {
                $table->date('tanggal_serah')->nullable();
            }

            // Rincian pengembalian: total ketiganya harus sama dengan jumlah dipinjam
            if (!Schema::hasColumn('peminjaman', 'jumlah_baik')) {
                $table->unsignedInteger('jumlah_baik')->default(0);
            }
            if (!Schema::hasColumn('peminjaman', 'jumlah_rusak')) {
                $table->unsignedInteger('jumlah_rusak')->default(0);
            }
            if (!Schema::hasColumn('peminjaman', 'jumlah_hilang')) {
                $table->unsignedInteger('jumlah_hilang')->default(0);
            }
        });

        // Rapikan data lama yang sudah berstatus dikembalikan
        DB::table('peminjaman')->where('status', 'dikembalikan')->where('kondisi_kembali', 'baik')
            ->where('jumlah_baik', 0)->update(['jumlah_baik' => DB::raw('jumlah')]);
        DB::table('peminjaman')->where('status', 'dikembalikan')->where('kondisi_kembali', 'rusak')
            ->where('jumlah_rusak', 0)->update(['jumlah_rusak' => DB::raw('jumlah')]);
        DB::table('peminjaman')->where('status', 'dikembalikan')->where('kondisi_kembali', 'hilang')
            ->where('jumlah_hilang', 0)->update(['jumlah_hilang' => DB::raw('jumlah')]);
    }

    public function down(): void
    {
        // Sengaja kosong agar data peminjaman tidak hilang saat rollback.
    }
};

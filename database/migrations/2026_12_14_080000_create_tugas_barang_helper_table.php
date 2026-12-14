<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tugas_barang_helper')) {
            return;
        }

        Schema::create('tugas_barang_helper', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kategori', 20);          // kostum | alat_musik
            $table->timestamps();

            // Satu kategori hanya dipegang satu helper untuk setiap acara
            $table->unique(['order_id', 'kategori']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tugas_barang_helper');
    }
};

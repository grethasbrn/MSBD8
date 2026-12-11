<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel ini sudah dibuat oleh database/sql/01_schema.sql; lewati agar `migrate` tidak gagal.
        if (Schema::hasTable('rental_returns')) {
            return;
        }

        Schema::create('rental_returns', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_rental_id')
                ->constrained('order_rentals')
                ->cascadeOnDelete();

            $table->integer('quantity')
                ->unsigned();

            $table->enum('condition', ['baik', 'rusak', 'hilang']);

            $table->text('notes')->nullable();

            $table->foreignId('returned_by')
                ->constrained('users');

            $table->timestampTz('returned_at')->useCurrent();

            $table->index(['order_rental_id', 'condition']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_returns');
    }
};

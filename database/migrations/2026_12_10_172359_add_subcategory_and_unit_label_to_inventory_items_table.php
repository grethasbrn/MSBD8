<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom ini sudah dibuat oleh database/sql/01_schema.sql pada instalasi baru;
        // migrasi hanya menambahkannya untuk database lama.
        Schema::table('inventory_items', function (Blueprint $table) {
            if (!Schema::hasColumn('inventory_items', 'subcategory')) {
                $table->string('subcategory', 100)->nullable();
            }
            if (!Schema::hasColumn('inventory_items', 'unit_label')) {
                $table->string('unit_label', 20)->default('Unit');
            }
        });
    }

    public function down(): void
    {
        // Sengaja kosong: kolom ini bagian dari skema dasar (01_schema.sql).
    }
};
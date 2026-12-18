<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;


/**
 * Migration utama skema database Sanggar Tri Arga.
 *
 * Seluruh struktur database menggunakan SQL PostgreSQL
 * yang disimpan di folder database/sql.
 *
 * Pembersihan database hanya dilakukan pada environment testing.
 */
return new class extends Migration
{
    /**
     * File SQL yang dijalankan secara berurutan.
     */
    private array $files = [
        '01_schema.sql',
        '02_functions_triggers.sql',
        '03_views.sql',
    ];

    /**
     * Membuat seluruh skema database.
     */
    public function up(): void
    {
        /*
         * Pembersihan khusus database testing.
         *
         * Tidak dijalankan pada development maupun production.
         * Schema public dan tabel migrations Laravel tetap dipertahankan.
         */
        if (app()->environment('testing')) {
            DB::unprepared(<<<'SQL'
                DO $$
                DECLARE
                    r RECORD;
                BEGIN
                    -- Hapus seluruh view dan materialized view.
                    FOR r IN
                        SELECT schemaname, viewname
                        FROM pg_views
                        WHERE schemaname = 'public'
                    LOOP
                        EXECUTE format(
                            'DROP VIEW IF EXISTS %I.%I CASCADE',
                            r.schemaname,
                            r.viewname
                        );
                    END LOOP;

                    FOR r IN
                        SELECT schemaname, matviewname
                        FROM pg_matviews
                        WHERE schemaname = 'public'
                    LOOP
                        EXECUTE format(
                            'DROP MATERIALIZED VIEW IF EXISTS %I.%I CASCADE',
                            r.schemaname,
                            r.matviewname
                        );
                    END LOOP;

                    -- Hapus seluruh tabel aplikasi,
                    -- kecuali tabel migrations milik Laravel.
                    FOR r IN
                        SELECT tablename
                        FROM pg_tables
                        WHERE schemaname = 'public'
                          AND tablename <> 'migrations'
                    LOOP
                        EXECUTE format(
                            'DROP TABLE IF EXISTS public.%I CASCADE',
                            r.tablename
                        );
                    END LOOP;

                    -- Hapus seluruh function aplikasi.
                    FOR r IN
                        SELECT p.oid::regprocedure AS signature
                        FROM pg_proc p
                        JOIN pg_namespace n
                          ON n.oid = p.pronamespace
                        WHERE n.nspname = 'public'
                          AND p.prokind = 'f'
                    LOOP
                        EXECUTE format(
                            'DROP FUNCTION IF EXISTS %s CASCADE',
                            r.signature
                        );
                    END LOOP;

                    -- Hapus seluruh sequence aplikasi.
                    FOR r IN
                        SELECT sequence_name
                        FROM information_schema.sequences
                        WHERE sequence_schema = 'public'
                    LOOP
                        EXECUTE format(
                            'DROP SEQUENCE IF EXISTS public.%I CASCADE',
                            r.sequence_name
                        );
                    END LOOP;

                    -- Hapus ENUM aplikasi.
                    FOR r IN
                        SELECT t.typname
                        FROM pg_type t
                        JOIN pg_namespace n
                          ON n.oid = t.typnamespace
                        WHERE n.nspname = 'public'
                          AND t.typtype = 'e'
                    LOOP
                        EXECUTE format(
                            'DROP TYPE IF EXISTS public.%I CASCADE',
                            r.typname
                        );
                    END LOOP;
                END $$;
            SQL);
        }

        /*
         * Jalankan file SQL sesuai urutan.
         */
        foreach ($this->files as $file) {
            $path = database_path("sql/{$file}");

            if (! file_exists($path)) {
                throw new RuntimeException(
                    "File SQL tidak ditemukan: {$path}"
                );
            }

            $sql = file_get_contents($path);

            if ($sql === false) {
                throw new RuntimeException(
                    "Gagal membaca file SQL: {$path}"
                );
            }

            DB::unprepared($sql);
        }
    }

    /**
     * Rollback skema database.
     */
    public function down(): void
    {
        $path = database_path('sql/99_drop_all.sql');

        if (! file_exists($path)) {
            throw new RuntimeException(
                "File SQL tidak ditemukan: {$path}"
            );
        }

        $sql = file_get_contents($path);

        if ($sql === false) {
            throw new RuntimeException(
                "Gagal membaca file SQL: {$path}"
            );
        }

        DB::unprepared($sql);
    }
};

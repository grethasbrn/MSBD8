-- ============================================================================
-- 96_drop_rental_module.sql — MENGHAPUS SELURUH OBJEK MODUL RENTAL
-- ----------------------------------------------------------------------------
-- Dipakai oleh down() migration dan uninstall. Data pesanan/orders tidak
-- dihapus; hanya objek khusus rental yang dibuang.
-- Nilai enum 'rental_dp'/'rental_pelunasan' TIDAK dapat dihapus di PostgreSQL
-- dan dibiarkan ada (tidak berpengaruh bila modul tidak dipakai).
-- ============================================================================

-- Trigger pada tabel yang sudah ada
DROP TRIGGER IF EXISTS trg_order_rentals_guard         ON order_rentals;
DROP TRIGGER IF EXISTS trg_order_rentals_before_delete ON order_rentals;
DROP TRIGGER IF EXISTS trg_order_rentals_after         ON order_rentals;
DROP TRIGGER IF EXISTS trg_rental_returns_guard        ON rental_returns;
DROP TRIGGER IF EXISTS trg_rental_returns_after        ON rental_returns;

-- Fungsi rental
DROP FUNCTION IF EXISTS fn_rental_days(date, date);
DROP FUNCTION IF EXISTS fn_rental_item_available(bigint, date, date, bigint);
DROP FUNCTION IF EXISTS fn_rental_quota_take(date, int);
DROP FUNCTION IF EXISTS fn_rental_quota_release(date, int);
DROP FUNCTION IF EXISTS fn_rentals_reconciled(bigint);
DROP FUNCTION IF EXISTS fn_rental_paid(bigint);
DROP FUNCTION IF EXISTS fn_rental_min_dp(bigint);
DROP FUNCTION IF EXISTS fn_rental_kalender(date, date);
DROP FUNCTION IF EXISTS fn_rental_quote(jsonb, date, date);
DROP FUNCTION IF EXISTS trg_rentals_guard();
DROP FUNCTION IF EXISTS trg_rentals_before_delete();
DROP FUNCTION IF EXISTS trg_rentals_after();
DROP FUNCTION IF EXISTS trg_rental_returns_guard();
DROP FUNCTION IF EXISTS trg_rental_returns_after();

-- View rental
DROP VIEW IF EXISTS v_rental_ringkas;

-- Tabel kuota rental
DROP TABLE IF EXISTS rental_quota;

-- Setting rental (opsional; hapus baris di bawah bila ingin disimpan)
DELETE FROM app_settings WHERE key IN ('max_rental_units_per_day', 'rental_dp_percent');

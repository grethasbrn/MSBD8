-- ============================================================================
-- 05_rental_module.sql — MODUL RENTAL LENGKAP (Sanggar Tri Arga)
-- ----------------------------------------------------------------------------
-- Melengkapi seluruh siklus rental secara database-level:
--   1. Perhitungan harga rental   : fn_rental_quote, fn_rental_days,
--                                   subtotal = harga sewa x jumlah x jumlah hari
--   2. Validasi stok/ketersediaan : fn_rental_item_available +
--                                   trigger trg_order_rentals_guard
--   3. Kuota rental TERPISAH      : tabel rental_quota + setting
--                                   max_rental_units_per_day (tidak menyentuh
--                                   daily_quota milik acara)
--   4. Pembayaran & pelunasan     : tipe pembayaran baru rental_dp dan
--                                   rental_pelunasan + aturan di
--                                   trg_payments_guard / trg_payments_after
--   5. Pembatalan & penyelesaian  : trigger orders melepas kuota rental,
--                                   menghitung kompensasi DP, dan mewajibkan
--                                   seluruh barang dikembalikan sebelum selesai
--   6. Rekap untuk Owner          : view v_rental_ringkas + fn_rental_kalender
--
-- IDEMPOTENT: aman dijalankan berulang (CREATE OR REPLACE / IF NOT EXISTS).
-- Jalankan SETELAH 01-04. Dijalankan otomatis oleh migration
-- 2026_12_09_180000_complete_rental_module.php, atau manual via psql.
-- ============================================================================

-- ---------------------------------------------------------------------------
-- 0. Nilai enum pembayaran rental (autocommit; tidak boleh dalam blok transaksi
--    bersama pemakaiannya pada PostgreSQL < 12)
-- ---------------------------------------------------------------------------
ALTER TYPE payment_type ADD VALUE IF NOT EXISTS 'rental_dp';
ALTER TYPE payment_type ADD VALUE IF NOT EXISTS 'rental_pelunasan';

-- ---------------------------------------------------------------------------
-- 1. Tabel kuota rental (terpisah dari daily_quota milik acara)
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS rental_quota (
    quota_date   date NOT NULL,
    booked_units integer DEFAULT 0 NOT NULL,
    updated_at   timestamptz DEFAULT now() NOT NULL,
    CONSTRAINT rental_quota_pkey PRIMARY KEY (quota_date),
    CONSTRAINT rental_quota_booked_units_check CHECK (booked_units >= 0)
);

DROP TRIGGER IF EXISTS trg_rental_quota_updated_at ON rental_quota;
CREATE TRIGGER trg_rental_quota_updated_at BEFORE UPDATE ON rental_quota
  FOR EACH ROW EXECUTE FUNCTION trg_set_updated_at();

-- ---------------------------------------------------------------------------
-- 2. Setting aplikasi untuk rental
-- ---------------------------------------------------------------------------
INSERT INTO app_settings (key, value, description) VALUES
  ('max_rental_units_per_day', '5',  'Kuota maksimal unit barang rental yang mulai disewa per hari'),
  ('rental_dp_percent',        '50', 'Persentase minimal DP untuk pembayaran rental')
ON CONFLICT (key) DO NOTHING;

-- ---------------------------------------------------------------------------
-- 3. Fungsi inti rental
-- ---------------------------------------------------------------------------

-- Jumlah hari sewa (inklusif, minimal 1 hari)
CREATE OR REPLACE FUNCTION fn_rental_days(p_start date, p_end date)
RETURNS integer LANGUAGE sql IMMUTABLE AS $$
  SELECT GREATEST((p_end - p_start) + 1, 1)
$$;

-- Sedia barang untuk rentang tanggal:
-- stok dikurangi rental aktif yang beririsan dan peminjaman logistik aktif.
-- Peminjaman logistik dihitung sampai barang benar-benar dikembalikan.
-- p_exclude_order dipakai trigger saat mengubah rental milik pesanan yang sama.
CREATE OR REPLACE FUNCTION fn_rental_item_available(
    p_item_id       bigint,
    p_start         date,
    p_end           date,
    p_exclude_order bigint DEFAULT NULL
) RETURNS integer LANGUAGE sql STABLE AS $$
  SELECT COALESCE(i.stock_quantity, 0)
       - COALESCE((
           SELECT SUM(r.quantity)
           FROM order_rentals r
           JOIN orders o ON o.id = r.order_id
           WHERE r.item_id = i.id
             AND o.status IN ('pending_verification', 'approved')
             AND r.start_date <= p_end
             AND r.end_date >= p_start
             AND o.id <> COALESCE(p_exclude_order, -1)
         ), 0)
       - COALESCE((
           SELECT COUNT(*)
           FROM item_loans l
           WHERE l.item_id = i.id
             AND l.returned_at IS NULL
         ), 0)
  FROM inventory_items i
  WHERE i.id = p_item_id
$$;

-- Ambil kuota rental pada tanggal mulai sewa (baris dikunci untuk keamanan
-- konkurensi), meniru fn_quota_take milik acara.
CREATE OR REPLACE FUNCTION fn_rental_quota_take(p_date date, p_units int)
RETURNS void LANGUAGE plpgsql AS $$
DECLARE
  v_max    int := COALESCE(fn_setting('max_rental_units_per_day')::int, 5);
  v_booked int;
BEGIN
  IF p_units IS NULL OR p_units <= 0 THEN RETURN; END IF;

  INSERT INTO rental_quota (quota_date, booked_units) VALUES (p_date, 0)
  ON CONFLICT (quota_date) DO NOTHING;

  SELECT booked_units INTO v_booked FROM rental_quota WHERE quota_date = p_date FOR UPDATE;

  IF v_booked + p_units > v_max THEN
    RAISE EXCEPTION 'Kuota rental tanggal % sudah penuh (maksimal % unit per hari)',
                    to_char(p_date, 'DD-MM-YYYY'), v_max;
  END IF;

  UPDATE rental_quota SET booked_units = booked_units + p_units WHERE quota_date = p_date;
END $$;

-- Lepaskan kuota rental (dipakai saat hapus/ubah/cancel pesanan)
CREATE OR REPLACE FUNCTION fn_rental_quota_release(p_date date, p_units int)
RETURNS void LANGUAGE plpgsql AS $$
BEGIN
  IF p_units IS NULL OR p_units <= 0 THEN RETURN; END IF;
  UPDATE rental_quota
     SET booked_units = GREATEST(booked_units - p_units, 0)
   WHERE quota_date = p_date;
END $$;

-- TRUE bila pesanan tidak punya rental, atau semua barang sudah dikembalikan penuh
CREATE OR REPLACE FUNCTION fn_rentals_reconciled(p_order_id bigint)
RETURNS boolean LANGUAGE sql STABLE AS $$
  SELECT NOT EXISTS (
    SELECT 1 FROM order_rentals r
    WHERE r.order_id = p_order_id
      AND r.quantity > (SELECT COALESCE(SUM(rr.quantity), 0)
                          FROM rental_returns rr
                         WHERE rr.order_rental_id = r.id)
  )
$$;

-- Total pembayaran rental yang sudah terverifikasi
CREATE OR REPLACE FUNCTION fn_rental_paid(p_order_id bigint)
RETURNS numeric LANGUAGE sql STABLE AS $$
  SELECT COALESCE(SUM(amount), 0) FROM payments
   WHERE order_id = p_order_id
     AND status = 'verified'
     AND type IN ('rental_dp', 'rental_pelunasan')
$$;

-- Minimal DP rental = rental_dp_percent x rentals_total
CREATE OR REPLACE FUNCTION fn_rental_min_dp(p_order_id bigint)
RETURNS numeric LANGUAGE sql STABLE AS $$
  SELECT CEIL(o.rentals_total
              * COALESCE(fn_setting('rental_dp_percent'), '50')::numeric / 100)
  FROM orders o WHERE o.id = p_order_id
$$;

-- Kalender kuota rental (padanan fn_kalender milik acara)
CREATE OR REPLACE FUNCTION fn_rental_kalender(p_from date, p_to date)
RETURNS TABLE(quota_date date, booked_units integer, max_units integer,
              available_units integer, is_full boolean)
LANGUAGE sql STABLE AS $$
  SELECT (p_from + i)::date,
         COALESCE(q.booked_units, 0),
         m.v,
         GREATEST(m.v - COALESCE(q.booked_units, 0), 0),
         COALESCE(q.booked_units, 0) >= m.v
  FROM generate_series(0, p_to - p_from) AS i
  CROSS JOIN (SELECT COALESCE(fn_setting('max_rental_units_per_day')::int, 5) AS v) m
  LEFT JOIN rental_quota q ON q.quota_date = (p_from + i)::date
  ORDER BY 1
$$;

-- Kutipan harga rental: input jsonb [{"item_id":1,"quantity":2}, ...]
-- Keluaran jsonb: rincian per barang, total, minimal DP, dan ketersediaan.
-- Fungsi ini TIDAK mengunci stok (hanya informasi); validasi final tetap
-- dijalankan trigger saat pesanan dibuat.
CREATE OR REPLACE FUNCTION fn_rental_quote(p_items jsonb, p_start date, p_end date)
RETURNS jsonb LANGUAGE plpgsql STABLE AS $$
DECLARE
  v_row  jsonb;
  v_id   bigint;
  v_qty  int;
  v_rec  record;
  v_days int;
  v_avail int;
  v_sub  numeric;
  v_items jsonb := '[]'::jsonb;
  v_total numeric := 0;
  v_ok   boolean := true;
  v_quota record;
BEGIN
  IF p_start IS NULL OR p_end IS NULL OR p_end < p_start THEN
    RAISE EXCEPTION 'Tanggal sewa tidak valid: tanggal selesai tidak boleh sebelum tanggal mulai';
  END IF;
  IF jsonb_typeof(p_items) IS DISTINCT FROM 'array' OR jsonb_array_length(p_items) = 0 THEN
    RAISE EXCEPTION 'Pilih minimal satu barang yang ingin disewa';
  END IF;

  v_days := fn_rental_days(p_start, p_end);

  FOR v_row IN SELECT * FROM jsonb_array_elements(p_items) LOOP
    v_id  := (v_row->>'item_id')::bigint;
    v_qty := COALESCE((v_row->>'quantity')::int, 1);
    v_sub := 0;

    IF v_id IS NULL OR v_qty IS NULL OR v_qty <= 0 THEN
      v_ok := true AND false;
      v_items := v_items || jsonb_build_object(
        'item_id', v_id, 'quantity', v_qty, 'ok', false,
        'message', 'Jumlah sewa harus lebih dari 0');
      CONTINUE;
    END IF;

    SELECT * INTO v_rec FROM inventory_items WHERE id = v_id;
    IF NOT FOUND THEN
      v_ok := false;
      v_items := v_items || jsonb_build_object(
        'item_id', v_id, 'quantity', v_qty, 'ok', false,
        'message', 'Barang tidak ditemukan');
      CONTINUE;
    END IF;

    IF v_rec.status IN ('rusak', 'hilang') THEN
      v_ok := false;
      v_items := v_items || jsonb_build_object(
        'item_id', v_id, 'name', v_rec.name, 'quantity', v_qty, 'ok', false,
        'message', 'Barang "' || v_rec.name || '" sedang tidak dapat disewakan');
      CONTINUE;
    END IF;

    v_avail := fn_rental_item_available(v_id, p_start, p_end, NULL);
    IF v_qty > v_avail THEN
      v_ok := false;
      v_items := v_items || jsonb_build_object(
        'item_id', v_id, 'name', v_rec.name, 'quantity', v_qty,
        'available', GREATEST(v_avail, 0), 'ok', false,
        'message', format('Stok "%s" tidak cukup: tersedia %s unit untuk tanggal yang dipilih',
                          v_rec.name, GREATEST(v_avail, 0)));
      CONTINUE;
    END IF;

    v_sub    := v_rec.rental_price * v_qty * v_days;
    v_total  := v_total + v_sub;
    v_items  := v_items || jsonb_build_object(
      'item_id', v_id, 'name', v_rec.name, 'quantity', v_qty, 'days', v_days,
      'unit_price', v_rec.rental_price, 'subtotal', v_sub,
      'available', v_avail, 'ok', true, 'message', NULL);
  END LOOP;

  SELECT * INTO v_quota FROM fn_rental_kalender(p_start, p_start);

  RETURN jsonb_build_object(
    'start_date', p_start,
    'end_date', p_end,
    'days', v_days,
    'items', v_items,
    'items_total', v_total,
    'rentals_total', v_total,
    'min_dp_amount', CEIL(v_total * COALESCE(fn_setting('rental_dp_percent'), '50')::numeric / 100),
    'max_units_per_day', COALESCE(fn_setting('max_rental_units_per_day')::int, 5),
    'start_quota_booked', v_quota.booked_units,
    'start_quota_available', v_quota.available_units,
    'is_available', v_ok
  );
END $$;

-- ---------------------------------------------------------------------------
-- 4. Trigger order_rentals: penjaga stok + penetap harga + pemakai kuota
-- ---------------------------------------------------------------------------

-- BEFORE INSERT / UPDATE: validasi urutan pesanan, stok, lalu HARGA DITETAPKAN
-- ULANG oleh database (input klien diabaikan) agar tidak bisa dimanipulasi.
CREATE OR REPLACE FUNCTION trg_rentals_guard() RETURNS trigger
LANGUAGE plpgsql AS $$
DECLARE
  v_order orders%ROWTYPE;
  v_item  inventory_items%ROWTYPE;
  v_avail int;
  v_days  int;
BEGIN
  SELECT * INTO v_order FROM orders WHERE id = NEW.order_id FOR UPDATE;
  IF NOT FOUND THEN
    RAISE EXCEPTION 'Pesanan tidak ditemukan';
  END IF;
  IF v_order.status <> 'pending_verification' THEN
    RAISE EXCEPTION 'Barang rental hanya bisa ditambahkan/diubah saat pesanan masih menunggu verifikasi DP';
  END IF;

  IF TG_OP = 'INSERT'
     AND EXISTS (SELECT 1 FROM order_rentals
                  WHERE order_id = NEW.order_id AND item_id = NEW.item_id) THEN
    RAISE EXCEPTION 'Barang tersebut sudah ada di daftar sewa pesanan ini';
  END IF;

  IF NEW.start_date < fn_today_wib() THEN
    RAISE EXCEPTION 'Tanggal mulai sewa tidak boleh di masa lalu';
  END IF;
  IF NEW.end_date < NEW.start_date THEN
    RAISE EXCEPTION 'Tanggal selesai sewa tidak boleh sebelum tanggal mulai';
  END IF;

  SELECT * INTO v_item FROM inventory_items WHERE id = NEW.item_id FOR UPDATE;
  IF NOT FOUND THEN
    RAISE EXCEPTION 'Barang rental tidak ditemukan';
  END IF;
  IF v_item.status IN ('rusak', 'hilang') THEN
    RAISE EXCEPTION 'Barang "%" sedang tidak dapat disewakan (status: %)', v_item.name, v_item.status;
  END IF;

  v_avail := fn_rental_item_available(NEW.item_id, NEW.start_date, NEW.end_date, v_order.id);
  IF NEW.quantity > v_avail THEN
    RAISE EXCEPTION 'Stok "%" tidak cukup: tersedia % unit untuk tanggal % s/d %',
      v_item.name, GREATEST(v_avail, 0),
      to_char(NEW.start_date, 'DD-MM-YYYY'), to_char(NEW.end_date, 'DD-MM-YYYY');
  END IF;

  v_days := fn_rental_days(NEW.start_date, NEW.end_date);
  NEW.item_name_snapshot := v_item.name;
  NEW.price_at_order     := v_item.rental_price;
  NEW.subtotal           := v_item.rental_price * NEW.quantity * v_days;
  RETURN NEW;
END $$;

-- BEFORE DELETE: rental hanya boleh dihapus selama pesanan belum disetujui
CREATE OR REPLACE FUNCTION trg_rentals_before_delete() RETURNS trigger
LANGUAGE plpgsql AS $$
DECLARE
  v_status order_status;
BEGIN
  SELECT status INTO v_status FROM orders WHERE id = OLD.order_id FOR UPDATE;
  IF v_status <> 'pending_verification' THEN
    RAISE EXCEPTION 'Barang rental hanya bisa dihapus saat pesanan masih menunggu verifikasi DP';
  END IF;
  RETURN OLD;
END $$;

-- AFTER INSERT / UPDATE / DELETE: catat kuota rental (tanggal mulai) dan
-- perbarui orders.rentals_total sebagai total tagihan rental.
CREATE OR REPLACE FUNCTION trg_rentals_after() RETURNS trigger
LANGUAGE plpgsql AS $$
DECLARE
  v_order bigint := COALESCE(NEW.order_id, OLD.order_id);
BEGIN
  IF TG_OP IN ('INSERT', 'UPDATE') THEN
    PERFORM fn_rental_quota_take(NEW.start_date, NEW.quantity);
  END IF;
  IF TG_OP = 'UPDATE'
     AND (OLD.start_date <> NEW.start_date OR OLD.quantity <> NEW.quantity) THEN
    PERFORM fn_rental_quota_release(OLD.start_date, OLD.quantity);
  END IF;
  IF TG_OP = 'DELETE' THEN
    PERFORM fn_rental_quota_release(OLD.start_date, OLD.quantity);
  END IF;

  UPDATE orders
     SET rentals_total = COALESCE((SELECT SUM(subtotal) FROM order_rentals
                                    WHERE order_id = v_order), 0)
   WHERE id = v_order;

  RETURN NULL;
END $$;

DROP TRIGGER IF EXISTS trg_order_rentals_guard ON order_rentals;
CREATE TRIGGER trg_order_rentals_guard
  BEFORE INSERT OR UPDATE ON order_rentals
  FOR EACH ROW EXECUTE FUNCTION trg_rentals_guard();

DROP TRIGGER IF EXISTS trg_order_rentals_before_delete ON order_rentals;
CREATE TRIGGER trg_order_rentals_before_delete
  BEFORE DELETE ON order_rentals
  FOR EACH ROW EXECUTE FUNCTION trg_rentals_before_delete();

DROP TRIGGER IF EXISTS trg_order_rentals_after ON order_rentals;
CREATE TRIGGER trg_order_rentals_after
  AFTER INSERT OR UPDATE OR DELETE ON order_rentals
  FOR EACH ROW EXECUTE FUNCTION trg_rentals_after();

-- ---------------------------------------------------------------------------
-- 5. Trigger rental_returns: wajib pada pesanan disetujui, tidak boleh
--    melebihi jumlah sewa; unit rusak/hilang mengurangi stok fisik.
-- ---------------------------------------------------------------------------
CREATE OR REPLACE FUNCTION trg_rental_returns_guard() RETURNS trigger
LANGUAGE plpgsql AS $$
DECLARE
  v_r      order_rentals%ROWTYPE;
  v_status order_status;
  v_sudah  int;
BEGIN
  SELECT * INTO v_r FROM order_rentals WHERE id = NEW.order_rental_id FOR UPDATE;
  IF NOT FOUND THEN
    RAISE EXCEPTION 'Data sewa tidak ditemukan';
  END IF;

  SELECT status INTO v_status FROM orders WHERE id = v_r.order_id;
  IF v_status NOT IN ('approved', 'completed') THEN
    RAISE EXCEPTION 'Pengembalian hanya bisa dicatat untuk pesanan yang sudah disetujui';
  END IF;

  IF NEW.quantity <= 0 THEN
    RAISE EXCEPTION 'Jumlah pengembalian harus lebih dari 0';
  END IF;

  SELECT COALESCE(SUM(quantity), 0) INTO v_sudah
    FROM rental_returns WHERE order_rental_id = NEW.order_rental_id;

  IF v_sudah + NEW.quantity > v_r.quantity THEN
    RAISE EXCEPTION 'Jumlah pengembalian "%s" melebihi jumlah sewa (sisa % unit)',
      v_r.item_name_snapshot, v_r.quantity - v_sudah;
  END IF;

  NEW.returned_at := COALESCE(NEW.returned_at, now());
  RETURN NEW;
END $$;

CREATE OR REPLACE FUNCTION trg_rental_returns_after() RETURNS trigger
LANGUAGE plpgsql AS $$
DECLARE
  v_item bigint;
BEGIN
  SELECT item_id INTO v_item FROM order_rentals WHERE id = NEW.order_rental_id;

  IF NEW.condition IN ('rusak', 'hilang') THEN
    UPDATE inventory_items
       SET stock_quantity = GREATEST(stock_quantity - NEW.quantity, 0)
     WHERE id = v_item;
  END IF;
  RETURN NULL;
END $$;

DROP TRIGGER IF EXISTS trg_rental_returns_guard ON rental_returns;
CREATE TRIGGER trg_rental_returns_guard
  BEFORE INSERT ON rental_returns
  FOR EACH ROW EXECUTE FUNCTION trg_rental_returns_guard();

DROP TRIGGER IF EXISTS trg_rental_returns_after ON rental_returns;
CREATE TRIGGER trg_rental_returns_after
  AFTER INSERT ON rental_returns
  FOR EACH ROW EXECUTE FUNCTION trg_rental_returns_after();

-- ---------------------------------------------------------------------------
-- 6. Pembayaran rental: perbarui guard payments (menambah cabang rental_dp /
--    rental_pelunasan) dan logika lunas (tagihan acara DAN tagihan rental
--    harus terpenuhi keduanya).
-- ---------------------------------------------------------------------------
CREATE OR REPLACE FUNCTION trg_payments_guard() RETURNS trigger
LANGUAGE plpgsql AS $$
DECLARE
  o           orders%ROWTYPE;
  v_dp        numeric;
  v_rental_dp numeric;
BEGIN
  IF TG_OP = 'UPDATE' THEN
    IF OLD.status = 'verified' THEN
      RAISE EXCEPTION 'Pembayaran yang sudah terverifikasi tidak dapat diubah';
    END IF;
    RETURN NEW;
  END IF;

  -- INSERT
  SELECT * INTO o FROM orders WHERE id = NEW.order_id;
  IF NOT FOUND THEN
    RAISE EXCEPTION 'Pesanan tidak ditemukan';
  END IF;
  IF o.status = 'cancelled' THEN
    RAISE EXCEPTION 'Pesanan sudah dibatalkan, pembayaran tidak dapat dicatat';
  END IF;

  IF NEW.type = 'dp' THEN
    IF o.status <> 'pending_verification' THEN
      RAISE EXCEPTION 'DP hanya bisa diunggah saat pesanan masih menunggu verifikasi';
    END IF;
    IF NEW.amount < o.min_dp_amount THEN
      RAISE EXCEPTION 'Nominal DP kurang dari minimal (Rp %)', o.min_dp_amount::bigint;
    END IF;

  ELSIF NEW.type IN ('rental_dp', 'rental_pelunasan') THEN
    IF o.rentals_total <= 0 THEN
      RAISE EXCEPTION 'Pesanan ini tidak memiliki barang rental';
    END IF;
    SELECT COALESCE(SUM(amount), 0) INTO v_rental_dp
      FROM payments
     WHERE order_id = NEW.order_id AND type = 'rental_dp' AND status = 'verified';

    IF NEW.type = 'rental_dp' THEN
      IF o.status NOT IN ('pending_verification', 'approved') THEN
        RAISE EXCEPTION 'DP rental hanya bisa diunggah saat pesanan menunggu verifikasi atau sudah disetujui';
      END IF;
      IF NEW.amount < fn_rental_min_dp(o.id) THEN
        RAISE EXCEPTION 'Nominal DP rental kurang dari minimal (Rp %)', fn_rental_min_dp(o.id)::bigint;
      END IF;
    ELSE
      IF o.status NOT IN ('approved', 'completed') THEN
        RAISE EXCEPTION 'Pelunasan rental hanya bisa dilakukan untuk pesanan yang sudah disetujui';
      END IF;
      IF NEW.amount < o.rentals_total - v_rental_dp THEN
        RAISE EXCEPTION 'Nominal pelunasan rental kurang dari sisa tagihan rental (Rp %)',
                        (o.rentals_total - v_rental_dp)::bigint;
      END IF;
    END IF;

  ELSE
    IF o.status NOT IN ('approved', 'completed') THEN
      RAISE EXCEPTION 'Pelunasan hanya bisa dilakukan untuk pesanan yang sudah disetujui';
    END IF;
    SELECT COALESCE(SUM(amount), 0) INTO v_dp
      FROM payments WHERE order_id = NEW.order_id AND type = 'dp' AND status = 'verified';
    IF NEW.amount < o.total_amount - v_dp THEN
      RAISE EXCEPTION 'Nominal pelunasan kurang dari sisa tagihan (Rp %)', (o.total_amount - v_dp)::bigint;
    END IF;
  END IF;
  RETURN NEW;
END $$;

CREATE OR REPLACE FUNCTION trg_payments_after() RETURNS trigger
LANGUAGE plpgsql AS $$
BEGIN
  IF NEW.status = 'verified' THEN
    UPDATE orders o
       SET lunas_at = now()
     WHERE o.id = NEW.order_id
       AND o.lunas_at IS NULL
       -- seluruh tagihan acara (paket + add-on) terbayar
       AND (SELECT COALESCE(SUM(p.amount), 0) FROM payments p
             WHERE p.order_id = o.id AND p.status = 'verified'
               AND p.type NOT IN ('rental_dp', 'rental_pelunasan')) >= o.total_amount
       -- dan seluruh tagihan rental terbayar (bila ada)
       AND (o.rentals_total <= 0
            OR (SELECT COALESCE(SUM(p.amount), 0) FROM payments p
                 WHERE p.order_id = o.id AND p.status = 'verified'
                   AND p.type IN ('rental_dp', 'rental_pelunasan')) >= o.rentals_total);
  END IF;
  RETURN NEW;
END $$;

-- ---------------------------------------------------------------------------
-- 7. Guard orders: setujui wajib DP acara (bila ada paket) DAN DP rental
--    (bila ada sewa); pembatalan menghitung kompensasi dari DP acara + DP
--    rental; penyelesaian mewajibkan barang rental sudah dikembalikan semua.
-- ---------------------------------------------------------------------------
CREATE OR REPLACE FUNCTION trg_orders_guard() RETURNS trigger
LANGUAGE plpgsql AS $$
DECLARE
  v_dp numeric;
BEGIN
  IF NEW.status IS DISTINCT FROM OLD.status THEN
    IF NOT (
         (OLD.status = 'pending_verification' AND NEW.status IN ('approved', 'cancelled'))
      OR (OLD.status = 'approved'             AND NEW.status IN ('cancelled', 'completed'))
    ) THEN
      RAISE EXCEPTION 'Status pesanan tidak boleh berubah dari % ke %', OLD.status, NEW.status;
    END IF;

    IF NEW.status = 'approved' THEN
      IF OLD.package_id IS NOT NULL AND NOT EXISTS (
        SELECT 1 FROM payments
         WHERE order_id = NEW.id AND type = 'dp' AND status = 'verified'
      ) THEN
        RAISE EXCEPTION 'DP belum diverifikasi, pesanan belum bisa disetujui';
      END IF;
      IF OLD.rentals_total > 0 AND NOT EXISTS (
        SELECT 1 FROM payments
         WHERE order_id = NEW.id AND type = 'rental_dp' AND status = 'verified'
      ) THEN
        RAISE EXCEPTION 'DP rental belum diverifikasi, pesanan belum bisa disetujui';
      END IF;
      IF NEW.event_date < fn_today_wib() THEN
        RAISE EXCEPTION 'Tanggal acara sudah lewat, pesanan tidak bisa disetujui';
      END IF;
    END IF;

    IF NEW.status = 'cancelled' THEN
      IF OLD.lunas_at IS NOT NULL THEN
        RAISE EXCEPTION 'Pesanan yang sudah lunas tidak bisa dibatalkan';
      END IF;
      NEW.cancelled_at := COALESCE(NEW.cancelled_at, now());
      IF OLD.status = 'approved' THEN
        -- DP Non-Refundable: DP acara + DP rental yang sah menjadi kompensasi
        SELECT COALESCE(SUM(amount), 0) INTO v_dp
        FROM payments
        WHERE order_id = NEW.id AND type IN ('dp', 'rental_dp') AND status = 'verified';
        NEW.compensation_amount := v_dp;
      END IF;
    END IF;

    IF NEW.status = 'completed' THEN
      IF NOT fn_rentals_reconciled(NEW.id) THEN
        RAISE EXCEPTION 'Masih ada barang rental yang belum dikembalikan, pesanan belum bisa diselesaikan';
      END IF;
      IF OLD.package_id IS NOT NULL AND NEW.event_date > fn_today_wib() THEN
        RAISE EXCEPTION 'Acara belum berlangsung, status belum bisa diubah menjadi Completed';
      END IF;
      NEW.completed_at := COALESCE(NEW.completed_at, now());
    END IF;
  END IF;

  -- Data inti terkunci setelah pesanan disetujui
  IF OLD.status <> 'pending_verification' AND (
         NEW.event_date    IS DISTINCT FROM OLD.event_date
      OR NEW.package_id    IS DISTINCT FROM OLD.package_id
      OR NEW.total_amount  IS DISTINCT FROM OLD.total_amount
  ) THEN
    RAISE EXCEPTION 'Tanggal, paket, dan total biaya terkunci setelah pesanan disetujui';
  END IF;

  RETURN NEW;
END $$;

-- Pesanan rental murni (tanpa paket acara) tidak mengambil kuota acara;
-- pembatalan pesanan melepas kuota rental setiap baris sewanya.
CREATE OR REPLACE FUNCTION trg_orders_after_status() RETURNS trigger
LANGUAGE plpgsql AS $$
BEGIN
  IF NEW.status = 'approved' AND NEW.package_id IS NOT NULL THEN
    PERFORM fn_quota_take(NEW.event_date);                    -- kuota ACARA
  END IF;

  IF NEW.status = 'cancelled' THEN
    IF OLD.status = 'approved' AND OLD.package_id IS NOT NULL THEN
      PERFORM fn_quota_release(NEW.event_date);               -- lepas kuota acara
    END IF;
    -- lepas kuota rental untuk setiap baris sewa
    PERFORM fn_rental_quota_release(r.start_date, r.quantity)
      FROM order_rentals r
     WHERE r.order_id = NEW.id;
    UPDATE event_assignments SET status = 'dibatalkan'
     WHERE order_id = NEW.id AND status IN ('ditawarkan', 'diterima');
    UPDATE payments SET status = 'rejected', reject_reason = 'Pesanan dibatalkan'
     WHERE order_id = NEW.id AND status = 'pending';
  END IF;

  INSERT INTO order_status_logs (order_id, from_status, to_status, changed_by, note)
  VALUES (NEW.id, OLD.status, NEW.status,
          NULLIF(current_setting('app.user_id', true), '')::bigint,
          NULLIF(current_setting('app.note', true), ''));
  RETURN NEW;
END $$;

-- ---------------------------------------------------------------------------
-- 8. View ringkasan pesanan rental untuk Owner dan daftar milik pelanggan
--    (memasukkan pesanan rental murni yang tidak ikut v_order_ringkas karena
--    tanpa paket acara).
-- ---------------------------------------------------------------------------
DROP VIEW IF EXISTS v_rental_ringkas;
CREATE VIEW v_rental_ringkas AS
SELECT o.id,
       o.code,
       o.status,
       o.event_date,
       o.event_time,
       o.event_location,
       o.notes,
       o.rentals_total,
       o.compensation_amount,
       o.lunas_at,
       o.cancelled_at,
       o.completed_at,
       o.created_at,
       COALESCE(pay.rental_dibayar, 0) AS rental_dibayar,
       (o.rentals_total - COALESCE(pay.rental_dibayar, 0)) AS rental_sisa,
       COALESCE(pay.total_dibayar, 0) AS total_dibayar,
       c.id AS customer_id,
       c.name AS customer_name,
       c.phone AS customer_phone,
       COALESCE(n.jumlah_barang, 0) AS jumlah_barang
FROM orders o
JOIN users c ON c.id = o.customer_id
LEFT JOIN LATERAL (
  SELECT SUM(p.amount) FILTER (WHERE p.type IN ('rental_dp', 'rental_pelunasan')) AS rental_dibayar,
         SUM(p.amount) AS total_dibayar
  FROM payments p
  WHERE p.order_id = o.id AND p.status = 'verified'
) pay ON true
LEFT JOIN LATERAL (
  SELECT COUNT(*) AS jumlah_barang FROM order_rentals r WHERE r.order_id = o.id
) n ON true
WHERE EXISTS (SELECT 1 FROM order_rentals x WHERE x.order_id = o.id);

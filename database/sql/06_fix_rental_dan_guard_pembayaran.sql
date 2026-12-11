-- =====================================================================
-- 06_fix_rental_dan_guard_pembayaran.sql
-- Perbaikan hasil audit. IDEMPOTENT (aman dijalankan berulang).
--
-- 1) Pesanan rental mandiri tidak bisa dibuat: skema menolak
--    (package_id NULL + rentals_total 0) lewat chk_orders_type, dan
--    chk_orders_total memasukkan rentals_total ke total_amount padahal
--    seluruh logika rental (05) memisahkan tagihan rental dari tagihan acara.
-- 2) trg_payments_guard versi 05 menghapus proteksi UPDATE dari versi 02
--    (pembayaran 'rejected' bisa jadi 'verified' lagi, nominal pending bisa
--    diubah). Di sini proteksi UPDATE dipulihkan + cabang rental dipertahankan.
-- =====================================================================

-- ---------- 1) Constraint pesanan ----------
ALTER TABLE orders DROP CONSTRAINT IF EXISTS chk_orders_total;
ALTER TABLE orders ADD CONSTRAINT chk_orders_total
  CHECK (total_amount = package_price + addons_total);   -- tagihan ACARA; rental ada di rentals_total

ALTER TABLE orders DROP CONSTRAINT IF EXISTS chk_orders_type;

CREATE OR REPLACE FUNCTION trg_orders_type_check() RETURNS trigger
LANGUAGE plpgsql AS $$
BEGIN
  -- Dicek saat COMMIT: pesanan harus berupa pertunjukan, penyewaan, atau keduanya.
  IF NEW.package_id IS NULL
     AND NOT EXISTS (SELECT 1 FROM order_rentals WHERE order_id = NEW.id) THEN
    RAISE EXCEPTION 'Pesanan harus berisi paket pertunjukan atau barang rental';
  END IF;
  RETURN NULL;
END $$;

DROP TRIGGER IF EXISTS trg_orders_type_check ON orders;
CREATE CONSTRAINT TRIGGER trg_orders_type_check
  AFTER INSERT ON orders
  DEFERRABLE INITIALLY DEFERRED
  FOR EACH ROW EXECUTE FUNCTION trg_orders_type_check();

-- ---------- 2) Guard pembayaran (UPDATE dipulihkan + cabang rental) ----------
CREATE OR REPLACE FUNCTION trg_payments_guard() RETURNS trigger
LANGUAGE plpgsql AS $$
DECLARE
  o           orders%ROWTYPE;
  v_dp        numeric;
  v_rental_dp numeric;
BEGIN
  IF TG_OP = 'UPDATE' THEN
    IF OLD.status <> 'pending' THEN
      RAISE EXCEPTION 'Pembayaran yang sudah diproses tidak dapat diubah lagi';
    END IF;

    IF NEW.order_id    IS DISTINCT FROM OLD.order_id
       OR NEW.type        IS DISTINCT FROM OLD.type
       OR NEW.method      IS DISTINCT FROM OLD.method
       OR NEW.amount      IS DISTINCT FROM OLD.amount
       OR NEW.proof_path  IS DISTINCT FROM OLD.proof_path
       OR NEW.received_by IS DISTINCT FROM OLD.received_by
       OR NEW.created_at  IS DISTINCT FROM OLD.created_at THEN
      RAISE EXCEPTION 'Data utama pembayaran tidak dapat diubah';
    END IF;

    IF NEW.status NOT IN ('verified', 'rejected') THEN
      RAISE EXCEPTION 'Status pembayaran tidak valid';
    END IF;

    SELECT * INTO o FROM orders WHERE id = NEW.order_id;
    IF NOT FOUND THEN
      RAISE EXCEPTION 'Pesanan pembayaran tidak ditemukan';
    END IF;

    -- Penolakan otomatis akibat pembatalan pesanan tetap diperbolehkan.
    IF NEW.status = 'rejected' AND o.status = 'cancelled' THEN
      RETURN NEW;
    END IF;

    IF NEW.type = 'dp' THEN
      IF o.status <> 'pending_verification' THEN
        RAISE EXCEPTION 'DP hanya dapat diverifikasi saat pesanan menunggu verifikasi';
      END IF;
      IF NEW.amount < o.min_dp_amount THEN
        RAISE EXCEPTION 'Nominal DP kurang dari minimal (Rp %)', o.min_dp_amount::bigint;
      END IF;

    ELSIF NEW.type = 'rental_dp' THEN
      IF o.status NOT IN ('pending_verification', 'approved') THEN
        RAISE EXCEPTION 'DP rental hanya dapat diproses saat pesanan menunggu verifikasi atau sudah disetujui';
      END IF;
      IF NEW.amount < fn_rental_min_dp(o.id) THEN
        RAISE EXCEPTION 'Nominal DP rental kurang dari minimal (Rp %)', fn_rental_min_dp(o.id)::bigint;
      END IF;

    ELSIF NEW.type = 'rental_pelunasan' THEN
      IF o.status NOT IN ('approved', 'completed') THEN
        RAISE EXCEPTION 'Pelunasan rental hanya dapat diproses untuk pesanan yang disetujui';
      END IF;
      SELECT COALESCE(SUM(amount), 0) INTO v_rental_dp
        FROM payments WHERE order_id = NEW.order_id AND type = 'rental_dp' AND status = 'verified';
      IF NEW.amount < o.rentals_total - v_rental_dp THEN
        RAISE EXCEPTION 'Nominal pelunasan rental kurang dari sisa tagihan rental (Rp %)',
                        (o.rentals_total - v_rental_dp)::bigint;
      END IF;

    ELSE  -- pelunasan acara
      IF o.status NOT IN ('approved', 'completed') THEN
        RAISE EXCEPTION 'Pelunasan hanya dapat diproses untuk pesanan yang disetujui';
      END IF;
      SELECT COALESCE(SUM(amount), 0) INTO v_dp
        FROM payments WHERE order_id = NEW.order_id AND type = 'dp' AND status = 'verified';
      IF NEW.amount < o.total_amount - v_dp THEN
        RAISE EXCEPTION 'Nominal pelunasan kurang dari sisa tagihan (Rp %)', (o.total_amount - v_dp)::bigint;
      END IF;
    END IF;

    RETURN NEW;
  END IF;

  -- ===== INSERT (sama dengan versi 05) =====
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
      FROM payments WHERE order_id = NEW.order_id AND type = 'rental_dp' AND status = 'verified';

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

-- ---------- 3) Pesan galat pengembalian rental: '%s' menghasilkan "Gitar"s ----------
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
    RAISE EXCEPTION 'Jumlah pengembalian "%" melebihi jumlah sewa (sisa % unit)',
      v_r.item_name_snapshot, v_r.quantity - v_sudah;
  END IF;

  NEW.returned_at := COALESCE(NEW.returned_at, now());
  RETURN NEW;
END $$;

-- ============================================================================
-- 97_rental_test_scenarios.sql — UJI SKENARIO MODUL RENTAL (level database)
-- ----------------------------------------------------------------------------
-- Menjalankan 16 skenario end-to-end siklus rental di dalam database dan
-- menuliskan hasilnya ke tabel sementara rental_selftest_results.
--
-- Cara jalankan:
--   php artisan rental:verify                              (dibungkus transaksi + rollback)
--   psql -1 -f database/sql/97_rental_test_scenarios.sql   (psql: -1 = satu transaksi)
--
-- Semua data uji memakai penanda khusus (email *@selftest.example, kode
-- barang ST-*, nama paket SELFTEST) sehingga tidak mengganggu data sungguhan.
-- ============================================================================

CREATE TEMP TABLE IF NOT EXISTS rental_selftest_results (
    id       serial PRIMARY KEY,
    step     text NOT NULL,
    berhasil boolean NOT NULL,
    detail   text
);
DELETE FROM rental_selftest_results;

-- ---------------------------------------------------------------------------
-- 0. Pembersihan sisa data uji sebelumnya (untuk pemakaian tanpa rollback)
-- ---------------------------------------------------------------------------
-- Trigger penjaga rental dimatikan sementara agar riwayat uji lama
-- (pesanan non-pending) bisa dihapus, lalu dinyalakan kembali.
ALTER TABLE order_rentals DISABLE TRIGGER trg_order_rentals_before_delete;

DELETE FROM rental_returns rr
USING order_rentals r, orders o
WHERE rr.order_rental_id = r.id AND r.order_id = o.id
  AND o.customer_id IN (SELECT id FROM users WHERE email LIKE '%selftest%');
DELETE FROM payments WHERE order_id IN (
  SELECT o.id FROM orders o JOIN users u ON u.id = o.customer_id
  WHERE u.email LIKE '%selftest%');
DELETE FROM order_rentals WHERE order_id IN (
  SELECT o.id FROM orders o JOIN users u ON u.id = o.customer_id
  WHERE u.email LIKE '%selftest%');
DELETE FROM order_status_logs WHERE order_id IN (
  SELECT o.id FROM orders o JOIN users u ON u.id = o.customer_id
  WHERE u.email LIKE '%selftest%');
DELETE FROM app_notifications WHERE order_id IN (
  SELECT o.id FROM orders o JOIN users u ON u.id = o.customer_id
  WHERE u.email LIKE '%selftest%');
DELETE FROM orders WHERE customer_id IN (
  SELECT id FROM users WHERE email LIKE '%selftest%');
DELETE FROM users WHERE email LIKE '%selftest%';
DELETE FROM inventory_items WHERE code LIKE 'ST-%';
DELETE FROM packages WHERE name = 'SELFTEST Paket Acara';

ALTER TABLE order_rentals ENABLE TRIGGER trg_order_rentals_before_delete;

-- ---------------------------------------------------------------------------
-- Data uji: pelanggan, owner, barang (stok 4, harga 25.000/hari), paket acara
-- ---------------------------------------------------------------------------
INSERT INTO users (name, email, phone, password, role)
VALUES ('Pelanggan Selftest', 'selftest-cust@example.test', '628100000001', 'x', 'customer')
ON CONFLICT DO NOTHING;
INSERT INTO users (name, email, phone, password, role)
VALUES ('Owner Selftest', 'selftest-owner@example.test', '628100000002', 'x', 'owner')
ON CONFLICT DO NOTHING;

INSERT INTO inventory_items (code, name, category, status, stock_quantity, rental_price)
VALUES ('ST-GTR-01', 'Gitar Selftest', 'alat_musik', 'tersedia', 4, 25000)
ON CONFLICT (code) DO UPDATE SET stock_quantity = 4, rental_price = 25000, status = 'tersedia';

INSERT INTO packages (name, category, price, dancers_needed, musicians_needed, helpers_needed, is_active)
VALUES ('SELFTEST Paket Acara', 'musik', 100000, 0, 2, 1, true);

CREATE TEMP TABLE selftest_ids AS
SELECT (SELECT id FROM users WHERE email = 'selftest-cust@example.test')   AS cust,
       (SELECT id FROM users WHERE email = 'selftest-owner@example.test')  AS owner,
       (SELECT id FROM inventory_items WHERE code = 'ST-GTR-01')           AS item,
       (SELECT id FROM packages WHERE name = 'SELFTEST Paket Acara')       AS pkg;

-- ===========================================================================
-- #01  Setting rental tersedia
-- ===========================================================================
DO $$
DECLARE v1 int; v2 numeric;
BEGIN
  v1 := COALESCE(fn_setting('max_rental_units_per_day')::int, 0);
  v2 := COALESCE(fn_setting('rental_dp_percent')::numeric, 0);
  IF v1 <= 0 OR v2 <= 0 THEN
    RAISE EXCEPTION 'setting rental tidak lengkap';
  END IF;
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('01 Setting rental ada', true,
          format('max_rental_units_per_day=%s, rental_dp_percent=%s', v1, v2));
EXCEPTION WHEN OTHERS THEN
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('01 Setting rental ada', false, SQLERRM);
END $$;

-- ===========================================================================
-- #02  fn_rental_days: hitung hari sewa inklusif
-- ===========================================================================
DO $$
BEGIN
  IF fn_rental_days('2026-01-01', '2026-01-05') <> 5
     OR fn_rental_days('2026-01-01', '2026-01-01') <> 1 THEN
    RAISE EXCEPTION 'perhitungan hari salah';
  END IF;
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('02 fn_rental_days inklusif', true, '01-01 s/d 01-05 = 5 hari; 1 hari = 1');
EXCEPTION WHEN OTHERS THEN
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('02 fn_rental_days inklusif', false, SQLERRM);
END $$;

-- ===========================================================================
-- #03  fn_rental_quote: harga = 25000 x 2 unit x 3 hari = 150000; DP = 75000
-- ===========================================================================
DO $$
DECLARE q jsonb;
BEGIN
  q := fn_rental_quote(jsonb_build_array(
         jsonb_build_object('item_id', (SELECT item FROM selftest_ids), 'quantity', 2)),
         fn_today_wib() + 1, fn_today_wib() + 3);
  IF (q->>'items_total')::numeric <> 150000
     OR (q->>'min_dp_amount')::numeric <> 75000
     OR (q->>'days')::int <> 3
     OR (q->>'is_available')::boolean IS NOT TRUE THEN
    RAISE EXCEPTION 'kutipan salah: %', q::text;
  END IF;
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('03 fn_rental_quote harga & hari', true, 'total 150000, DP 75000, 3 hari');
EXCEPTION WHEN OTHERS THEN
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('03 fn_rental_quote harga & hari', false, SQLERRM);
END $$;

-- ===========================================================================
-- #04  fn_rental_quote menandai jumlah melebihi stok (5 > 4)
-- ===========================================================================
DO $$
DECLARE q jsonb;
BEGIN
  q := fn_rental_quote(jsonb_build_array(
         jsonb_build_object('item_id', (SELECT item FROM selftest_ids), 'quantity', 5)),
         fn_today_wib() + 1, fn_today_wib() + 3);
  IF (q->>'is_available')::boolean IS NOT FALSE THEN
    RAISE EXCEPTION 'kutipan seharusnya menandai stok kurang';
  END IF;
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('04 fn_rental_quote deteksi stok kurang', true, q->'items'->0->>'message');
EXCEPTION WHEN OTHERS THEN
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('04 fn_rental_quote deteksi stok kurang', false, SQLERRM);
END $$;

-- ===========================================================================
-- #05  Pemesanan rental order A (3 unit, besok s/d besok+2):
--      harga ditetapkan ulang database (input klien -1 diabaikan),
--      rentals_total = 225000, kuota rental +3, kuota ACARA tetap kosong
-- ===========================================================================
DO $$
DECLARE
  v_a    bigint;
  v_nama text;
  v_hrg  numeric;
  v_tot  numeric;
BEGIN
  INSERT INTO orders (customer_id, package_id, event_date, total_amount, min_dp_amount)
  VALUES ((SELECT cust FROM selftest_ids), NULL, fn_today_wib() + 2, 0, 0)
  RETURNING id INTO v_a;

  INSERT INTO order_rentals (order_id, item_id, quantity, item_name_snapshot,
                             price_at_order, start_date, end_date, subtotal)
  VALUES (v_a, (SELECT item FROM selftest_ids), 3, 'INPUT KLIEN DITOLAK',
          -1, fn_today_wib() + 1, fn_today_wib() + 3, -1);

  IF (SELECT rentals_total FROM orders WHERE id = v_a) <> 225000 THEN
    RAISE EXCEPTION 'rentals_total salah';
  END IF;

  SELECT item_name_snapshot, price_at_order, subtotal
    INTO v_nama, v_hrg, v_tot
  FROM order_rentals WHERE order_id = v_a;

  IF v_nama <> 'Gitar Selftest' OR v_hrg <> 25000 OR v_tot <> 225000 THEN
    RAISE EXCEPTION 'harga tidak di-set ulang oleh database: % / % / %', v_nama, v_hrg, v_tot;
  END IF;

  IF (SELECT COALESCE(booked_units, -1) FROM rental_quota WHERE quota_date = fn_today_wib() + 1) <> 3 THEN
    RAISE EXCEPTION 'kuota rental tidak tercatat';
  END IF;
  IF EXISTS (SELECT 1 FROM daily_quota) THEN
    RAISE EXCEPTION 'pesanan rental tidak boleh menyentuh kuota acara';
  END IF;

  ALTER TABLE selftest_ids ADD COLUMN IF NOT EXISTS order_a bigint;
  UPDATE selftest_ids SET order_a = v_a WHERE order_a IS NULL;

  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('05 Pesanan rental A: harga, rentals_total, kuota', true,
          format('rentals_total 225000; kuota rental besok = 3; kuota acara = 0 (order #%s)', v_a));
EXCEPTION WHEN OTHERS THEN
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('05 Pesanan rental A: harga, rentals_total, kuota', false, SQLERRM);
END $$;

-- ===========================================================================
-- #06  Sewa beririsan melebihi stok DITOLAK (tersisa 1, minta 2, tanggal sama)
-- ===========================================================================
DO $$
DECLARE v_a bigint; v_b bigint;
BEGIN
  SELECT order_a INTO v_a FROM selftest_ids;
  INSERT INTO orders (customer_id, package_id, event_date, total_amount, min_dp_amount)
  VALUES ((SELECT cust FROM selftest_ids), NULL, fn_today_wib() + 2, 0, 0)
  RETURNING id INTO v_b;
  BEGIN
    INSERT INTO order_rentals (order_id, item_id, quantity, item_name_snapshot,
                               price_at_order, start_date, end_date, subtotal)
    VALUES (v_b, (SELECT item FROM selftest_ids), 2, 'x', 25000,
            fn_today_wib() + 1, fn_today_wib() + 3, 150000);
    RAISE EXCEPTION 'TIDAK_DIPERKIRAKAN: sewa beririsan diterima padahal stok kurang';
  EXCEPTION
    WHEN others THEN
      IF SQLERRM LIKE 'TIDAK_DIPERKIRAKAN:%' THEN
        INSERT INTO rental_selftest_results (step, berhasil, detail)
        VALUES ('06 Sewa beririsan stok kurang ditolak', false, SQLERRM);
      ELSE
        INSERT INTO rental_selftest_results (step, berhasil, detail)
        VALUES ('06 Sewa beririsan stok kurang ditolak', true, SQLERRM);
      END IF;
  END;
  -- bersihkan pesanan bantu agar tidak mengganggu skenario lain
  DELETE FROM order_rentals WHERE order_id = v_b;
  DELETE FROM order_status_logs WHERE order_id = v_b;
  DELETE FROM orders WHERE id = v_b;
EXCEPTION WHEN OTHERS THEN
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('06 Sewa beririsan stok kurang ditolak', false, SQLERRM);
END $$;

-- ===========================================================================
-- #07  Sewa NON-beririsan diterima (2 unit, besok+10 s/d besok+11)
-- ===========================================================================
DO $$
DECLARE v_b bigint;
BEGIN
  INSERT INTO orders (customer_id, package_id, event_date, total_amount, min_dp_amount)
  VALUES ((SELECT cust FROM selftest_ids), NULL, fn_today_wib() + 11, 0, 0)
  RETURNING id INTO v_b;

  INSERT INTO order_rentals (order_id, item_id, quantity, item_name_snapshot,
                             price_at_order, start_date, end_date, subtotal)
  VALUES (v_b, (SELECT item FROM selftest_ids), 2, 'x', 25000,
          fn_today_wib() + 10, fn_today_wib() + 11, 100000);

  IF (SELECT COALESCE(booked_units, -1) FROM rental_quota WHERE quota_date = fn_today_wib() + 10) <> 2 THEN
    RAISE EXCEPTION 'kuota rental tanggal belakang tidak tercatat';
  END IF;

  ALTER TABLE selftest_ids ADD COLUMN IF NOT EXISTS order_b bigint;
  UPDATE selftest_ids SET order_b = v_b WHERE order_b IS NULL;

  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('07 Sewa non-beririsan diterima', true,
          format('2 unit di luar rentang A diterima (order #%s)', v_b));
EXCEPTION WHEN OTHERS THEN
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('07 Sewa non-beririsan diterima', false, SQLERRM);
END $$;

-- ===========================================================================
-- #08  Kuota rental TERPISAH dari kuota acara:
--      a) turunkan kuota rental menjadi 2 -> sewa tambahan tanggal sama ditolak
--      b) kembalikan kuota; setujui pesanan ACARA (dengan paket) -> daily_quota +1
-- ===========================================================================
DO $$
DECLARE v_ev bigint; v_id bigint; v_max int;
BEGIN
  SELECT COALESCE(fn_setting('max_rental_units_per_day')::int, 5) INTO v_max;
  UPDATE app_settings SET value = '2' WHERE key = 'max_rental_units_per_day';

  BEGIN
    INSERT INTO orders (customer_id, package_id, event_date, total_amount, min_dp_amount)
    VALUES ((SELECT cust FROM selftest_ids), NULL, fn_today_wib() + 2, 0, 0)
    RETURNING id INTO v_id;
    INSERT INTO order_rentals (order_id, item_id, quantity, item_name_snapshot,
                               price_at_order, start_date, end_date, subtotal)
    VALUES (v_id, (SELECT item FROM selftest_ids), 1, 'x', 25000,
            fn_today_wib() + 10, fn_today_wib() + 11, 50000);
    RAISE EXCEPTION 'TIDAK_DIPERKIRAKAN: kuota rental penuh tetap diterima';
  EXCEPTION
    WHEN others THEN
      IF SQLERRM LIKE 'TIDAK_DIPERKIRAKAN:%' THEN
        INSERT INTO rental_selftest_results (step, berhasil, detail)
        VALUES ('08a Kuota rental penuh ditolak', false, SQLERRM);
      ELSE
        INSERT INTO rental_selftest_results (step, berhasil, detail)
        VALUES ('08a Kuota rental penuh ditolak', true, SQLERRM);
      END IF;
  END;

  DELETE FROM order_rentals WHERE order_id = v_id;
  DELETE FROM order_status_logs WHERE order_id = v_id;
  DELETE FROM orders WHERE id = v_id;
  UPDATE app_settings SET value = v_max::text WHERE key = 'max_rental_units_per_day';

  -- Pesanan ACARA (dengan paket): buat + tambah barang rental selagi pending,
  -- unggah DP acara & DP rental, verifikasi keduanya, lalu setujui
  INSERT INTO orders (customer_id, package_id, event_date, event_location,
                      package_price, addons_total, total_amount, min_dp_amount)
  VALUES ((SELECT cust FROM selftest_ids), (SELECT pkg FROM selftest_ids),
          fn_today_wib() + 5, 'Lokasi Selftest', 100000, 0, 100000, 50000)
  RETURNING id INTO v_ev;

  -- 1 unit di rentang yang sama dengan A (sisa stok tepat 1)
  INSERT INTO order_rentals (order_id, item_id, quantity, item_name_snapshot,
                             price_at_order, start_date, end_date, subtotal)
  VALUES (v_ev, (SELECT item FROM selftest_ids), 1, 'x', 25000,
          fn_today_wib() + 1, fn_today_wib() + 2, 50000);

  INSERT INTO payments (order_id, type, method, amount, proof_path, received_by)
  VALUES (v_ev, 'dp', 'transfer', 50000, 'selftest/bukti.png', (SELECT cust FROM selftest_ids));
  INSERT INTO payments (order_id, type, method, amount, proof_path, received_by)
  VALUES (v_ev, 'rental_dp', 'transfer', 25000, 'selftest/bukti.png', (SELECT cust FROM selftest_ids));
  UPDATE payments SET status = 'verified', verified_by = (SELECT owner FROM selftest_ids), verified_at = now()
  WHERE order_id = v_ev AND status = 'pending';
  UPDATE orders SET status = 'approved' WHERE id = v_ev;

  IF (SELECT COALESCE(booked_slots, -1) FROM daily_quota WHERE event_date = fn_today_wib() + 5) <> 1 THEN
    RAISE EXCEPTION 'kuota acara tidak terambil saat pesanan acara disetujui';
  END IF;

  ALTER TABLE selftest_ids ADD COLUMN IF NOT EXISTS order_ev bigint;
  UPDATE selftest_ids SET order_ev = v_ev WHERE order_ev IS NULL;

  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('08b Kuota acara tetap bekerja (pesanan paket)', true,
          format('daily_quota besok+5 = 1 (order acara #%s)', v_ev));
EXCEPTION WHEN OTHERS THEN
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('08 Kuota rental vs acara', false, SQLERRM);
END $$;

-- ===========================================================================
-- #09  DP rental kurang dari minimal DITOLAK; sesuai minimal DITERIMA
-- ===========================================================================
DO $$
DECLARE v_a bigint; v_id bigint;
BEGIN
  SELECT order_a INTO v_a FROM selftest_ids;

  BEGIN
    INSERT INTO payments (order_id, type, method, amount, proof_path, received_by)
    VALUES (v_a, 'rental_dp', 'transfer', 100000, 'selftest/bukti.png', (SELECT cust FROM selftest_ids));
    RAISE EXCEPTION 'TIDAK_DIPERKIRAKAN: DP rental kurang dari minimal diterima';
  EXCEPTION
    WHEN others THEN
      IF SQLERRM LIKE 'TIDAK_DIPERKIRAKAN:%' THEN
        INSERT INTO rental_selftest_results (step, berhasil, detail)
        VALUES ('09a DP rental di bawah minimal ditolak', false, SQLERRM);
      ELSE
        INSERT INTO rental_selftest_results (step, berhasil, detail)
        VALUES ('09a DP rental di bawah minimal ditolak', true, SQLERRM);
      END IF;
  END;

  INSERT INTO payments (order_id, type, method, amount, proof_path, received_by)
  VALUES (v_a, 'rental_dp', 'transfer', 112500, 'selftest/bukti.png', (SELECT cust FROM selftest_ids))
  RETURNING id INTO v_id;

  ALTER TABLE selftest_ids ADD COLUMN IF NOT EXISTS dp_a bigint;
  UPDATE selftest_ids SET dp_a = v_id WHERE dp_a IS NULL;

  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('09b DP rental sesuai minimal diterima', true,
          format('DP 112500 = 50%% x 225000 (payment #%s)', v_id));
EXCEPTION WHEN OTHERS THEN
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('09 DP rental', false, SQLERRM);
END $$;

-- ===========================================================================
-- #10  Pesanan rental TIDAK bisa disetujui tanpa DP rental terverifikasi;
--      setelah DP diverifikasi, disetujui TANPA menyentuh kuota acara
-- ===========================================================================
DO $$
DECLARE v_a bigint;
BEGIN
  SELECT order_a INTO v_a FROM selftest_ids;

  BEGIN
    UPDATE orders SET status = 'approved' WHERE id = v_a;
    RAISE EXCEPTION 'TIDAK_DIPERKIRAKAN: pesanan rental disetujui tanpa DP rental';
  EXCEPTION
    WHEN others THEN
      IF SQLERRM LIKE 'TIDAK_DIPERKIRAKAN:%' THEN
        INSERT INTO rental_selftest_results (step, berhasil, detail)
        VALUES ('10a Setujui tanpa DP rental ditolak', false, SQLERRM);
      ELSE
        INSERT INTO rental_selftest_results (step, berhasil, detail)
        VALUES ('10a Setujui tanpa DP rental ditolak', true, SQLERRM);
      END IF;
  END;

  UPDATE payments
     SET status = 'verified', verified_by = (SELECT owner FROM selftest_ids), verified_at = now()
   WHERE order_id = v_a AND type = 'rental_dp';
  UPDATE orders SET status = 'approved' WHERE id = v_a;

  IF (SELECT status FROM orders WHERE id = v_a) <> 'approved' THEN
    RAISE EXCEPTION 'pesanan rental gagal disetujui';
  END IF;
  -- Kuota acara tidak boleh terambil untuk tanggal pesanan rental murni
  IF EXISTS (SELECT 1
             FROM daily_quota q
             WHERE q.event_date = (SELECT event_date FROM orders WHERE id = v_a)) THEN
    RAISE EXCEPTION 'penyetujuan pesanan rental tidak boleh mengambil kuota acara';
  END IF;

  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('10b Pesanan rental disetujui tanpa kuota acara', true, 'status approved; daily_quota tetap kosong');
EXCEPTION WHEN OTHERS THEN
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('10 Persetujuan pesanan rental', false, SQLERRM);
END $$;

-- ===========================================================================
-- #11  Pelunasan rental: kurang dari sisa DITOLAK; sesuai -> lunas_at terisi
-- ===========================================================================
DO $$
DECLARE v_a bigint;
BEGIN
  SELECT order_a INTO v_a FROM selftest_ids;

  BEGIN
    INSERT INTO payments (order_id, type, method, amount, proof_path, received_by)
    VALUES (v_a, 'rental_pelunasan', 'transfer', 50000, 'selftest/bukti.png', (SELECT cust FROM selftest_ids));
    RAISE EXCEPTION 'TIDAK_DIPERKIRAKAN: pelunasan kurang dari sisa diterima';
  EXCEPTION
    WHEN others THEN
      IF SQLERRM LIKE 'TIDAK_DIPERKIRAKAN:%' THEN
        INSERT INTO rental_selftest_results (step, berhasil, detail)
        VALUES ('11a Pelunasan di bawah sisa ditolak', false, SQLERRM);
      ELSE
        INSERT INTO rental_selftest_results (step, berhasil, detail)
        VALUES ('11a Pelunasan di bawah sisa ditolak', true, SQLERRM);
      END IF;
  END;

  INSERT INTO payments (order_id, type, method, amount, proof_path, received_by)
  VALUES (v_a, 'rental_pelunasan', 'transfer', 112500, 'selftest/bukti.png', (SELECT cust FROM selftest_ids));
  UPDATE payments SET status = 'verified', verified_by = (SELECT owner FROM selftest_ids), verified_at = now()
  WHERE order_id = v_a AND type = 'rental_pelunasan';

  IF (SELECT lunas_at FROM orders WHERE id = v_a) IS NULL THEN
    RAISE EXCEPTION 'lunas_at tidak terisi padahal tagihan rental terbayar penuh';
  END IF;

  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('11b Pelunasan rental sampai lunas', true, 'lunas_at terisi otomatis oleh database');
EXCEPTION WHEN OTHERS THEN
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('11 Pelunasan rental', false, SQLERRM);
END $$;

-- ===========================================================================
-- #12  Pengembalian barang: tidak boleh melebihi jumlah sewa;
--      kondisi rusak mengurangi stok fisik (4 -> 3)
-- ===========================================================================
DO $$
DECLARE v_a bigint; v_r bigint; v_sisa int;
BEGIN
  SELECT order_a INTO v_a FROM selftest_ids;
  SELECT id INTO v_r FROM order_rentals WHERE order_id = v_a;

  INSERT INTO rental_returns (order_rental_id, quantity, condition, returned_by)
  VALUES (v_r, 2, 'baik', (SELECT owner FROM selftest_ids));

  BEGIN
    INSERT INTO rental_returns (order_rental_id, quantity, condition, returned_by)
    VALUES (v_r, 3, 'baik', (SELECT owner FROM selftest_ids));
    RAISE EXCEPTION 'TIDAK_DIPERKIRAKAN: pengembalian melebihi jumlah sewa diterima';
  EXCEPTION
    WHEN others THEN
      IF SQLERRM LIKE 'TIDAK_DIPERKIRAKAN:%' THEN
        INSERT INTO rental_selftest_results (step, berhasil, detail)
        VALUES ('12a Pengembalian melebihi sewa ditolak', false, SQLERRM);
      ELSE
        INSERT INTO rental_selftest_results (step, berhasil, detail)
        VALUES ('12a Pengembalian melebihi sewa ditolak', true, SQLERRM);
      END IF;
  END;

  INSERT INTO rental_returns (order_rental_id, quantity, condition, returned_by, notes)
  VALUES (v_r, 1, 'rusak', (SELECT owner FROM selftest_ids), 'Fret bengkok');

  SELECT stock_quantity INTO v_sisa FROM inventory_items WHERE id = (SELECT item FROM selftest_ids);
  IF v_sisa <> 3 THEN
    RAISE EXCEPTION 'stok tidak berkurang untuk barang rusak (stok: %)', v_sisa;
  END IF;

  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('12b Pengembalian dicatat; unit rusak mengurangi stok', true, 'stok 4 -> 3; total kembali 3 dari 3');
EXCEPTION WHEN OTHERS THEN
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('12 Pengembalian barang', false, SQLERRM);
END $$;

-- ===========================================================================
-- #13  fn_rentals_reconciled: FALSE saat belum penuh, TRUE setelah lengkap
-- ===========================================================================
DO $$
DECLARE v_a bigint; v_b bigint; v_ok bool;
BEGIN
  SELECT order_a INTO v_a FROM selftest_ids;
  SELECT order_b INTO v_b FROM selftest_ids;

  IF fn_rentals_reconciled(v_b) IS NOT FALSE THEN
    RAISE EXCEPTION 'order B belum kembali, seharusnya belum reconciled';
  END IF;
  v_ok := fn_rentals_reconciled(v_a);
  IF v_ok IS NOT TRUE THEN
    RAISE EXCEPTION 'order A sudah kembali semua, seharusnya reconciled';
  END IF;

  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('13 fn_rentals_reconciled', true, 'A = true, B = false (benar)');
EXCEPTION WHEN OTHERS THEN
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('13 fn_rentals_reconciled', false, SQLERRM);
END $$;

-- ===========================================================================
-- #14  Penyelesaian: pesanan acara DENGAN rental belum dikembalikan DITOLAK;
--      pesanan rental purna boleh diselesaikan (walau tanggal sewa belum lewat)
-- ===========================================================================
DO $$
DECLARE v_a bigint; v_ev bigint;
BEGIN
  SELECT order_a INTO v_a FROM selftest_ids;
  SELECT order_ev INTO v_ev FROM selftest_ids;

  BEGIN
    UPDATE orders SET status = 'completed' WHERE id = v_ev;
    RAISE EXCEPTION 'TIDAK_DIPERKIRAKAN: pesanan acara selesai padahal barang rental belum kembali';
  EXCEPTION
    WHEN others THEN
      IF SQLERRM LIKE 'TIDAK_DIPERKIRAKAN:%' THEN
        INSERT INTO rental_selftest_results (step, berhasil, detail)
        VALUES ('14a Acara ditolak: barang rental belum kembali', false, SQLERRM);
      ELSE
        INSERT INTO rental_selftest_results (step, berhasil, detail)
        VALUES ('14a Acara ditolak: barang rental belum kembali', true, SQLERRM);
      END IF;
  END;

  UPDATE orders SET status = 'completed' WHERE id = v_a;
  IF (SELECT status FROM orders WHERE id = v_a) <> 'completed' THEN
    RAISE EXCEPTION 'pesanan rental purna gagal diselesaikan';
  END IF;

  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('14b Pesanan rental purna diselesaikan', true, 'status completed; completed_at terisi');
EXCEPTION WHEN OTHERS THEN
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('14 Penyelesaian pesanan', false, SQLERRM);
END $$;

-- ===========================================================================
-- #15  Pembatalan: kuota rental dilepas, DP rental menjadi kompensasi,
--      pembayaran pending ditolak
-- ===========================================================================
DO $$
DECLARE v_b bigint; v_id bigint; v_kuota int; v_komp numeric; v_tolak int;
BEGIN
  SELECT order_b INTO v_b FROM selftest_ids;

  -- Pesanan B disetujui dengan DP rental (stok 2 unit sudah dilepas A? tidak: A selesai,
  -- tapi B masih memegang 2 unit di tanggal besok+10)
  INSERT INTO payments (order_id, type, method, amount, proof_path, received_by)
  VALUES (v_b, 'rental_dp', 'transfer', 50000, 'selftest/bukti.png', (SELECT cust FROM selftest_ids));
  UPDATE payments SET status = 'verified', verified_by = (SELECT owner FROM selftest_ids), verified_at = now()
  WHERE order_id = v_b AND type = 'rental_dp';
  UPDATE orders SET status = 'approved' WHERE id = v_b;

  -- pembayaran pending untuk diuji ikut ditolak saat pembatalan
  INSERT INTO payments (order_id, type, method, amount, proof_path, received_by)
  VALUES (v_b, 'rental_pelunasan', 'transfer', 50000, 'selftest/bukti.png', (SELECT cust FROM selftest_ids))
  RETURNING id INTO v_id;

  UPDATE orders SET status = 'cancelled', cancel_reason = 'Selftest batal' WHERE id = v_b;

  SELECT booked_units INTO v_kuota FROM rental_quota WHERE quota_date = fn_today_wib() + 10;
  SELECT compensation_amount INTO v_komp FROM orders WHERE id = v_b;
  SELECT COUNT(*) INTO v_tolak FROM payments WHERE order_id = v_b AND status = 'rejected';

  IF v_kuota <> 0 THEN
    RAISE EXCEPTION 'kuota rental tidak dilepas saat pembatalan (sisa %)', v_kuota;
  END IF;
  IF v_komp <> 50000 THEN
    RAISE EXCEPTION 'kompensasi bukan DP rental yang terverifikasi (%s)', v_komp;
  END IF;
  IF v_tolak < 1 THEN
    RAISE EXCEPTION 'pembayaran pending tidak ikut ditolak saat pembatalan';
  END IF;

  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('15 Pembatalan: kuota lepas, kompensasi DP, pending ditolak', true,
          format('kuota besok+10 = 0; kompensasi 50000; %s pembayaran ditolak', v_tolak));
EXCEPTION WHEN OTHERS THEN
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('15 Pembatalan pesanan rental', false, SQLERRM);
END $$;

-- ===========================================================================
-- #16  Kalender kuota rental berfungsi
-- ===========================================================================
DO $$
DECLARE v_baris int; v_max int;
BEGIN
  SELECT COUNT(*) INTO v_baris FROM fn_rental_kalender(fn_today_wib(), fn_today_wib() + 13);
  SELECT max_units INTO v_max FROM fn_rental_kalender(fn_today_wib(), fn_today_wib()) ;
  IF v_baris <> 14 OR v_max IS NULL THEN
    RAISE EXCEPTION 'kalender kuota rental salah (baris: %)', v_baris;
  END IF;
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('16 fn_rental_kalender', true, format('14 hari terbaca, maks %s unit/hari', v_max));
EXCEPTION WHEN OTHERS THEN
  INSERT INTO rental_selftest_results (step, berhasil, detail)
  VALUES ('16 fn_rental_kalender', false, SQLERRM);
END $$;

-- ---------------------------------------------------------------------------
-- Ringkasan (tanpa RAISE agar detail tetap terbaca oleh pemanggil;
-- php artisan rental:verify yang memutuskan lulus/gagal dari tabel ini)
-- ---------------------------------------------------------------------------
INSERT INTO rental_selftest_results (step, berhasil, detail)
SELECT 'RINGKASAN', (COUNT(*) FILTER (WHERE NOT berhasil) = 0),
       format('%s/%s skenario lulus', COUNT(*) FILTER (WHERE berhasil), COUNT(*))
FROM rental_selftest_results
WHERE step <> 'RINGKASAN';

--
-- PostgreSQL database dump
--

\restrict scY3pOwCiZdFUSYS2YdwN3y3rRtlUodjXNdZivXmVBBajVfoxiDfuwYKgEFE8Pl

-- Dumped from database version 18.6 (Homebrew)
-- Dumped by pg_dump version 18.6 (Homebrew)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Name: assignment_role; Type: TYPE; Schema: public; Owner: -
--

CREATE TYPE public.assignment_role AS ENUM (
    'korlap',
    'penari',
    'pemusik',
    'helper'
);


--
-- Name: assignment_status; Type: TYPE; Schema: public; Owner: -
--

CREATE TYPE public.assignment_status AS ENUM (
    'ditawarkan',
    'diterima',
    'ditolak',
    'dibatalkan'
);


--
-- Name: item_category; Type: TYPE; Schema: public; Owner: -
--

CREATE TYPE public.item_category AS ENUM (
    'kostum',
    'aksesoris',
    'alat_musik'
);


--
-- Name: item_status; Type: TYPE; Schema: public; Owner: -
--

CREATE TYPE public.item_status AS ENUM (
    'tersedia',
    'dipinjam',
    'rusak',
    'hilang'
);


--
-- Name: order_status; Type: TYPE; Schema: public; Owner: -
--

CREATE TYPE public.order_status AS ENUM (
    'pending_verification',
    'approved',
    'cancelled',
    'completed'
);


--
-- Name: package_category; Type: TYPE; Schema: public; Owner: -
--

CREATE TYPE public.package_category AS ENUM (
    'tari',
    'musik'
);


--
-- Name: payment_method; Type: TYPE; Schema: public; Owner: -
--

CREATE TYPE public.payment_method AS ENUM (
    'transfer',
    'qris',
    'ewallet',
    'tunai'
);


--
-- Name: payment_status; Type: TYPE; Schema: public; Owner: -
--

CREATE TYPE public.payment_status AS ENUM (
    'pending',
    'verified',
    'rejected'
);


--
-- Name: payment_type; Type: TYPE; Schema: public; Owner: -
--

CREATE TYPE public.payment_type AS ENUM (
    'dp',
    'pelunasan',
    'rental_dp',
    'rental_pelunasan'
);


--
-- Name: return_condition; Type: TYPE; Schema: public; Owner: -
--

CREATE TYPE public.return_condition AS ENUM (
    'baik',
    'rusak',
    'hilang'
);


--
-- Name: user_role; Type: TYPE; Schema: public; Owner: -
--

CREATE TYPE public.user_role AS ENUM (
    'customer',
    'owner',
    'korlap',
    'helper',
    'penari',
    'pemusik'
);


--
-- Name: fn_cairkan_honor(bigint, bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_cairkan_honor(p_order_id bigint, p_owner_id bigint) RETURNS TABLE(jumlah_penerima integer, total_honor numeric)
    LANGUAGE plpgsql
    AS $$
DECLARE
  o orders%ROWTYPE;
BEGIN
  IF NOT EXISTS (SELECT 1 FROM users WHERE id = p_owner_id AND role = 'owner') THEN
    RAISE EXCEPTION 'Hanya Owner yang dapat mencairkan honor';
  END IF;

  SELECT * INTO o FROM orders WHERE id = p_order_id FOR UPDATE;
  IF NOT FOUND THEN
    RAISE EXCEPTION 'Pesanan tidak ditemukan';
  END IF;
  IF o.status <> 'completed' THEN
    RAISE EXCEPTION 'Honor hanya bisa dicairkan setelah acara berstatus Completed';
  END IF;
  IF o.lunas_at IS NULL THEN
    RAISE EXCEPTION 'Honor hanya bisa dicairkan setelah pesanan Lunas';
  END IF;
  IF EXISTS (SELECT 1 FROM honorariums h JOIN event_assignments ea ON ea.id = h.assignment_id
              WHERE ea.order_id = p_order_id) THEN
    RAISE EXCEPTION 'Honor untuk pesanan ini sudah pernah dicairkan';
  END IF;
  IF NOT EXISTS (SELECT 1 FROM event_assignments
                  WHERE order_id = p_order_id AND status = 'diterima' AND attended_at IS NOT NULL) THEN
    RAISE EXCEPTION 'Belum ada presensi tim untuk acara ini';
  END IF;

  INSERT INTO honorariums (assignment_id, amount, paid_by, paid_at)
  SELECT ea.id, r.amount, p_owner_id, now()
    FROM event_assignments ea
    JOIN honor_rates r ON r.role = ea.role
   WHERE ea.order_id = p_order_id AND ea.status = 'diterima' AND ea.attended_at IS NOT NULL;

  RETURN QUERY
  SELECT COUNT(*)::int, COALESCE(SUM(h.amount), 0)
    FROM honorariums h JOIN event_assignments ea ON ea.id = h.assignment_id
   WHERE ea.order_id = p_order_id;
END $$;


--
-- Name: fn_generate_order_code(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_generate_order_code() RETURNS character varying
    LANGUAGE sql
    AS $$
  SELECT 'SNG-' || to_char(now() AT TIME ZONE 'Asia/Jakarta', 'YYMMDD')
         || '-' || lpad(nextval('order_code_seq')::text, 4, '0')
$$;


--
-- Name: fn_hitung_biaya(bigint, bigint[]); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_hitung_biaya(p_package_id bigint, p_addon_ids bigint[] DEFAULT '{}'::bigint[]) RETURNS TABLE(package_price numeric, addons_total numeric, total_amount numeric, min_dp_amount numeric)
    LANGUAGE plpgsql STABLE
    AS $$
DECLARE
  v_pkg    numeric;
  v_addons numeric;
  v_ids    bigint[];
  v_found  int;
  v_pct    numeric;
BEGIN
  SELECT p.price INTO v_pkg FROM packages p WHERE p.id = p_package_id AND p.is_active;
  IF NOT FOUND THEN
    RAISE EXCEPTION 'Paket tidak ditemukan atau sudah tidak aktif';
  END IF;

  SELECT COALESCE(array_agg(DISTINCT x), '{}') INTO v_ids FROM unnest(COALESCE(p_addon_ids, '{}')) x;

  SELECT COUNT(*), COALESCE(SUM(a.price), 0) INTO v_found, v_addons
  FROM addons a WHERE a.id = ANY (v_ids) AND a.is_active;

  IF v_found <> COALESCE(array_length(v_ids, 1), 0) THEN
    RAISE EXCEPTION 'Ada add-on yang tidak ditemukan atau sudah tidak aktif';
  END IF;

  v_pct := fn_setting('dp_percent')::numeric;
  package_price  := v_pkg;
  addons_total   := v_addons;
  total_amount   := v_pkg + v_addons;
  min_dp_amount  := CEIL(total_amount * v_pct / 100);
  RETURN NEXT;
END $$;


--
-- Name: fn_kalender(date, date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_kalender(p_from date, p_to date) RETURNS TABLE(event_date date, booked_slots integer, max_slots integer, available_slots integer, is_full boolean)
    LANGUAGE sql STABLE
    AS $$
  SELECT (p_from + i)::date,
         COALESCE(q.booked_slots, 0),
         m.v,
         GREATEST(m.v - COALESCE(q.booked_slots, 0), 0),
         COALESCE(q.booked_slots, 0) >= m.v
  FROM generate_series(0, p_to - p_from) AS i
  CROSS JOIN (SELECT fn_setting('max_events_per_day')::int AS v) m
  LEFT JOIN daily_quota q ON q.event_date = (p_from + i)::date
  ORDER BY 1
$$;


--
-- Name: fn_quota_release(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_quota_release(p_date date) RETURNS void
    LANGUAGE plpgsql
    AS $$
BEGIN
  UPDATE daily_quota SET booked_slots = booked_slots - 1 WHERE event_date = p_date;
END $$;


--
-- Name: fn_quota_take(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_quota_take(p_date date) RETURNS void
    LANGUAGE plpgsql
    AS $$
DECLARE
  v_max    int := fn_setting('max_events_per_day')::int;
  v_booked int;
BEGIN
  INSERT INTO daily_quota (event_date, booked_slots) VALUES (p_date, 0)
  ON CONFLICT (event_date) DO NOTHING;

  SELECT booked_slots INTO v_booked FROM daily_quota WHERE event_date = p_date FOR UPDATE;  -- kunci baris

  IF v_booked >= v_max THEN
    RAISE EXCEPTION 'Kuota tanggal % sudah penuh (maksimal % acara per hari)',
                    to_char(p_date, 'DD-MM-YYYY'), v_max;
  END IF;

  UPDATE daily_quota SET booked_slots = booked_slots + 1 WHERE event_date = p_date;
END $$;


--
-- Name: fn_rental_days(date, date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_rental_days(p_start date, p_end date) RETURNS integer
    LANGUAGE sql IMMUTABLE
    AS $$
  SELECT GREATEST((p_end - p_start) + 1, 1)
$$;


--
-- Name: fn_rental_item_available(bigint, date, date, bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_rental_item_available(p_item_id bigint, p_start date, p_end date, p_exclude_order bigint DEFAULT NULL::bigint) RETURNS integer
    LANGUAGE sql STABLE
    AS $$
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


--
-- Name: fn_rental_kalender(date, date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_rental_kalender(p_from date, p_to date) RETURNS TABLE(quota_date date, booked_units integer, max_units integer, available_units integer, is_full boolean)
    LANGUAGE sql STABLE
    AS $$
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


--
-- Name: fn_rental_min_dp(bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_rental_min_dp(p_order_id bigint) RETURNS numeric
    LANGUAGE sql STABLE
    AS $$
  SELECT CEIL(o.rentals_total
              * COALESCE(fn_setting('rental_dp_percent'), '50')::numeric / 100)
  FROM orders o WHERE o.id = p_order_id
$$;


--
-- Name: fn_rental_paid(bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_rental_paid(p_order_id bigint) RETURNS numeric
    LANGUAGE sql STABLE
    AS $$
  SELECT COALESCE(SUM(amount), 0) FROM payments
   WHERE order_id = p_order_id
     AND status = 'verified'
     AND type IN ('rental_dp', 'rental_pelunasan')
$$;


--
-- Name: fn_rental_quota_release(date, integer); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_rental_quota_release(p_date date, p_units integer) RETURNS void
    LANGUAGE plpgsql
    AS $$
BEGIN
  IF p_units IS NULL OR p_units <= 0 THEN RETURN; END IF;
  UPDATE rental_quota
     SET booked_units = GREATEST(booked_units - p_units, 0)
   WHERE quota_date = p_date;
END $$;


--
-- Name: fn_rental_quota_take(date, integer); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_rental_quota_take(p_date date, p_units integer) RETURNS void
    LANGUAGE plpgsql
    AS $$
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


--
-- Name: fn_rental_quote(jsonb, date, date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_rental_quote(p_items jsonb, p_start date, p_end date) RETURNS jsonb
    LANGUAGE plpgsql STABLE
    AS $$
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


--
-- Name: fn_rentals_reconciled(bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_rentals_reconciled(p_order_id bigint) RETURNS boolean
    LANGUAGE sql STABLE
    AS $$
  SELECT NOT EXISTS (
    SELECT 1 FROM order_rentals r
    WHERE r.order_id = p_order_id
      AND r.quantity > (SELECT COALESCE(SUM(rr.quantity), 0)
                          FROM rental_returns rr
                         WHERE rr.order_rental_id = r.id)
  )
$$;


--
-- Name: fn_setting(text); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_setting(p_key text) RETURNS text
    LANGUAGE sql STABLE
    AS $$ SELECT value FROM app_settings WHERE key = p_key $$;


--
-- Name: fn_today_wib(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_today_wib() RETURNS date
    LANGUAGE sql STABLE
    AS $$ SELECT (now() AT TIME ZONE 'Asia/Jakarta')::date $$;


--
-- Name: trg_assign_before_insert(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.trg_assign_before_insert() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
DECLARE
  o orders%ROWTYPE;
  u users%ROWTYPE;
BEGIN
  SELECT * INTO o FROM orders WHERE id = NEW.order_id;
  IF o.status <> 'approved' THEN
    RAISE EXCEPTION 'Penugasan hanya bisa dibuat untuk pesanan berstatus Approved';
  END IF;
  NEW.event_date := o.event_date;

  SELECT * INTO u FROM users WHERE id = NEW.user_id;
  IF NOT u.is_active THEN
    RAISE EXCEPTION '% sudah tidak aktif', u.name;
  END IF;
  IF u.role::text <> NEW.role::text THEN
    RAISE EXCEPTION '% tidak terdaftar sebagai %', u.name, NEW.role;
  END IF;

  IF NEW.status IN ('ditawarkan', 'diterima') THEN
    IF EXISTS (SELECT 1 FROM event_assignments
                WHERE user_id = NEW.user_id AND event_date = NEW.event_date
                  AND status IN ('ditawarkan', 'diterima')) THEN
      RAISE EXCEPTION '% sudah punya penugasan lain pada tanggal tersebut', u.name;
    END IF;
    IF NEW.role = 'korlap' AND EXISTS (SELECT 1 FROM event_assignments
                WHERE order_id = NEW.order_id AND role = 'korlap'
                  AND status IN ('ditawarkan', 'diterima')) THEN
      RAISE EXCEPTION 'Pesanan ini sudah memiliki Korlap';
    END IF;
  END IF;
  RETURN NEW;
END $$;


--
-- Name: trg_assign_before_update(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.trg_assign_before_update() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
BEGIN
  IF NEW.status IS DISTINCT FROM OLD.status THEN
    IF NOT (
         (OLD.status = 'ditawarkan' AND NEW.status IN ('diterima', 'ditolak', 'dibatalkan'))
      OR (OLD.status = 'diterima'   AND NEW.status = 'dibatalkan')
    ) THEN
      RAISE EXCEPTION 'Status penugasan tidak boleh berubah dari % ke %', OLD.status, NEW.status;
    END IF;
    IF NEW.status IN ('diterima', 'ditolak') THEN
      NEW.responded_at := COALESCE(NEW.responded_at, now());
    END IF;
  END IF;

  IF NEW.attended_at IS NOT NULL AND OLD.attended_at IS NULL THEN
    IF NEW.event_date > fn_today_wib() THEN
      RAISE EXCEPTION 'Presensi baru bisa dicatat pada hari acara';
    END IF;
  END IF;
  RETURN NEW;
END $$;


--
-- Name: trg_loans_before_insert(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.trg_loans_before_insert() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
DECLARE
  v_status item_status;
  v_name   text;
  v_stock  integer;
  v_order  order_status;
BEGIN
  SELECT status INTO v_order FROM orders WHERE id = NEW.order_id;
  IF v_order <> 'approved' THEN
    RAISE EXCEPTION 'Barang hanya bisa dipinjam untuk pesanan berstatus Approved';
  END IF;

  SELECT status, name, stock_quantity
    INTO v_status, v_name, v_stock
    FROM inventory_items
   WHERE id = NEW.item_id
   FOR UPDATE;

  IF v_status <> 'tersedia' THEN
    RAISE EXCEPTION 'Barang "%" tidak tersedia (status: %)', v_name, v_status;
  END IF;

  IF COALESCE(v_stock, 0) <= 0 THEN
    RAISE EXCEPTION 'Stok barang "%" habis dan tidak dapat dipinjam', v_name;
  END IF;

  IF EXISTS (
    SELECT 1
    FROM order_rentals r
    JOIN orders o ON o.id = r.order_id
    WHERE r.item_id = NEW.item_id
      AND o.status IN ('pending_verification', 'approved')
      AND r.end_date >= (CURRENT_TIMESTAMP AT TIME ZONE 'Asia/Jakarta')::date
  ) THEN
    RAISE EXCEPTION 'Barang "%" sudah dipesan untuk rental dan tidak dapat dipinjam', v_name;
  END IF;

  RETURN NEW;
END $$;


--
-- Name: trg_loans_sync(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.trg_loans_sync() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
BEGIN
  IF TG_OP = 'INSERT' THEN
    UPDATE inventory_items SET status = 'dipinjam' WHERE id = NEW.item_id;
  ELSE
    IF OLD.returned_at IS NOT NULL THEN
      RAISE EXCEPTION 'Barang ini sudah tercatat dikembalikan';
    END IF;
    IF NEW.returned_at IS NOT NULL THEN
      UPDATE inventory_items
         SET status = CASE NEW.return_condition
                        WHEN 'baik'  THEN 'tersedia'::item_status
                        WHEN 'rusak' THEN 'rusak'::item_status
                        ELSE              'hilang'::item_status END
       WHERE id = NEW.item_id;
    END IF;
  END IF;
  RETURN NEW;
END $$;


--
-- Name: trg_orders_after_insert(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.trg_orders_after_insert() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
BEGIN
  INSERT INTO order_status_logs (order_id, from_status, to_status, changed_by)
  VALUES (NEW.id, NULL, NEW.status, NULLIF(current_setting('app.user_id', true), '')::bigint);
  RETURN NEW;
END $$;


--
-- Name: trg_orders_after_status(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.trg_orders_after_status() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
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


--
-- Name: trg_orders_guard(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.trg_orders_guard() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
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


--
-- Name: trg_payments_after(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.trg_payments_after() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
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


--
-- Name: trg_payments_guard(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.trg_payments_guard() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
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


--
-- Name: trg_rental_returns_after(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.trg_rental_returns_after() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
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


--
-- Name: trg_rental_returns_guard(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.trg_rental_returns_guard() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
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


--
-- Name: trg_rentals_after(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.trg_rentals_after() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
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


--
-- Name: trg_rentals_before_delete(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.trg_rentals_before_delete() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
DECLARE
  v_status order_status;
BEGIN
  SELECT status INTO v_status FROM orders WHERE id = OLD.order_id FOR UPDATE;
  IF v_status <> 'pending_verification' THEN
    RAISE EXCEPTION 'Barang rental hanya bisa dihapus saat pesanan masih menunggu verifikasi DP';
  END IF;
  RETURN OLD;
END $$;


--
-- Name: trg_rentals_guard(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.trg_rentals_guard() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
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


--
-- Name: trg_set_updated_at(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.trg_set_updated_at() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
BEGIN
  NEW.updated_at := now();
  RETURN NEW;
END $$;


SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: addons; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.addons (
    id bigint NOT NULL,
    name character varying(150) NOT NULL,
    description text,
    price numeric(14,2) NOT NULL,
    extra_dancers smallint DEFAULT 0 NOT NULL,
    extra_musicians smallint DEFAULT 0 NOT NULL,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp with time zone DEFAULT now() NOT NULL,
    updated_at timestamp with time zone DEFAULT now() NOT NULL,
    CONSTRAINT addons_extra_dancers_check CHECK ((extra_dancers >= 0)),
    CONSTRAINT addons_extra_musicians_check CHECK ((extra_musicians >= 0)),
    CONSTRAINT addons_price_check CHECK ((price >= (0)::numeric))
);


--
-- Name: addons_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.addons ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY (
    SEQUENCE NAME public.addons_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: app_notifications; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.app_notifications (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    title character varying(200) NOT NULL,
    body text NOT NULL,
    type character varying(50) DEFAULT 'info'::character varying NOT NULL,
    order_id bigint,
    read_at timestamp with time zone,
    created_at timestamp with time zone DEFAULT now() NOT NULL
);


--
-- Name: app_notifications_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.app_notifications ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY (
    SEQUENCE NAME public.app_notifications_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: app_settings; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.app_settings (
    key character varying(60) NOT NULL,
    value text NOT NULL,
    description text,
    updated_at timestamp with time zone DEFAULT now() NOT NULL
);


--
-- Name: cache; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration bigint NOT NULL
);


--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration bigint NOT NULL
);


--
-- Name: daily_quota; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.daily_quota (
    event_date date NOT NULL,
    booked_slots integer DEFAULT 0 NOT NULL,
    updated_at timestamp with time zone DEFAULT now() NOT NULL,
    CONSTRAINT daily_quota_booked_slots_check CHECK ((booked_slots >= 0))
);


--
-- Name: event_assignments; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.event_assignments (
    id bigint NOT NULL,
    order_id bigint NOT NULL,
    user_id bigint NOT NULL,
    role public.assignment_role NOT NULL,
    instrument character varying(100),
    event_date date NOT NULL,
    status public.assignment_status DEFAULT 'ditawarkan'::public.assignment_status NOT NULL,
    assigned_by bigint,
    responded_at timestamp with time zone,
    attended_at timestamp with time zone,
    attendance_by bigint,
    created_at timestamp with time zone DEFAULT now() NOT NULL,
    updated_at timestamp with time zone DEFAULT now() NOT NULL,
    CONSTRAINT chk_assign_attend CHECK (((attended_at IS NULL) OR (status = 'diterima'::public.assignment_status)))
);


--
-- Name: event_assignments_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.event_assignments ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY (
    SEQUENCE NAME public.event_assignments_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection character varying(255) NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: gallery_items; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.gallery_items (
    id bigint NOT NULL,
    title character varying(150) NOT NULL,
    description text,
    media_url text NOT NULL,
    event_date date,
    is_published boolean DEFAULT true NOT NULL,
    created_at timestamp with time zone DEFAULT now() NOT NULL,
    updated_at timestamp with time zone DEFAULT now() NOT NULL
);


--
-- Name: gallery_items_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.gallery_items ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY (
    SEQUENCE NAME public.gallery_items_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: honor_rates; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.honor_rates (
    role public.assignment_role NOT NULL,
    amount numeric(14,2) NOT NULL,
    updated_at timestamp with time zone DEFAULT now() NOT NULL,
    CONSTRAINT honor_rates_amount_check CHECK ((amount >= (0)::numeric))
);


--
-- Name: honorariums; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.honorariums (
    id bigint NOT NULL,
    assignment_id bigint NOT NULL,
    amount numeric(14,2) NOT NULL,
    paid_by bigint NOT NULL,
    paid_at timestamp with time zone DEFAULT now() NOT NULL,
    CONSTRAINT honorariums_amount_check CHECK ((amount >= (0)::numeric))
);


--
-- Name: honorariums_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.honorariums ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY (
    SEQUENCE NAME public.honorariums_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: inventory_items; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.inventory_items (
    id bigint NOT NULL,
    code character varying(50) NOT NULL,
    name character varying(150) NOT NULL,
    category public.item_category NOT NULL,
    status public.item_status DEFAULT 'tersedia'::public.item_status NOT NULL,
    description text,
    image_url text,
    created_at timestamp with time zone DEFAULT now() NOT NULL,
    updated_at timestamp with time zone DEFAULT now() NOT NULL,
    stock_quantity integer DEFAULT 1 NOT NULL,
    rental_price numeric(14,2) DEFAULT 0 NOT NULL,
    subcategory character varying(100),
    unit_label character varying(20) DEFAULT 'Unit'::character varying NOT NULL
);


--
-- Name: inventory_items_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.inventory_items ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY (
    SEQUENCE NAME public.inventory_items_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: item_loans; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.item_loans (
    id bigint NOT NULL,
    item_id bigint NOT NULL,
    order_id bigint NOT NULL,
    borrowed_by bigint NOT NULL,
    borrowed_at timestamp with time zone DEFAULT now() NOT NULL,
    returned_at timestamp with time zone,
    returned_by bigint,
    return_condition public.return_condition,
    notes text,
    CONSTRAINT chk_loans_return CHECK (((returned_at IS NULL) OR ((return_condition IS NOT NULL) AND (returned_by IS NOT NULL))))
);


--
-- Name: item_loans_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.item_loans ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY (
    SEQUENCE NAME public.item_loans_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


--
-- Name: jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: order_addons; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.order_addons (
    order_id bigint NOT NULL,
    addon_id bigint NOT NULL,
    price_at_order numeric(14,2) NOT NULL,
    CONSTRAINT order_addons_price_at_order_check CHECK ((price_at_order >= (0)::numeric))
);


--
-- Name: order_code_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.order_code_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: order_rentals; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.order_rentals (
    id bigint NOT NULL,
    order_id bigint NOT NULL,
    item_id bigint NOT NULL,
    quantity integer NOT NULL,
    item_name_snapshot character varying(150) NOT NULL,
    price_at_order numeric(14,2) NOT NULL,
    start_date date NOT NULL,
    end_date date NOT NULL,
    subtotal numeric(14,2) NOT NULL,
    CONSTRAINT chk_rental_dates CHECK ((end_date >= start_date)),
    CONSTRAINT order_rentals_price_at_order_check CHECK ((price_at_order >= (0)::numeric)),
    CONSTRAINT order_rentals_quantity_check CHECK ((quantity > 0)),
    CONSTRAINT order_rentals_subtotal_check CHECK ((subtotal >= (0)::numeric))
);


--
-- Name: order_rentals_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.order_rentals ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY (
    SEQUENCE NAME public.order_rentals_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: order_status_logs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.order_status_logs (
    id bigint NOT NULL,
    order_id bigint NOT NULL,
    from_status public.order_status,
    to_status public.order_status NOT NULL,
    changed_by bigint,
    note text,
    created_at timestamp with time zone DEFAULT now() NOT NULL
);


--
-- Name: order_status_logs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.order_status_logs ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY (
    SEQUENCE NAME public.order_status_logs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: orders; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.orders (
    id bigint NOT NULL,
    code character varying(30) DEFAULT public.fn_generate_order_code() NOT NULL,
    customer_id bigint NOT NULL,
    package_id bigint,
    event_date date,
    event_time time without time zone,
    event_location text,
    notes text,
    status public.order_status DEFAULT 'pending_verification'::public.order_status NOT NULL,
    package_price numeric(14,2) DEFAULT 0 NOT NULL,
    addons_total numeric(14,2) DEFAULT 0 NOT NULL,
    total_amount numeric(14,2) NOT NULL,
    min_dp_amount numeric(14,2) NOT NULL,
    compensation_amount numeric(14,2) DEFAULT 0 NOT NULL,
    cancel_reason text,
    cancelled_at timestamp with time zone,
    completed_at timestamp with time zone,
    field_report text,
    lunas_at timestamp with time zone,
    created_at timestamp with time zone DEFAULT now() NOT NULL,
    updated_at timestamp with time zone DEFAULT now() NOT NULL,
    contact_name character varying(150),
    contact_phone character varying(30),
    rentals_total numeric(14,2) DEFAULT 0 NOT NULL,
    CONSTRAINT chk_orders_dp CHECK (((min_dp_amount >= (0)::numeric) AND (min_dp_amount <= total_amount))),
    CONSTRAINT chk_orders_total CHECK ((total_amount = (package_price + addons_total)))
);


--
-- Name: orders_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.orders ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY (
    SEQUENCE NAME public.orders_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: packages; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.packages (
    id bigint NOT NULL,
    name character varying(150) NOT NULL,
    category public.package_category NOT NULL,
    description text,
    price numeric(14,2) NOT NULL,
    dancers_needed smallint DEFAULT 0 NOT NULL,
    musicians_needed smallint DEFAULT 0 NOT NULL,
    helpers_needed smallint DEFAULT 1 NOT NULL,
    image_url text,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp with time zone DEFAULT now() NOT NULL,
    updated_at timestamp with time zone DEFAULT now() NOT NULL,
    CONSTRAINT packages_dancers_needed_check CHECK ((dancers_needed >= 0)),
    CONSTRAINT packages_helpers_needed_check CHECK ((helpers_needed >= 0)),
    CONSTRAINT packages_musicians_needed_check CHECK ((musicians_needed >= 0)),
    CONSTRAINT packages_price_check CHECK ((price >= (0)::numeric))
);


--
-- Name: packages_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.packages ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY (
    SEQUENCE NAME public.packages_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: payments; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.payments (
    id bigint NOT NULL,
    order_id bigint NOT NULL,
    type public.payment_type NOT NULL,
    method public.payment_method DEFAULT 'transfer'::public.payment_method NOT NULL,
    amount numeric(14,2) NOT NULL,
    proof_path text,
    received_by bigint,
    status public.payment_status DEFAULT 'pending'::public.payment_status NOT NULL,
    reject_reason text,
    verified_by bigint,
    verified_at timestamp with time zone,
    created_at timestamp with time zone DEFAULT now() NOT NULL,
    updated_at timestamp with time zone DEFAULT now() NOT NULL,
    CONSTRAINT chk_payments_proof CHECK (((method = 'tunai'::public.payment_method) OR (proof_path IS NOT NULL))),
    CONSTRAINT chk_payments_verified CHECK (((status <> 'verified'::public.payment_status) OR ((verified_by IS NOT NULL) AND (verified_at IS NOT NULL)))),
    CONSTRAINT payments_amount_check CHECK ((amount > (0)::numeric))
);


--
-- Name: payments_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.payments ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY (
    SEQUENCE NAME public.payments_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: personal_access_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.personal_access_tokens (
    id bigint NOT NULL,
    tokenable_type character varying(255) NOT NULL,
    tokenable_id bigint NOT NULL,
    name text NOT NULL,
    token character varying(64) NOT NULL,
    abilities text,
    last_used_at timestamp(0) without time zone,
    expires_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.personal_access_tokens_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.personal_access_tokens_id_seq OWNED BY public.personal_access_tokens.id;


--
-- Name: rental_quota; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.rental_quota (
    quota_date date NOT NULL,
    booked_units integer DEFAULT 0 NOT NULL,
    updated_at timestamp(0) with time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    CONSTRAINT rental_quota_booked_units_check CHECK ((booked_units >= 0))
);


--
-- Name: rental_returns; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.rental_returns (
    id bigint NOT NULL,
    order_rental_id bigint NOT NULL,
    quantity integer NOT NULL,
    condition character varying(255) NOT NULL,
    notes text,
    returned_by bigint NOT NULL,
    returned_at timestamp(0) with time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    CONSTRAINT rental_returns_condition_check CHECK (((condition)::text = ANY ((ARRAY['baik'::character varying, 'rusak'::character varying, 'hilang'::character varying])::text[])))
);


--
-- Name: rental_returns_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.rental_returns_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: rental_returns_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.rental_returns_id_seq OWNED BY public.rental_returns.id;


--
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(150) NOT NULL,
    email character varying(190) NOT NULL,
    phone character varying(30) NOT NULL,
    password character varying(255) NOT NULL,
    role public.user_role DEFAULT 'customer'::public.user_role NOT NULL,
    specialization character varying(100),
    is_active boolean DEFAULT true NOT NULL,
    remember_token character varying(100),
    created_at timestamp with time zone DEFAULT now() NOT NULL,
    updated_at timestamp with time zone DEFAULT now() NOT NULL
);


--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.users ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY (
    SEQUENCE NAME public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: v_arus_kas_bulanan; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.v_arus_kas_bulanan AS
 WITH masuk AS (
         SELECT (date_trunc('month'::text, (p.verified_at AT TIME ZONE 'Asia/Jakarta'::text)))::date AS bulan,
            sum(p.amount) AS pemasukan
           FROM public.payments p
          WHERE (p.status = 'verified'::public.payment_status)
          GROUP BY ((date_trunc('month'::text, (p.verified_at AT TIME ZONE 'Asia/Jakarta'::text)))::date)
        ), keluar AS (
         SELECT (date_trunc('month'::text, (h.paid_at AT TIME ZONE 'Asia/Jakarta'::text)))::date AS bulan,
            sum(h.amount) AS pengeluaran
           FROM public.honorariums h
          GROUP BY ((date_trunc('month'::text, (h.paid_at AT TIME ZONE 'Asia/Jakarta'::text)))::date)
        )
 SELECT COALESCE(m.bulan, k.bulan) AS bulan,
    COALESCE(m.pemasukan, (0)::numeric) AS pemasukan,
    COALESCE(k.pengeluaran, (0)::numeric) AS pengeluaran,
    (COALESCE(m.pemasukan, (0)::numeric) - COALESCE(k.pengeluaran, (0)::numeric)) AS arus_bersih
   FROM (masuk m
     FULL JOIN keluar k ON ((k.bulan = m.bulan)));


--
-- Name: v_order_ringkas; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.v_order_ringkas AS
 SELECT o.id,
    o.code,
    o.status,
    o.event_date,
    o.event_time,
    o.event_location,
    o.total_amount,
    o.min_dp_amount,
    o.compensation_amount,
    o.lunas_at,
    o.created_at,
    COALESCE(pay.dibayar, (0)::numeric) AS total_dibayar,
    (o.total_amount - COALESCE(pay.dibayar, (0)::numeric)) AS sisa_tagihan,
    c.id AS customer_id,
    c.name AS customer_name,
    c.phone AS customer_phone,
    pk.id AS package_id,
    pk.name AS package_name,
    k.korlap_id,
    k.korlap_name
   FROM ((((public.orders o
     JOIN public.users c ON ((c.id = o.customer_id)))
     JOIN public.packages pk ON ((pk.id = o.package_id)))
     LEFT JOIN LATERAL ( SELECT sum(p.amount) AS dibayar
           FROM public.payments p
          WHERE ((p.order_id = o.id) AND (p.status = 'verified'::public.payment_status))) pay ON (true))
     LEFT JOIN LATERAL ( SELECT u.id AS korlap_id,
            u.name AS korlap_name
           FROM (public.event_assignments ea
             JOIN public.users u ON ((u.id = ea.user_id)))
          WHERE ((ea.order_id = o.id) AND (ea.role = 'korlap'::public.assignment_role) AND (ea.status = ANY (ARRAY['ditawarkan'::public.assignment_status, 'diterima'::public.assignment_status])))
         LIMIT 1) k ON (true));


--
-- Name: v_owner_ringkasan; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.v_owner_ringkasan AS
 SELECT pendapatan_acara,
    pendapatan_kompensasi,
    pengeluaran_honor,
    jumlah_pending,
    jumlah_approved,
    jumlah_cancelled,
    jumlah_completed,
    pembayaran_menunggu_verifikasi,
    (pendapatan_acara + pendapatan_kompensasi) AS total_pendapatan,
    ((pendapatan_acara + pendapatan_kompensasi) - pengeluaran_honor) AS saldo_bersih
   FROM ( SELECT COALESCE(( SELECT sum(p.amount) AS sum
                   FROM (public.payments p
                     JOIN public.orders o ON ((o.id = p.order_id)))
                  WHERE ((p.status = 'verified'::public.payment_status) AND (o.status <> 'cancelled'::public.order_status))), (0)::numeric) AS pendapatan_acara,
            COALESCE(( SELECT sum(orders.compensation_amount) AS sum
                   FROM public.orders
                  WHERE (orders.status = 'cancelled'::public.order_status)), (0)::numeric) AS pendapatan_kompensasi,
            COALESCE(( SELECT sum(honorariums.amount) AS sum
                   FROM public.honorariums), (0)::numeric) AS pengeluaran_honor,
            ( SELECT count(*) AS count
                   FROM public.orders
                  WHERE (orders.status = 'pending_verification'::public.order_status)) AS jumlah_pending,
            ( SELECT count(*) AS count
                   FROM public.orders
                  WHERE (orders.status = 'approved'::public.order_status)) AS jumlah_approved,
            ( SELECT count(*) AS count
                   FROM public.orders
                  WHERE (orders.status = 'cancelled'::public.order_status)) AS jumlah_cancelled,
            ( SELECT count(*) AS count
                   FROM public.orders
                  WHERE (orders.status = 'completed'::public.order_status)) AS jumlah_completed,
            ( SELECT count(*) AS count
                   FROM public.payments
                  WHERE (payments.status = 'pending'::public.payment_status)) AS pembayaran_menunggu_verifikasi) s;


--
-- Name: v_rental_ringkas; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.v_rental_ringkas AS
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
    COALESCE(pay.rental_dibayar, (0)::numeric) AS rental_dibayar,
    (o.rentals_total - COALESCE(pay.rental_dibayar, (0)::numeric)) AS rental_sisa,
    COALESCE(pay.total_dibayar, (0)::numeric) AS total_dibayar,
    c.id AS customer_id,
    c.name AS customer_name,
    c.phone AS customer_phone,
    COALESCE(n.jumlah_barang, (0)::bigint) AS jumlah_barang
   FROM (((public.orders o
     JOIN public.users c ON ((c.id = o.customer_id)))
     LEFT JOIN LATERAL ( SELECT sum(p.amount) FILTER (WHERE (p.type = ANY (ARRAY['rental_dp'::public.payment_type, 'rental_pelunasan'::public.payment_type]))) AS rental_dibayar,
            sum(p.amount) AS total_dibayar
           FROM public.payments p
          WHERE ((p.order_id = o.id) AND (p.status = 'verified'::public.payment_status))) pay ON (true))
     LEFT JOIN LATERAL ( SELECT count(*) AS jumlah_barang
           FROM public.order_rentals r
          WHERE (r.order_id = o.id)) n ON (true))
  WHERE (EXISTS ( SELECT 1
           FROM public.order_rentals x
          WHERE (x.order_id = o.id)));


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: personal_access_tokens id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.personal_access_tokens ALTER COLUMN id SET DEFAULT nextval('public.personal_access_tokens_id_seq'::regclass);


--
-- Name: rental_returns id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_returns ALTER COLUMN id SET DEFAULT nextval('public.rental_returns_id_seq'::regclass);


--
-- Data for Name: addons; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.addons (id, name, description, price, extra_dancers, extra_musicians, is_active, created_at, updated_at) FROM stdin;
1	+2 Penari	Tambahan penari pertunjukan	100000.00	2	0	t	2026-10-13 09:26:22.051482+07	2026-10-13 09:26:22.051482+07
2	+1 Tari Ekstra	Tambahan satu pertunjukan tari	200000.00	0	0	t	2026-10-13 09:26:22.051482+07	2026-10-13 09:26:22.051482+07
3	Live Music	Tambahan pemusik untuk acara	500000.00	0	2	t	2026-10-13 09:26:22.051482+07	2026-10-13 09:26:22.051482+07
\.


--
-- Data for Name: app_notifications; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.app_notifications (id, user_id, title, body, type, order_id, read_at, created_at) FROM stdin;
1	1	Pesanan baru menunggu verifikasi	Pesanan SNG-261125-0001 dari Farah Al Faris Pane perlu dicek bukti DP-nya.	order_new	1	\N	2026-11-25 11:24:38.428669+07
2	1	Pesanan baru menunggu verifikasi	Pesanan SNG-261208-0002 dari farah perlu dicek bukti DP-nya.	order_new	2	\N	2026-12-08 11:10:19.608979+07
3	20	Pesanan dibatalkan	Pesanan SNG-261208-0002 dibatalkan. Alasan: gajadi	order_cancelled	2	\N	2026-12-08 11:10:39.372902+07
4	1	Pesanan baru menunggu verifikasi	Pesanan SNG-261209-0003 dari farah perlu dicek bukti DP-nya.	order_new	3	\N	2026-12-09 20:16:04.453683+07
5	20	Pesanan dibatalkan	Pesanan SNG-261209-0003 dibatalkan. Alasan: gajadi nikah, calon suaminya selingkuh astagfirullah	order_cancelled	3	\N	2026-12-09 20:17:24.474069+07
8	1	Pesanan rental baru	farah memesan rental Kostum Tari Sambut x1, Talempong Pakcik x1 (Rp 862.965) untuk - s/d -. Menunggu verifikasi DP rental.	rental	6	\N	2026-12-09 22:23:07.297952+07
9	1	Pembayaran rental menunggu verifikasi	Bukti DP Rental sebesar Rp 431.483 untuk pesanan rental SNG-261209-0006 menunggu verifikasi Anda.	rental	6	\N	2026-12-09 22:23:07.297952+07
10	19	Bukti DP ditolak	Pesanan SNG-261125-0001: dah lewat tanggal. Silakan unggah ulang bukti transfer.	dp_rejected	1	\N	2026-12-09 22:54:08.164309+07
11	1	Pesanan rental baru	farah memesan rental Talempong Ritm x1 (Rp 960.000) untuk - s/d -. Menunggu verifikasi DP rental.	rental	7	\N	2026-12-09 23:50:40.920045+07
12	1	Pembayaran rental menunggu verifikasi	Bukti DP Rental sebesar Rp 480.000 untuk pesanan rental SNG-261209-0007 menunggu verifikasi Anda.	rental	7	\N	2026-12-09 23:50:40.920045+07
13	20	Pesanan dibatalkan	Pesanan SNG-261209-0007 dibatalkan. Alasan: gak cukup	order_cancelled	7	\N	2026-12-10 06:58:27.736355+07
14	20	Pesanan dibatalkan	Pesanan SNG-261209-0006 dibatalkan. Alasan: gak cukup	order_cancelled	6	\N	2026-12-10 06:58:35.773293+07
15	19	Pesanan dibatalkan	Pesanan SNG-261125-0001 dibatalkan. Alasan: gaada bayar dp	order_cancelled	1	\N	2026-12-10 06:58:52.06991+07
16	1	Pesanan rental baru	farah memesan rental Bansi x1 (Rp 990.000) untuk - s/d -. Menunggu verifikasi DP rental.	rental	8	\N	2026-12-10 07:54:50.981634+07
17	1	Pembayaran rental menunggu verifikasi	Bukti DP Rental sebesar Rp 500.000 untuk pesanan rental SNG-261210-0008 menunggu verifikasi Anda.	rental	8	\N	2026-12-10 07:54:50.981634+07
18	1	Pesanan rental baru	Owner Sanggar memesan rental Bass x1 (Rp 1.290.000) untuk - s/d -. Menunggu verifikasi DP rental.	rental	9	\N	2026-12-10 07:59:08.147302+07
19	1	Pembayaran rental menunggu verifikasi	Bukti DP Rental sebesar Rp 800.000 untuk pesanan rental SNG-261210-0009 menunggu verifikasi Anda.	rental	9	\N	2026-12-10 07:59:08.147302+07
20	1	DP rental diverifikasi, pesanan disetujui	DP Rental Rp 800.000 untuk pesanan rental SNG-261210-0009 telah diverifikasi. Pesanan Anda sekarang disetujui. Terima kasih.	rental	9	\N	2026-12-10 08:38:08.014994+07
21	20	DP rental diverifikasi, pesanan disetujui	DP Rental Rp 500.000 untuk pesanan rental SNG-261210-0008 telah diverifikasi. Pesanan Anda sekarang disetujui. Terima kasih.	rental	8	\N	2026-12-10 08:39:47.301948+07
22	1	Pesanan rental baru	farah memesan rental Gitar Listrik x1 (Rp 1.410.000) untuk - s/d -. Menunggu verifikasi DP rental.	rental	10	\N	2026-12-10 13:25:42.779542+07
23	1	Pembayaran rental menunggu verifikasi	Bukti DP Rental sebesar Rp 800.000 untuk pesanan rental SNG-261210-0010 menunggu verifikasi Anda.	rental	10	\N	2026-12-10 13:25:42.779542+07
\.


--
-- Data for Name: app_settings; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.app_settings (key, value, description, updated_at) FROM stdin;
dp_percent	30	Persentase minimal DP dari total biaya	2026-10-13 09:26:16.051638+07
max_events_per_day	3	Kuota maksimal acara per hari	2026-10-13 09:26:16.051638+07
wa_number	6281234567890	Nomor WhatsApp sanggar (format 62...) - GANTI	2026-10-13 09:26:16.051638+07
bank_name	BCA	Nama bank - GANTI	2026-10-13 09:26:16.051638+07
bank_account_number	1234567890	Nomor rekening - GANTI	2026-10-13 09:26:16.051638+07
bank_account_name	Sanggar Seni	Atas nama rekening - GANTI	2026-10-13 09:26:16.051638+07
qris_url		URL gambar QRIS resmi sanggar	2026-10-13 09:26:16.051638+07
max_rental_units_per_day	5	Kuota maksimal unit barang rental yang mulai disewa per hari	2026-12-09 20:56:56.303063+07
rental_dp_percent	50	Persentase minimal DP untuk pembayaran rental	2026-12-09 20:56:56.303063+07
\.


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cache (key, value, expiration) FROM stdin;
\.


--
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cache_locks (key, owner, expiration) FROM stdin;
\.


--
-- Data for Name: daily_quota; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.daily_quota (event_date, booked_slots, updated_at) FROM stdin;
\.


--
-- Data for Name: event_assignments; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.event_assignments (id, order_id, user_id, role, instrument, event_date, status, assigned_by, responded_at, attended_at, attendance_by, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Data for Name: gallery_items; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.gallery_items (id, title, description, media_url, event_date, is_published, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: honor_rates; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.honor_rates (role, amount, updated_at) FROM stdin;
korlap	300000.00	2026-10-13 09:26:16.051638+07
penari	250000.00	2026-10-13 09:26:16.051638+07
pemusik	250000.00	2026-10-13 09:26:16.051638+07
helper	150000.00	2026-10-13 09:26:16.051638+07
\.


--
-- Data for Name: honorariums; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.honorariums (id, assignment_id, amount, paid_by, paid_at) FROM stdin;
\.


--
-- Data for Name: inventory_items; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.inventory_items (id, code, name, category, status, description, image_url, created_at, updated_at, stock_quantity, rental_price, subcategory, unit_label) FROM stdin;
1	ALT-001	Bass	alat_musik	tersedia	Alat musik petik bass modern	images/bass.png	2026-10-13 09:26:22.056557+07	2026-12-09 22:27:00.355407+07	1	430000.00	\N	Unit
2	ALT-002	Gitar Listrik	alat_musik	tersedia	Gitar elektrik untuk pertunjukan	images/gitarlistrik.png	2026-10-13 09:26:22.062051+07	2026-12-09 22:27:00.355407+07	1	470000.00	\N	Unit
3	ALT-003	Gitar Akustik	alat_musik	tersedia	Gitar akustik standar	images/gitarakustik.png	2026-10-13 09:26:22.063041+07	2026-12-09 22:27:00.355407+07	1	260000.00	\N	Unit
4	ALT-004	Drum	alat_musik	tersedia	Set drum akustik lengkap	images/drum.png	2026-10-13 09:26:22.063893+07	2026-12-09 22:27:00.355407+07	1	430000.00	\N	Unit
5	ALT-005	Talempong Melody	alat_musik	tersedia	Gong kecil melodis khas Minang	images/talempongcanang.png	2026-10-13 09:26:22.065568+07	2026-12-09 22:27:00.355407+07	1	430000.00	\N	Unit
6	ALT-006	Talempong Canang	alat_musik	tersedia	Perangkat musik tradisional	images/talempongcanang.png	2026-10-13 09:26:22.067126+07	2026-12-09 22:27:00.355407+07	1	200000.00	\N	Unit
7	ALT-007	Talempong Ritm	alat_musik	tersedia	Talempong pengatur tempo/ritme	images/talempongritmis.png	2026-10-13 09:26:22.068133+07	2026-12-09 22:27:00.355407+07	1	320000.00	\N	Unit
8	ALT-008	Talempong Pakcik	alat_musik	tersedia	Talempong ukuran khusus	images/talempongpakcik.png	2026-10-13 09:26:22.069006+07	2026-12-09 22:27:00.355407+07	1	220000.00	\N	Unit
9	ALT-009	Jimbei	alat_musik	tersedia	Gendang perkusi tradisional	images/jimbe.png	2026-10-13 09:26:22.069765+07	2026-12-09 22:27:00.355407+07	1	330000.00	\N	Unit
10	ALT-010	Sarunai	alat_musik	tersedia	Alat musik tiup tradisional	images/sarunai.png	2026-10-13 09:26:22.070648+07	2026-12-09 22:27:00.355407+07	1	460000.00	\N	Unit
11	ALT-011	Sarunai	alat_musik	tersedia	Alat musik tiup tradisional	images/sarunai.png	2026-10-13 09:26:22.071837+07	2026-12-09 22:27:00.355407+07	1	440000.00	\N	Unit
12	ALT-012	Sarunai	alat_musik	tersedia	Alat musik tiup tradisional	images/sarunai.png	2026-10-13 09:26:22.073029+07	2026-12-09 22:27:00.355407+07	1	450000.00	\N	Unit
13	ALT-013	Suling	alat_musik	tersedia	Suling bambu tradisional	images/suling.png	2026-10-13 09:26:22.074303+07	2026-12-09 22:27:00.355407+07	1	380000.00	\N	Unit
14	ALT-014	Suling	alat_musik	tersedia	Suling bambu tradisional	images/suling.png	2026-10-13 09:26:22.075614+07	2026-12-09 22:27:00.355407+07	1	450000.00	\N	Unit
15	ALT-015	Suling	alat_musik	tersedia	Suling bambu tradisional	images/suling.png	2026-10-13 09:26:22.076892+07	2026-12-09 22:27:00.355407+07	1	330000.00	\N	Unit
16	ALT-016	Suling	alat_musik	tersedia	Suling bambu tradisional	images/suling.png	2026-10-13 09:26:22.07813+07	2026-12-09 22:27:00.355407+07	1	260000.00	\N	Unit
17	ALT-017	Suling	alat_musik	tersedia	Suling bambu tradisional	images/suling.png	2026-10-13 09:26:22.079233+07	2026-12-09 22:27:00.355407+07	1	290000.00	\N	Unit
18	ALT-018	Flute	alat_musik	tersedia	Suling tiup modern	images/flute.png	2026-10-13 09:26:22.080152+07	2026-12-09 22:27:00.355407+07	1	380000.00	\N	Unit
19	ALT-019	Flute	alat_musik	tersedia	Suling tiup modern	images/flute.png	2026-10-13 09:26:22.081014+07	2026-12-09 22:27:00.355407+07	1	270000.00	\N	Unit
20	ALT-020	Bansi	alat_musik	tersedia	Suling khas Minangkabau	images/bansi.png	2026-10-13 09:26:22.08204+07	2026-12-09 22:27:00.355407+07	1	330000.00	\N	Unit
21	ALT-021	Bansi	alat_musik	tersedia	Suling khas Minangkabau	images/bansi.png	2026-10-13 09:26:22.083391+07	2026-12-09 22:27:00.355407+07	1	420000.00	\N	Unit
22	ALT-022	Bansi	alat_musik	tersedia	Suling khas Minangkabau	images/bansi.png	2026-10-13 09:26:22.084633+07	2026-12-09 22:27:00.355407+07	1	240000.00	\N	Unit
23	ALT-023	Synthesizer Digital	alat_musik	tersedia	Keyboard synthesizer elektronik	images/syntesizerdigital.png	2026-10-13 09:26:22.085527+07	2026-12-09 22:27:00.355407+07	1	290000.00	\N	Unit
24	ALT-024	Tambur	alat_musik	tersedia	Gendang besar tradisional	images/tambur.png	2026-10-13 09:26:22.086327+07	2026-12-09 22:27:00.355407+07	1	390000.00	\N	Unit
25	ALT-025	Tambur	alat_musik	tersedia	Gendang besar tradisional	images/tambur.png	2026-10-13 09:26:22.087274+07	2026-12-09 22:27:00.355407+07	1	310000.00	\N	Unit
26	ALT-026	Tambur	alat_musik	tersedia	Gendang besar tradisional	images/tambur.png	2026-10-13 09:26:22.089038+07	2026-12-09 22:27:00.355407+07	1	330000.00	\N	Unit
27	KST-001	Kostum Tari Tradisional Standar	kostum	tersedia	Kostum untuk pertunjukan tari	images/coverbajuadat.png	2026-10-13 09:26:22.090454+07	2026-12-09 22:27:00.355407+07	1	50000.00	\N	Unit
28	KST-002	Kostum Tari Tradisional Standar	kostum	tersedia	Kostum untuk pertunjukan tari	images/coverbajuadat.png	2026-10-13 09:26:22.091931+07	2026-12-09 22:27:00.355407+07	1	60000.00	\N	Unit
29	KST-003	Kostum Tari Tradisional Standar	kostum	tersedia	Kostum untuk pertunjukan tari	images/coverbajuadat.png	2026-10-13 09:26:22.093018+07	2026-12-09 22:27:00.355407+07	1	50000.00	\N	Unit
30	KST-004	Kostum Tari Tradisional Standar	kostum	tersedia	Kostum untuk pertunjukan tari	images/coverbajuadat.png	2026-10-13 09:26:22.093856+07	2026-12-09 22:27:00.355407+07	1	70000.00	\N	Unit
31	KST-005	Kostum Tari Tradisional Standar	kostum	tersedia	Kostum untuk pertunjukan tari	images/coverbajuadat.png	2026-10-13 09:26:22.094591+07	2026-12-09 22:27:00.355407+07	1	50000.00	\N	Unit
32	KST-006	Kostum Tari Tradisional Standar	kostum	tersedia	Kostum untuk pertunjukan tari	images/coverbajuadat.png	2026-10-13 09:26:22.095282+07	2026-12-09 22:27:00.355407+07	1	60000.00	\N	Unit
33	KST-007	Kostum Tari Sambut	kostum	tersedia	Kostum untuk pertunjukan tari	images/coverbajuadat.png	2026-10-13 09:26:22.096214+07	2026-12-09 22:27:00.355407+07	1	60000.00	\N	Unit
34	KST-008	Kostum Tari Sambut	kostum	tersedia	Kostum untuk pertunjukan tari	images/coverbajuadat.png	2026-10-13 09:26:22.097648+07	2026-12-09 22:27:00.355407+07	1	70000.00	\N	Unit
35	KST-009	Kostum Tari Sambut	kostum	tersedia	Kostum untuk pertunjukan tari	images/coverbajuadat.png	2026-10-13 09:26:22.098946+07	2026-12-09 22:27:00.355407+07	1	70000.00	\N	Unit
36	KST-010	Kostum Tari Sambut	kostum	tersedia	Kostum untuk pertunjukan tari	images/coverbajuadat.png	2026-10-13 09:26:22.100259+07	2026-12-09 22:27:00.355407+07	1	70000.00	\N	Unit
37	KST-011	Kostum Tari Sambut	kostum	tersedia	Kostum untuk pertunjukan tari	images/coverbajuadat.png	2026-10-13 09:26:22.101248+07	2026-12-09 22:27:00.355407+07	1	50000.00	\N	Unit
38	KST-012	Kostum Tari Sambut	kostum	tersedia	Kostum untuk pertunjukan tari	images/coverbajuadat.png	2026-10-13 09:26:22.102263+07	2026-12-09 22:27:00.355407+07	1	70000.00	\N	Unit
\.


--
-- Data for Name: item_loans; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.item_loans (id, item_id, order_id, borrowed_by, borrowed_at, returned_at, returned_by, return_condition, notes) FROM stdin;
\.


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.job_batches (id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at) FROM stdin;
\.


--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.jobs (id, queue, payload, attempts, reserved_at, available_at, created_at) FROM stdin;
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.migrations (id, migration, batch) FROM stdin;
17	0001_01_01_000001_create_cache_table	1
18	0001_01_01_000002_create_jobs_table	1
19	2026_10_11_141525_create_personal_access_tokens_table	1
20	2026_10_11_145257_create_sanggar_schema	1
21	2026_11_10_070211_add_contact_fields_to_orders_table	2
22	2026_12_09_171521_create_rental_returns_table	3
23	2026_12_09_180000_complete_rental_module	3
24	2026_12_10_172359_add_subcategory_and_unit_label_to_inventory_items_table	4
\.


--
-- Data for Name: order_addons; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.order_addons (order_id, addon_id, price_at_order) FROM stdin;
2	2	200000.00
3	1	100000.00
\.


--
-- Data for Name: order_rentals; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.order_rentals (id, order_id, item_id, quantity, item_name_snapshot, price_at_order, start_date, end_date, subtotal) FROM stdin;
6	6	38	1	Kostum Tari Sambut	65976.00	2026-12-10	2026-12-12	197928.00
7	6	8	1	Talempong Pakcik	221679.00	2026-12-10	2026-12-12	665037.00
8	7	7	1	Talempong Ritm	320000.00	2026-12-10	2026-12-12	960000.00
9	8	20	1	Bansi	330000.00	2026-12-11	2026-12-13	990000.00
10	9	1	1	Bass	430000.00	2026-12-11	2026-12-13	1290000.00
11	10	2	1	Gitar Listrik	470000.00	2026-12-11	2026-12-13	1410000.00
\.


--
-- Data for Name: order_status_logs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.order_status_logs (id, order_id, from_status, to_status, changed_by, note, created_at) FROM stdin;
1	1	\N	pending_verification	19	\N	2026-11-25 11:24:38.428669+07
2	2	\N	pending_verification	20	\N	2026-12-08 11:10:19.608979+07
3	2	pending_verification	cancelled	20	gajadi	2026-12-08 11:10:39.372902+07
4	3	\N	pending_verification	20	\N	2026-12-09 20:16:04.453683+07
5	3	pending_verification	cancelled	20	gajadi nikah, calon suaminya selingkuh astagfirullah	2026-12-09 20:17:24.474069+07
8	6	\N	pending_verification	20	\N	2026-12-09 22:23:07.297952+07
9	7	\N	pending_verification	20	\N	2026-12-09 23:50:40.920045+07
10	7	pending_verification	cancelled	1	gak cukup	2026-12-10 06:58:27.736355+07
11	6	pending_verification	cancelled	1	gak cukup	2026-12-10 06:58:35.773293+07
12	1	pending_verification	cancelled	1	gaada bayar dp	2026-12-10 06:58:52.06991+07
13	8	\N	pending_verification	20	\N	2026-12-10 07:54:50.981634+07
14	9	\N	pending_verification	1	\N	2026-12-10 07:59:08.147302+07
15	9	pending_verification	approved	1	Verifikasi pembayaran rental	2026-12-10 08:38:08.014994+07
16	8	pending_verification	approved	1	Verifikasi pembayaran rental	2026-12-10 08:39:47.301948+07
17	10	\N	pending_verification	20	\N	2026-12-10 13:25:42.779542+07
\.


--
-- Data for Name: orders; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.orders (id, code, customer_id, package_id, event_date, event_time, event_location, notes, status, package_price, addons_total, total_amount, min_dp_amount, compensation_amount, cancel_reason, cancelled_at, completed_at, field_report, lunas_at, created_at, updated_at, contact_name, contact_phone, rentals_total) FROM stdin;
2	SNG-261208-0002	20	1	2027-01-02	\N	medan medan medan	tema ulangtahun	cancelled	1500000.00	200000.00	1700000.00	510000.00	0.00	gajadi	2026-12-08 11:10:39.372902+07	\N	\N	\N	2026-12-08 11:10:19.608979+07	2026-12-08 11:10:39.372902+07	\N	\N	0.00
3	SNG-261209-0003	20	2	2027-04-10	\N	jalan perjuangan medan	untuk acara pernikahan	cancelled	2000000.00	100000.00	2100000.00	630000.00	0.00	gajadi nikah, calon suaminya selingkuh astagfirullah	2026-12-09 20:17:24.474069+07	\N	\N	\N	2026-12-09 20:16:04.453683+07	2026-12-09 20:17:24.474069+07	\N	\N	0.00
7	SNG-261209-0007	20	\N	2026-12-12	\N	Penyewaan barang — Sanggar Tri Arga	\N	cancelled	0.00	0.00	0.00	0.00	0.00	gak cukup	2026-12-10 06:58:27+07	\N	\N	\N	2026-12-09 23:50:40.920045+07	2026-12-10 06:58:27.736355+07	\N	\N	960000.00
6	SNG-261209-0006	20	\N	2026-12-12	\N	Penyewaan barang — Sanggar Tri Arga	cduidxuh	cancelled	0.00	0.00	0.00	0.00	0.00	gak cukup	2026-12-10 06:58:35+07	\N	\N	\N	2026-12-09 22:23:07.297952+07	2026-12-10 06:58:35.773293+07	\N	\N	862965.00
1	SNG-261125-0001	19	1	2026-11-30	\N	medan, jl berdikari	\N	cancelled	1500000.00	0.00	1500000.00	450000.00	0.00	gaada bayar dp	2026-12-10 06:58:52+07	\N	\N	\N	2026-11-25 11:24:38.428669+07	2026-12-10 06:58:52.06991+07	\N	\N	0.00
9	SNG-261210-0009	1	\N	2026-12-13	\N	Penyewaan barang — Sanggar Tri Arga	\N	approved	0.00	0.00	0.00	0.00	0.00	\N	\N	\N	\N	\N	2026-12-10 07:59:08.147302+07	2026-12-10 08:38:08.014994+07	\N	\N	1290000.00
8	SNG-261210-0008	20	\N	2026-12-13	\N	Penyewaan barang — Sanggar Tri Arga	\N	approved	0.00	0.00	0.00	0.00	0.00	\N	\N	\N	\N	\N	2026-12-10 07:54:50.981634+07	2026-12-10 08:39:47.301948+07	\N	\N	990000.00
10	SNG-261210-0010	20	\N	2026-12-13	\N	Penyewaan barang — Sanggar Tri Arga	getrywrr	pending_verification	0.00	0.00	0.00	0.00	0.00	\N	\N	\N	\N	\N	2026-12-10 13:25:42.779542+07	2026-12-10 13:25:42.779542+07	\N	\N	1410000.00
\.


--
-- Data for Name: packages; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.packages (id, name, category, description, price, dancers_needed, musicians_needed, helpers_needed, image_url, is_active, created_at, updated_at) FROM stdin;
1	Tari Sambut	tari	Pertunjukan tari untuk menyambut tamu dan memeriahkan acara.	1500000.00	6	4	2	\N	t	2026-10-13 09:26:22.04687+07	2026-10-13 09:26:22.04687+07
2	Tari Tradisional	tari	Pertunjukan tari tradisional dengan nuansa budaya yang khas.	2000000.00	8	4	2	\N	t	2026-10-13 09:26:22.04687+07	2026-10-13 09:26:22.04687+07
3	Musik dan Karawitan	musik	Pertunjukan musik dan karawitan untuk melengkapi acara Anda.	1800000.00	0	6	2	\N	t	2026-10-13 09:26:22.04687+07	2026-10-13 09:26:22.04687+07
\.


--
-- Data for Name: payments; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.payments (id, order_id, type, method, amount, proof_path, received_by, status, reject_reason, verified_by, verified_at, created_at, updated_at) FROM stdin;
2	2	dp	qris	510000.00	proofs/dp/xfsnjl4eRNWcDQrNCiLFvlJSQY14V8nlSFfPVsBN.png	\N	rejected	Pesanan dibatalkan	\N	\N	2026-12-08 11:10:19.608979+07	2026-12-08 11:10:39.372902+07
3	3	dp	transfer	700000.00	proofs/dp/4dP4XRPn1YQN8BX0Arbe8YzMrL1cJRYurLWI8fCo.pdf	\N	rejected	Pesanan dibatalkan	\N	\N	2026-12-09 20:16:04.453683+07	2026-12-09 20:17:24.474069+07
1	1	dp	transfer	450000.00	proofs/dp/2QoVMBJ3PYVLw6paw9628ty27B0hBLryYib99MxE.jpg	\N	rejected	dah lewat tanggal	1	2026-12-09 22:54:08.164309+07	2026-11-25 11:24:38.428669+07	2026-12-09 22:54:08.164309+07
5	7	rental_dp	transfer	480000.00	payments/ay93T3yqsiyvVuzq5J4Dc20aY5IyfBhNekZvUzRx.png	20	rejected	Pesanan dibatalkan	\N	\N	2026-12-09 23:50:40.920045+07	2026-12-10 06:58:27.736355+07
4	6	rental_dp	transfer	431483.00	payments/hL3W55EAiVt5GzOlclE9o9EUa9NK6steBuLeWCVq.pdf	20	rejected	Pesanan dibatalkan	\N	\N	2026-12-09 22:23:07.297952+07	2026-12-10 06:58:35.773293+07
7	9	rental_dp	transfer	800000.00	payments/7yJT7gLlTP45x3QBuPm1rIo8KZ3thaROEwWGY6cu.png	1	verified	\N	1	2026-12-10 08:38:08+07	2026-12-10 07:59:08.147302+07	2026-12-10 08:38:08.014994+07
6	8	rental_dp	transfer	500000.00	payments/hT3lGIela23iB5tGVOxeuMXyI2jXgN6pHqdN93fJ.png	20	verified	\N	1	2026-12-10 08:39:47+07	2026-12-10 07:54:50.981634+07	2026-12-10 08:39:47.301948+07
8	10	rental_dp	transfer	800000.00	payments/9VsmabxEzkLUVbTkjon7b6i0P9mg6hefkuSI8hEP.png	20	pending	\N	\N	\N	2026-12-10 13:25:42.779542+07	2026-12-10 13:25:42.779542+07
\.


--
-- Data for Name: personal_access_tokens; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.personal_access_tokens (id, tokenable_type, tokenable_id, name, token, abilities, last_used_at, expires_at, created_at, updated_at) FROM stdin;
1	App\\Models\\User	18	web	baef2a75c5f4dd76d1c11df25dce4b673715ac90bdfd46b454b322c55cff74c9	["*"]	\N	\N	2026-10-19 07:17:21	2026-10-19 07:17:21
2	App\\Models\\User	18	web	7f1bcfa2cf9e611eb7b733b61d905733cd495fe03cadbe729aff323ce2cea635	["*"]	\N	\N	2026-10-19 07:18:02	2026-10-19 07:18:02
\.


--
-- Data for Name: rental_quota; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.rental_quota (quota_date, booked_units, updated_at) FROM stdin;
2026-12-10	0	2026-12-10 06:58:36+07
2026-12-11	3	2026-12-10 13:25:43+07
\.


--
-- Data for Name: rental_returns; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.rental_returns (id, order_rental_id, quantity, condition, notes, returned_by, returned_at) FROM stdin;
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.users (id, name, email, phone, password, role, specialization, is_active, remember_token, created_at, updated_at) FROM stdin;
1	Owner Sanggar	owner@sanggar.test	6281200000001	$2y$12$gqKY85pNdSlexiPmrCUCcOO7g82ueEcJjsmToWdIOTNHwcq2jIsO2	owner	\N	t	\N	2026-10-13 09:26:16.624638+07	2026-10-13 09:26:16.624638+07
17	Pelanggan Contoh	pelanggan@sanggar.test	6281200000099	$2y$12$3p63QMrT2ndpgBZy3uKJ1eN75Um8NXKGFpn/VtqpUkbICTB90tdLe	customer	\N	t	\N	2026-10-13 09:26:22.043751+07	2026-10-13 09:26:22.043751+07
18	farah	farahsroom000@gmail.com	6282213191881	$2y$12$czMzZNQqBm719emT33T7TelBh8Aiz/lvczClZ.ynDbyQ/W1.qf.9K	customer	\N	t	\N	2026-10-19 14:17:21.260531+07	2026-10-19 14:17:21.260531+07
19	Farah Al Faris Pane	farahalfaris09@gmail.com	6285110549754	$2y$12$FcvXmYcJaUFx12ihX.Prf.NE3.Y.1isZ5lVBYt7eT8nyclb7c1djC	customer	\N	t	\N	2026-11-25 10:58:58.60724+07	2026-11-25 10:58:58.60724+07
20	farah	farah123@gmail.com	6281234567890	$2y$12$gcnH/5mYahpmWLrDu92ifudvLp0RnefXHjidw4Rif/oseF0qe.fue	customer	\N	t	\N	2026-12-08 11:07:45.145431+07	2026-12-08 11:07:45.145431+07
4	Korlap Andi	korlap3@sanggar.test	6281200000013	$2y$12$qi40ic55qB/PygsYVGYOZeTsM7j9LLxIK.VNX1RlCNTQ01MhQ4GbW	korlap	\N	t	\N	2026-10-13 09:26:17.699464+07	2026-12-09 23:57:05.682739+07
2	Korlap Budi	korlap1@sanggar.test	6281200000011	$2y$12$qS8ZV.6oGS4lokP9rSuubunNRKqCUW3k/6h5AQDfronPNubKwi7AG	korlap	\N	t	\N	2026-10-13 09:26:16.996119+07	2026-12-09 23:57:05.682739+07
3	Korlap Sari	korlap2@sanggar.test	6281200000012	$2y$12$.Pr7CsB7xpYOPj9bTImJi.j4f1lV6SHUtgp0GZUSFvNtq2oKTMf9y	korlap	\N	t	\N	2026-10-13 09:26:17.37405+07	2026-12-09 23:57:05.682739+07
5	Helper Joko	helper1@sanggar.test	6281200000021	$2y$12$X0Jk0qg6nhAjw.JsIY.LceHQZ7p4EvRoB9XGrVi/8uEugrMb9Wx.W	helper	\N	t	\N	2026-10-13 09:26:18.061085+07	2026-12-09 23:57:05.682739+07
6	Helper Rina	helper2@sanggar.test	6281200000022	$2y$12$HMvgoKjCsANf8jOza7GLGOqhAuyr3NbcRuriiYsscFrk8tn6Z1ZRm	helper	\N	t	\N	2026-10-13 09:26:18.383601+07	2026-12-09 23:57:05.682739+07
7	Penari Ayu	penari1@sanggar.test	6281200000031	$2y$12$c0B6vydaDD1bd38hWXNc.eMZv4ICq7h.5WhAAv5OySEOMON7qcTcq	penari	\N	t	\N	2026-10-13 09:26:18.689703+07	2026-12-09 23:57:05.682739+07
8	Penari Dewi	penari2@sanggar.test	6281200000032	$2y$12$wIdXy0q/JiqpvHxT47FZOeFlaz9pSknzWFDEeRobVXCeyk3PJh9EW	penari	\N	t	\N	2026-10-13 09:26:19.129979+07	2026-12-09 23:57:05.682739+07
9	Penari Intan	penari3@sanggar.test	6281200000033	$2y$12$rwnHyvjF7/aEDGVZ1EPPuea/fH33ji6k08P4UAyP7idMbLiV32FR.	penari	\N	t	\N	2026-10-13 09:26:19.477095+07	2026-12-09 23:57:05.682739+07
10	Penari Maya	penari4@sanggar.test	6281200000034	$2y$12$ciMxxzAfQzYzCpV2QEOIguXjPSiAA6OLjevb7HhJ8oIWcm72gWcP.	penari	\N	t	\N	2026-10-13 09:26:19.806134+07	2026-12-09 23:57:05.682739+07
11	Penari Putri	penari5@sanggar.test	6281200000035	$2y$12$F8IRQ2UntVtp./Mwew.tDuzKAm4aIBeYBHaPLGMvXZS37JMDsR5RC	penari	\N	t	\N	2026-10-13 09:26:20.122285+07	2026-12-09 23:57:05.682739+07
12	Penari Sinta	penari6@sanggar.test	6281200000036	$2y$12$uY/uN5G9mdUeaNMozgMUtuUN1ZVKN3suoyT3QtTpxZePwrA6FXpxC	penari	\N	t	\N	2026-10-13 09:26:20.446883+07	2026-12-09 23:57:05.682739+07
13	Pemusik Bima	pemusik1@sanggar.test	6281200000041	$2y$12$.2G5oLEV2e5ch7HQug6Ph.kRPzcQ0C97NaOoG.yoD9PswbRf7t.qC	pemusik	Kendang	t	\N	2026-10-13 09:26:20.765042+07	2026-12-09 23:57:05.682739+07
14	Pemusik Candra	pemusik2@sanggar.test	6281200000042	$2y$12$Sb3PyQwdJleiaD1SO5CUReu0HMV326aE55yUIc32Vv/vZSE8AEdrC	pemusik	Talempong	t	\N	2026-10-13 09:26:21.0828+07	2026-12-09 23:57:05.682739+07
15	Pemusik Dani	pemusik3@sanggar.test	6281200000043	$2y$12$nk7RiZSvyRzKo04rWmrt..4lkGV0.9apmDrfsCT6ciUbuAzt0rVMm	pemusik	Flute	t	\N	2026-10-13 09:26:21.403961+07	2026-12-09 23:57:05.682739+07
16	Pemusik Eko	pemusik4@sanggar.test	6281200000044	$2y$12$8iKu1jIwog1ukCEWuXJGZ.pTatyTlzpIDlqO6L1IK5nlYlipj9Snq	pemusik	Sarunai	t	\N	2026-10-13 09:26:21.724428+07	2026-12-09 23:57:05.682739+07
\.


--
-- Name: addons_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.addons_id_seq', 3, true);


--
-- Name: app_notifications_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.app_notifications_id_seq', 23, true);


--
-- Name: event_assignments_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.event_assignments_id_seq', 1, false);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: gallery_items_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.gallery_items_id_seq', 1, false);


--
-- Name: honorariums_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.honorariums_id_seq', 1, false);


--
-- Name: inventory_items_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.inventory_items_id_seq', 38, true);


--
-- Name: item_loans_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.item_loans_id_seq', 1, false);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.migrations_id_seq', 24, true);


--
-- Name: order_code_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.order_code_seq', 10, true);


--
-- Name: order_rentals_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.order_rentals_id_seq', 11, true);


--
-- Name: order_status_logs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.order_status_logs_id_seq', 17, true);


--
-- Name: orders_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.orders_id_seq', 10, true);


--
-- Name: packages_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.packages_id_seq', 3, true);


--
-- Name: payments_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.payments_id_seq', 8, true);


--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.personal_access_tokens_id_seq', 2, true);


--
-- Name: rental_returns_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.rental_returns_id_seq', 1, false);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.users_id_seq', 20, true);


--
-- Name: addons addons_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.addons
    ADD CONSTRAINT addons_pkey PRIMARY KEY (id);


--
-- Name: app_notifications app_notifications_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.app_notifications
    ADD CONSTRAINT app_notifications_pkey PRIMARY KEY (id);


--
-- Name: app_settings app_settings_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.app_settings
    ADD CONSTRAINT app_settings_pkey PRIMARY KEY (key);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: daily_quota daily_quota_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.daily_quota
    ADD CONSTRAINT daily_quota_pkey PRIMARY KEY (event_date);


--
-- Name: event_assignments event_assignments_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.event_assignments
    ADD CONSTRAINT event_assignments_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: gallery_items gallery_items_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.gallery_items
    ADD CONSTRAINT gallery_items_pkey PRIMARY KEY (id);


--
-- Name: honor_rates honor_rates_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.honor_rates
    ADD CONSTRAINT honor_rates_pkey PRIMARY KEY (role);


--
-- Name: honorariums honorariums_assignment_id_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.honorariums
    ADD CONSTRAINT honorariums_assignment_id_key UNIQUE (assignment_id);


--
-- Name: honorariums honorariums_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.honorariums
    ADD CONSTRAINT honorariums_pkey PRIMARY KEY (id);


--
-- Name: inventory_items inventory_items_code_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inventory_items
    ADD CONSTRAINT inventory_items_code_key UNIQUE (code);


--
-- Name: inventory_items inventory_items_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inventory_items
    ADD CONSTRAINT inventory_items_pkey PRIMARY KEY (id);


--
-- Name: item_loans item_loans_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item_loans
    ADD CONSTRAINT item_loans_pkey PRIMARY KEY (id);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: order_addons order_addons_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_addons
    ADD CONSTRAINT order_addons_pkey PRIMARY KEY (order_id, addon_id);


--
-- Name: order_rentals order_rentals_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_rentals
    ADD CONSTRAINT order_rentals_pkey PRIMARY KEY (id);


--
-- Name: order_status_logs order_status_logs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_status_logs
    ADD CONSTRAINT order_status_logs_pkey PRIMARY KEY (id);


--
-- Name: orders orders_code_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_code_key UNIQUE (code);


--
-- Name: orders orders_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_pkey PRIMARY KEY (id);


--
-- Name: packages packages_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.packages
    ADD CONSTRAINT packages_pkey PRIMARY KEY (id);


--
-- Name: payments payments_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_pkey PRIMARY KEY (id);


--
-- Name: personal_access_tokens personal_access_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.personal_access_tokens
    ADD CONSTRAINT personal_access_tokens_pkey PRIMARY KEY (id);


--
-- Name: personal_access_tokens personal_access_tokens_token_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.personal_access_tokens
    ADD CONSTRAINT personal_access_tokens_token_unique UNIQUE (token);


--
-- Name: rental_quota rental_quota_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_quota
    ADD CONSTRAINT rental_quota_pkey PRIMARY KEY (quota_date);


--
-- Name: rental_returns rental_returns_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_returns
    ADD CONSTRAINT rental_returns_pkey PRIMARY KEY (id);


--
-- Name: order_rentals uq_order_rental_item; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_rentals
    ADD CONSTRAINT uq_order_rental_item UNIQUE (order_id, item_id);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: app_notifications_user_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX app_notifications_user_idx ON public.app_notifications USING btree (user_id, read_at);


--
-- Name: cache_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_expiration_index ON public.cache USING btree (expiration);


--
-- Name: cache_locks_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_locks_expiration_index ON public.cache_locks USING btree (expiration);


--
-- Name: ea_no_double_booking_uq; Type: INDEX; Schema: public; Owner: -
--

CREATE UNIQUE INDEX ea_no_double_booking_uq ON public.event_assignments USING btree (user_id, event_date) WHERE (status = ANY (ARRAY['ditawarkan'::public.assignment_status, 'diterima'::public.assignment_status]));


--
-- Name: ea_one_korlap_uq; Type: INDEX; Schema: public; Owner: -
--

CREATE UNIQUE INDEX ea_one_korlap_uq ON public.event_assignments USING btree (order_id) WHERE ((role = 'korlap'::public.assignment_role) AND (status = ANY (ARRAY['ditawarkan'::public.assignment_status, 'diterima'::public.assignment_status])));


--
-- Name: ea_order_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX ea_order_idx ON public.event_assignments USING btree (order_id);


--
-- Name: failed_jobs_connection_queue_failed_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX failed_jobs_connection_queue_failed_at_index ON public.failed_jobs USING btree (connection, queue, failed_at);


--
-- Name: inventory_items_category_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX inventory_items_category_idx ON public.inventory_items USING btree (category, status);


--
-- Name: item_loans_open_uq; Type: INDEX; Schema: public; Owner: -
--

CREATE UNIQUE INDEX item_loans_open_uq ON public.item_loans USING btree (item_id) WHERE (returned_at IS NULL);


--
-- Name: item_loans_order_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX item_loans_order_idx ON public.item_loans USING btree (order_id);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: order_rentals_dates_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX order_rentals_dates_idx ON public.order_rentals USING btree (item_id, start_date, end_date);


--
-- Name: order_rentals_order_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX order_rentals_order_idx ON public.order_rentals USING btree (order_id);


--
-- Name: order_status_logs_order_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX order_status_logs_order_idx ON public.order_status_logs USING btree (order_id);


--
-- Name: orders_customer_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX orders_customer_idx ON public.orders USING btree (customer_id);


--
-- Name: orders_event_date_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX orders_event_date_idx ON public.orders USING btree (event_date);


--
-- Name: orders_status_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX orders_status_idx ON public.orders USING btree (status);


--
-- Name: payments_one_pending_uq; Type: INDEX; Schema: public; Owner: -
--

CREATE UNIQUE INDEX payments_one_pending_uq ON public.payments USING btree (order_id, type) WHERE (status = 'pending'::public.payment_status);


--
-- Name: payments_one_verified_uq; Type: INDEX; Schema: public; Owner: -
--

CREATE UNIQUE INDEX payments_one_verified_uq ON public.payments USING btree (order_id, type) WHERE (status = 'verified'::public.payment_status);


--
-- Name: payments_status_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX payments_status_idx ON public.payments USING btree (status);


--
-- Name: personal_access_tokens_expires_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX personal_access_tokens_expires_at_index ON public.personal_access_tokens USING btree (expires_at);


--
-- Name: personal_access_tokens_tokenable_type_tokenable_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX personal_access_tokens_tokenable_type_tokenable_id_index ON public.personal_access_tokens USING btree (tokenable_type, tokenable_id);


--
-- Name: rental_returns_order_rental_id_condition_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX rental_returns_order_rental_id_condition_index ON public.rental_returns USING btree (order_rental_id, condition);


--
-- Name: users_email_uq; Type: INDEX; Schema: public; Owner: -
--

CREATE UNIQUE INDEX users_email_uq ON public.users USING btree (lower((email)::text));


--
-- Name: users_phone_uq; Type: INDEX; Schema: public; Owner: -
--

CREATE UNIQUE INDEX users_phone_uq ON public.users USING btree (phone);


--
-- Name: users_role_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX users_role_idx ON public.users USING btree (role) WHERE is_active;


--
-- Name: addons trg_addons_updated_at; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_addons_updated_at BEFORE UPDATE ON public.addons FOR EACH ROW EXECUTE FUNCTION public.trg_set_updated_at();


--
-- Name: app_settings trg_app_settings_updated_at; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_app_settings_updated_at BEFORE UPDATE ON public.app_settings FOR EACH ROW EXECUTE FUNCTION public.trg_set_updated_at();


--
-- Name: event_assignments trg_assign_before_insert; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_assign_before_insert BEFORE INSERT ON public.event_assignments FOR EACH ROW EXECUTE FUNCTION public.trg_assign_before_insert();


--
-- Name: event_assignments trg_assign_before_update; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_assign_before_update BEFORE UPDATE ON public.event_assignments FOR EACH ROW EXECUTE FUNCTION public.trg_assign_before_update();


--
-- Name: daily_quota trg_daily_quota_updated_at; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_daily_quota_updated_at BEFORE UPDATE ON public.daily_quota FOR EACH ROW EXECUTE FUNCTION public.trg_set_updated_at();


--
-- Name: event_assignments trg_event_assignments_updated_at; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_event_assignments_updated_at BEFORE UPDATE ON public.event_assignments FOR EACH ROW EXECUTE FUNCTION public.trg_set_updated_at();


--
-- Name: gallery_items trg_gallery_items_updated_at; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_gallery_items_updated_at BEFORE UPDATE ON public.gallery_items FOR EACH ROW EXECUTE FUNCTION public.trg_set_updated_at();


--
-- Name: honor_rates trg_honor_rates_updated_at; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_honor_rates_updated_at BEFORE UPDATE ON public.honor_rates FOR EACH ROW EXECUTE FUNCTION public.trg_set_updated_at();


--
-- Name: inventory_items trg_inventory_items_updated_at; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_inventory_items_updated_at BEFORE UPDATE ON public.inventory_items FOR EACH ROW EXECUTE FUNCTION public.trg_set_updated_at();


--
-- Name: item_loans trg_loans_before_insert; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_loans_before_insert BEFORE INSERT ON public.item_loans FOR EACH ROW EXECUTE FUNCTION public.trg_loans_before_insert();


--
-- Name: item_loans trg_loans_sync; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_loans_sync AFTER INSERT OR UPDATE ON public.item_loans FOR EACH ROW EXECUTE FUNCTION public.trg_loans_sync();


--
-- Name: order_rentals trg_order_rentals_after; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_order_rentals_after AFTER INSERT OR DELETE OR UPDATE ON public.order_rentals FOR EACH ROW EXECUTE FUNCTION public.trg_rentals_after();


--
-- Name: order_rentals trg_order_rentals_before_delete; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_order_rentals_before_delete BEFORE DELETE ON public.order_rentals FOR EACH ROW EXECUTE FUNCTION public.trg_rentals_before_delete();


--
-- Name: order_rentals trg_order_rentals_guard; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_order_rentals_guard BEFORE INSERT OR UPDATE ON public.order_rentals FOR EACH ROW EXECUTE FUNCTION public.trg_rentals_guard();


--
-- Name: orders trg_orders_after_insert; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_orders_after_insert AFTER INSERT ON public.orders FOR EACH ROW EXECUTE FUNCTION public.trg_orders_after_insert();


--
-- Name: orders trg_orders_after_status; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_orders_after_status AFTER UPDATE OF status ON public.orders FOR EACH ROW WHEN ((old.status IS DISTINCT FROM new.status)) EXECUTE FUNCTION public.trg_orders_after_status();


--
-- Name: orders trg_orders_guard; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_orders_guard BEFORE UPDATE ON public.orders FOR EACH ROW EXECUTE FUNCTION public.trg_orders_guard();


--
-- Name: orders trg_orders_updated_at; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_orders_updated_at BEFORE UPDATE ON public.orders FOR EACH ROW EXECUTE FUNCTION public.trg_set_updated_at();


--
-- Name: packages trg_packages_updated_at; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_packages_updated_at BEFORE UPDATE ON public.packages FOR EACH ROW EXECUTE FUNCTION public.trg_set_updated_at();


--
-- Name: payments trg_payments_after; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_payments_after AFTER INSERT OR UPDATE ON public.payments FOR EACH ROW EXECUTE FUNCTION public.trg_payments_after();


--
-- Name: payments trg_payments_guard; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_payments_guard BEFORE INSERT OR UPDATE ON public.payments FOR EACH ROW EXECUTE FUNCTION public.trg_payments_guard();


--
-- Name: payments trg_payments_updated_at; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_payments_updated_at BEFORE UPDATE ON public.payments FOR EACH ROW EXECUTE FUNCTION public.trg_set_updated_at();


--
-- Name: rental_quota trg_rental_quota_updated_at; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_rental_quota_updated_at BEFORE UPDATE ON public.rental_quota FOR EACH ROW EXECUTE FUNCTION public.trg_set_updated_at();


--
-- Name: rental_returns trg_rental_returns_after; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_rental_returns_after AFTER INSERT ON public.rental_returns FOR EACH ROW EXECUTE FUNCTION public.trg_rental_returns_after();


--
-- Name: rental_returns trg_rental_returns_guard; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_rental_returns_guard BEFORE INSERT ON public.rental_returns FOR EACH ROW EXECUTE FUNCTION public.trg_rental_returns_guard();


--
-- Name: users trg_users_updated_at; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_users_updated_at BEFORE UPDATE ON public.users FOR EACH ROW EXECUTE FUNCTION public.trg_set_updated_at();


--
-- Name: app_notifications app_notifications_order_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.app_notifications
    ADD CONSTRAINT app_notifications_order_id_fkey FOREIGN KEY (order_id) REFERENCES public.orders(id) ON DELETE CASCADE;


--
-- Name: app_notifications app_notifications_user_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.app_notifications
    ADD CONSTRAINT app_notifications_user_id_fkey FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: event_assignments event_assignments_assigned_by_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.event_assignments
    ADD CONSTRAINT event_assignments_assigned_by_fkey FOREIGN KEY (assigned_by) REFERENCES public.users(id);


--
-- Name: event_assignments event_assignments_attendance_by_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.event_assignments
    ADD CONSTRAINT event_assignments_attendance_by_fkey FOREIGN KEY (attendance_by) REFERENCES public.users(id);


--
-- Name: event_assignments event_assignments_order_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.event_assignments
    ADD CONSTRAINT event_assignments_order_id_fkey FOREIGN KEY (order_id) REFERENCES public.orders(id) ON DELETE CASCADE;


--
-- Name: event_assignments event_assignments_user_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.event_assignments
    ADD CONSTRAINT event_assignments_user_id_fkey FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: honorariums honorariums_assignment_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.honorariums
    ADD CONSTRAINT honorariums_assignment_id_fkey FOREIGN KEY (assignment_id) REFERENCES public.event_assignments(id);


--
-- Name: honorariums honorariums_paid_by_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.honorariums
    ADD CONSTRAINT honorariums_paid_by_fkey FOREIGN KEY (paid_by) REFERENCES public.users(id);


--
-- Name: item_loans item_loans_borrowed_by_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item_loans
    ADD CONSTRAINT item_loans_borrowed_by_fkey FOREIGN KEY (borrowed_by) REFERENCES public.users(id);


--
-- Name: item_loans item_loans_item_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item_loans
    ADD CONSTRAINT item_loans_item_id_fkey FOREIGN KEY (item_id) REFERENCES public.inventory_items(id);


--
-- Name: item_loans item_loans_order_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item_loans
    ADD CONSTRAINT item_loans_order_id_fkey FOREIGN KEY (order_id) REFERENCES public.orders(id);


--
-- Name: item_loans item_loans_returned_by_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item_loans
    ADD CONSTRAINT item_loans_returned_by_fkey FOREIGN KEY (returned_by) REFERENCES public.users(id);


--
-- Name: order_addons order_addons_addon_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_addons
    ADD CONSTRAINT order_addons_addon_id_fkey FOREIGN KEY (addon_id) REFERENCES public.addons(id);


--
-- Name: order_addons order_addons_order_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_addons
    ADD CONSTRAINT order_addons_order_id_fkey FOREIGN KEY (order_id) REFERENCES public.orders(id) ON DELETE CASCADE;


--
-- Name: order_rentals order_rentals_item_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_rentals
    ADD CONSTRAINT order_rentals_item_id_fkey FOREIGN KEY (item_id) REFERENCES public.inventory_items(id);


--
-- Name: order_rentals order_rentals_order_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_rentals
    ADD CONSTRAINT order_rentals_order_id_fkey FOREIGN KEY (order_id) REFERENCES public.orders(id) ON DELETE CASCADE;


--
-- Name: order_status_logs order_status_logs_changed_by_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_status_logs
    ADD CONSTRAINT order_status_logs_changed_by_fkey FOREIGN KEY (changed_by) REFERENCES public.users(id);


--
-- Name: order_status_logs order_status_logs_order_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_status_logs
    ADD CONSTRAINT order_status_logs_order_id_fkey FOREIGN KEY (order_id) REFERENCES public.orders(id) ON DELETE CASCADE;


--
-- Name: orders orders_customer_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_customer_id_fkey FOREIGN KEY (customer_id) REFERENCES public.users(id);


--
-- Name: orders orders_package_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_package_id_fkey FOREIGN KEY (package_id) REFERENCES public.packages(id);


--
-- Name: payments payments_order_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_order_id_fkey FOREIGN KEY (order_id) REFERENCES public.orders(id) ON DELETE CASCADE;


--
-- Name: payments payments_received_by_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_received_by_fkey FOREIGN KEY (received_by) REFERENCES public.users(id);


--
-- Name: payments payments_verified_by_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_verified_by_fkey FOREIGN KEY (verified_by) REFERENCES public.users(id);


--
-- Name: rental_returns rental_returns_order_rental_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_returns
    ADD CONSTRAINT rental_returns_order_rental_id_foreign FOREIGN KEY (order_rental_id) REFERENCES public.order_rentals(id) ON DELETE CASCADE;


--
-- Name: rental_returns rental_returns_returned_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rental_returns
    ADD CONSTRAINT rental_returns_returned_by_foreign FOREIGN KEY (returned_by) REFERENCES public.users(id);


--
-- PostgreSQL database dump complete
--

\unrestrict scY3pOwCiZdFUSYS2YdwN3y3rRtlUodjXNdZivXmVBBajVfoxiDfuwYKgEFE8Pl


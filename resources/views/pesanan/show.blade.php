
@extends('layouts.app')

@section('title', 'Pesanan ' . $order->code . ' - Sanggar Tri Arga')

@push('styles')
<style>
.form-section { padding: 48px 16px; background: #F5EBD2; }
.form-section .form-container { width: 100%; max-width: 760px; margin: 0 auto; padding: 40px; box-sizing: border-box; background: #fffdf8; border: 1px solid #D4AF37; border-top: 8px solid #4A1216; border-radius: 18px; }
.form-container h2 { font-size: 32px; color: #4A1216; margin: 0 0 8px; }
.form-container p { font-size: 16px; line-height: 1.6; }
.form-container .input-group { margin: 28px 0; }
.form-container .input-group > label { display: block; font-size: 17px; font-weight: 700; color: #4A1216; margin-bottom: 10px; }
.form-container .input-group > input, .form-container textarea, .form-container select {
  width: 100%; box-sizing: border-box; padding: 13px 14px; font: inherit; font-size: 16px; background: #fff; border: 1px solid #d8c29a; border-radius: 10px;
}
.form-container .input-group > input[readonly] { background: #F5EBD2; }
.form-container textarea { resize: vertical; }
.form-container .input-group > input:focus, .form-container textarea:focus, .form-container select:focus { outline: 3px solid #D4AF37; outline-offset: 1px; }
.form-container .input-group > small { display: block; margin-top: 8px; font-size: 14px; }

/* Pilihan: nama di kiri, harga di kanan */
.form-container .radio-box { padding: 0; background: none; border: 0; }
.form-container .radio-box label.option-item { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin: 0 0 10px; padding: 16px; background: #fff; border: 2px solid #e6d5ae; border-radius: 12px; cursor: pointer; }
.form-container label.option-item:has(input:checked) { border-color: #4A1216; background: #F5EBD2; }
.form-container .option-left { display: flex; align-items: center; gap: 14px; text-align: left; }
.form-container .option-left input { width: 20px; height: 20px; flex: none; margin: 0; accent-color: #4A1216; }
.form-container .option-left span { font-size: 17px; font-weight: 700; }
.form-container .option-left small { display: block; margin-top: 4px; font-size: 14px; font-weight: 400; color: #6b5a55; }
.form-container .option-item > strong { font-size: 17px; color: #4A1216; white-space: nowrap; }
.form-container .sub-conditional-box { margin-top: 12px; padding: 16px 0 0 24px; border: 0; border-left: 3px solid #D4AF37; background: none; }

.form-container .date-picker-grid { display: grid; grid-template-columns: 1fr 1.4fr 1fr; gap: 12px; }
.form-container .btn-submit { width: 100%; padding: 17px; font: inherit; font-size: 18px; font-weight: 700; color: #F5EBD2; background: #4A1216; border: 2px solid #D4AF37; border-radius: 99px; cursor: pointer; }
.form-container .back-link { display: inline-block; margin-top: 20px; font-size: 15px; }

@media (max-width: 560px) {
  .form-section .form-container { padding: 24px 18px; }
  .form-container .option-item > strong { font-size: 15px; }
}

/* Halaman detail pesanan */
.form-section .form-container { max-width: 980px; display: grid; grid-template-columns: 1fr 1fr; column-gap: 20px; align-content: start; }
.form-container > * { grid-column: 1 / -1; min-width: 0; }
/* Kepala marun */
.form-container > .judul-kecil, .form-container > h2, .form-container > h2 + p { background: #4A1216; margin: 0 !important; padding: 0 28px; text-align: center; }
.form-container > .judul-kecil { padding-top: 26px; border-radius: 16px 16px 0 0; color: #F5EBD2; letter-spacing: 2px; font-size: 13px; }
.form-container > h2 { color: #FFD966; font-size: 34px; padding-block: 4px 12px; }
.form-container > h2 + p { padding-bottom: 24px; border-radius: 0 0 16px 16px; border-bottom: 4px solid #D4AF37; margin-bottom: 20px !important; }
.form-container .badge-status { display: inline-block; padding: 6px 14px; border-radius: 99px; font-size: 14px; font-weight: 700; }
.form-container .pesan-alert { margin-bottom: 16px; padding: 14px 18px; border-radius: 12px; }
.form-container .btn-wa { display: block; padding: 16px; margin-bottom: 20px; text-align: center; font-size: 18px; font-weight: 700; color: #fff; background: #1f8f4e; border-radius: 99px; text-decoration: none; }
/* Kotak bersebelahan */
.form-container > .ringkasan-box { grid-column: span 1; margin: 0 0 20px !important; padding: 22px; background: #fff; border: 1px solid #e6d5ae; border-top: 4px solid #D4AF37; border-radius: 14px; }
.form-container > .ringkasan-box.scroll-x, .form-container > .ringkasan-box:has(form) { grid-column: 1 / -1; }
.form-container .ringkasan-box h4 { margin: 0 0 10px; font-size: 19px; color: #4A1216; }
.form-container .biaya-row { display: flex; justify-content: space-between; gap: 16px; padding: 10px 0; border-bottom: 1px dashed #e6d5ae; }
.form-container .biaya-row > :last-child { text-align: right; }
.form-container .biaya-row.total { margin-top: 10px; padding: 14px; background: #F5EBD2; border: 0; border-radius: 10px; font-size: 20px; font-weight: 700; color: #4A1216; }
.form-container .scroll-x { overflow-x: auto; }
.form-container .tabel-pesanan { width: 100%; border-collapse: collapse; }
.form-container .tabel-pesanan th { background: #4A1216; color: #F5EBD2; }
.form-container .tabel-pesanan th, .form-container .tabel-pesanan td { padding: 12px; text-align: left; border-bottom: 1px solid #e6d5ae; vertical-align: middle; }
.form-container .pay-info { margin-bottom: 14px; padding: 16px; background: #F5EBD2; border-radius: 10px; }
.form-container .radio-box > label { display: block; margin-bottom: 6px; font-weight: 700; }
.form-container .radio-box > input { width: 100%; box-sizing: border-box; padding: 12px; border: 1px solid #d8c29a; border-radius: 10px; }
.form-container > .back-link { grid-column: span 1; }

/* Tampilan bukti pembayaran */
.form-container .bukti-transfer {
    display: inline-block;
    text-align: center;
    text-decoration: none;
    color: #4A1216;
    font-size: 13px;
    font-weight: 700;
}
.form-container .bukti-transfer img {
    display: block;
    width: 100px;
    height: 100px;
    object-fit: cover;
    border: 2px solid #D4AF37;
    border-radius: 9px;
    margin-bottom: 6px;
}
.form-container .bukti-pdf {
    display: inline-block;
    padding: 10px 14px;
    color: #4A1216;
    background: #F5EBD2;
    border: 1px solid #D4AF37;
    border-radius: 8px;
    font-weight: 700;
    text-decoration: none;
}
.form-container .bukti-kosong {
    color: #888;
    font-size: 13px;
}

@media (max-width: 700px) {
  .form-container > .ringkasan-box, .form-container > .back-link { grid-column: 1 / -1; }
  .form-container .tabel-pesanan { min-width: 650px; }
}
</style>
@endpush

@section('content')
    @php
        $metodeList = ['transfer' => 'Transfer Bank', 'ewallet' => 'E-Wallet'];
        // GANTI dengan nomor dan nama e-wallet asli
        $ewallet = 'DANA ISI_NOMOR_DI_SINI a.n. ISI_NAMA';
    @endphp

    <section class="form-section">
        <div class="form-container">
            <p class="judul-kecil">ID TRANSAKSI</p>
            <h2>{{ $order->code }}</h2>
            <p>
                <span class="badge-status status-{{ $order->status }}">{{ \App\Support\Label::statusPesanan($order->status) }}</span>
                @if ($order->lunas_at)
                    <span class="badge-status status-approved">Lunas</span>
                @endif
            </p>

            @if (session('baru'))
                <div class="pesan-alert sukses" id="bannerBaru">
                    <strong>Pesanan berhasil dikirim!</strong> Status: Menunggu Verifikasi DP. Simpan ID Transaksi di atas.
                    Anda akan diarahkan ke WhatsApp untuk konfirmasi dalam <span id="hitungMundur">5</span> detik.
                    <a href="#" id="batalAlihkan" style="color: inherit; text-decoration: underline;">Tetap di halaman ini</a>
                </div>
            @endif

            @if (session('status'))
                <div class="pesan-alert sukses">{{ session('status') }}</div>
            @endif

            @include('pesan._galat')

            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn-wa" id="btnWA">Konfirmasi via WhatsApp</a>

            @if ($order->package_id)
                <div class="ringkasan-box">
                    <h4>Detail Acara</h4>
                    <div class="biaya-row"><span>Paket</span><span>{{ $order->package?->name ?? '-' }}</span></div>
                    <div class="biaya-row"><span>Add-on</span><span>{{ $order->addons->isEmpty() ? '-' : $order->addons->pluck('name')->implode(', ') }}</span></div>
                    <div class="biaya-row"><span>Tanggal acara</span><span>{{ \App\Support\Label::tanggal($order->event_date) }}</span></div>
                    @if ($order->event_time)
                        <div class="biaya-row"><span>Jam acara</span><span>{{ substr($order->event_time, 0, 5) }}</span></div>
                    @endif
                    <div class="biaya-row"><span>Lokasi</span><span>{{ $order->event_location }}</span></div>
                    @if ($order->notes)
                        <div class="biaya-row"><span>Catatan</span><span>{{ $order->notes }}</span></div>
                    @endif
                </div>
            @endif

            @if ($order->rentals->isNotEmpty())
                <div class="ringkasan-box">
                    <h4>Detail Rental</h4>
                    @foreach ($order->rentals as $rental)
                        <div class="biaya-row"><span>Nama barang</span><span>{{ $rental->item_name_snapshot ?? $rental->inventoryItem?->name ?? '-' }}</span></div>
                        <div class="biaya-row"><span>Kategori</span><span>{{ $rental->inventoryItem?->category ?? '-' }}</span></div>
                        <div class="biaya-row"><span>Tanggal mulai</span><span>{{ $rental->start_date?->format('d-m-Y') }}</span></div>
                        <div class="biaya-row"><span>Tanggal selesai</span><span>{{ $rental->end_date?->format('d-m-Y') }}</span></div>
                        <div class="biaya-row"><span>Jumlah</span><span>{{ $rental->quantity }}</span></div>
                        <div class="biaya-row"><span>Harga per hari</span><span>{{ \App\Support\Label::rupiah($rental->price_at_order) }}</span></div>
                        <div class="biaya-row total"><span>Subtotal rental</span><span>{{ \App\Support\Label::rupiah($rental->subtotal) }}</span></div>
                        @if (!$loop->last)
                            <hr>
                        @endif
                    @endforeach
                    @if ($order->notes)
                        <div class="biaya-row"><span>Catatan</span><span>{{ $order->notes }}</span></div>
                    @endif
                </div>
            @endif

            <div class="ringkasan-box">
                <h4>Rincian Biaya</h4>
                <div class="biaya-row"><span>Total biaya</span><span>{{ \App\Support\Label::rupiah($order->total_amount) }}</span></div>
                <div class="biaya-row"><span>DP minimal</span><span>{{ \App\Support\Label::rupiah($order->min_dp_amount) }}</span></div>
                <div class="biaya-row"><span>Sudah dibayar (terverifikasi)</span><span>{{ \App\Support\Label::rupiah($dibayar) }}</span></div>
                <div class="biaya-row total"><span>Sisa tagihan</span><span>{{ \App\Support\Label::rupiah($sisa) }}</span></div>
                @if ($order->status === 'cancelled' && $order->compensation_amount > 0)
                    <p style="margin: 10px 0 0; font-size: 12px;">DP sebesar {{ \App\Support\Label::rupiah($order->compensation_amount) }} tidak dapat dikembalikan (non-refundable).</p>
                @endif
            </div>

            {{-- Riwayat pembayaran dan bukti transfer --}}
            <div class="ringkasan-box scroll-x">
                <h4>Riwayat Pembayaran</h4>
                <table class="tabel-pesanan">
                    <thead>
                        <tr>
                            <th>Jenis</th>
                            <th>Metode</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Bukti Transfer</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($order->payments as $p)
                            <tr>
                                <td>{{ \App\Support\Label::jenisBayar($p->type) }}</td>
                                <td>{{ \App\Support\Label::metode($p->method) }}</td>
                                <td>{{ \App\Support\Label::rupiah($p->amount) }}</td>
                                <td>
                                    <span class="badge-status pay-{{ $p->status }}">
                                        {{ \App\Support\Label::statusBayar($p->status) }}
                                    </span>

                                    @if ($p->status === 'rejected' && $p->reject_reason)
                                        <br>
                                        <small>Alasan: {{ $p->reject_reason }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if ($p->proof_path && $p->proof_url)
                                        @php
                                            $ekstensi = strtolower(pathinfo($p->proof_path, PATHINFO_EXTENSION));
                                        @endphp

                                        @if ($ekstensi === 'pdf')
                                            <a
                                                href="{{ $p->proof_url }}"
                                                target="_blank"
                                                rel="noopener"
                                                class="bukti-pdf"
                                            >
                                                Lihat Bukti PDF
                                            </a>
                                        @else
                                            <a
                                                href="{{ $p->proof_url }}"
                                                target="_blank"
                                                rel="noopener"
                                                class="bukti-transfer"
                                            >
                                                <img
                                                    src="{{ $p->proof_url }}"
                                                    alt="Bukti Transfer {{ $p->type }}"
                                                    loading="lazy"
                                                >
                                                Lihat Bukti
                                            </a>
                                        @endif
                                    @else
                                        <span class="bukti-kosong">Belum ada bukti</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">Belum ada pembayaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Unggah ulang DP (jika ditolak Owner) --}}
            @if ($bisaDp)
                <form method="POST" action="{{ route('pesanan.dp', ['order' => $order->code]) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="input-group">
                        <label>Unggah Ulang Bukti DP</label>
                        <div class="radio-box">
                            <div class="pay-info">
                                <div data-info="transfer">Transfer ke <strong>{{ $info['bank_name'] }} {{ $info['bank_account_number'] }}</strong> a.n. {{ $info['bank_account_name'] }}</div>
                                <div data-info="ewallet" hidden>Kirim ke <strong>{{ $ewallet }}</strong></div>
                            </div>
                            <label for="metodeDp">Metode Pembayaran</label>
                            <select id="metodeDp" name="payment_method" class="pilih-metode" style="margin-bottom: 14px;">
                                @foreach ($metodeList as $nilai => $teks)
                                    <option value="{{ $nilai }}">{{ $teks }}</option>
                                @endforeach
                            </select>
                            <label for="nominalDp">Nominal (Rp)</label>
                            <input type="number" id="nominalDp" name="amount" min="{{ $order->min_dp_amount }}" step="1000" value="{{ (int) $order->min_dp_amount }}" style="margin-bottom: 14px;">
                            <label for="buktiDp">Bukti Pembayaran</label>
                            <input type="file" id="buktiDp" name="proof" accept="image/jpeg,image/png,image/webp,application/pdf" required>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit">Kirim Bukti DP</button>
                </form>
            @endif

            {{-- Pelunasan sisa tagihan --}}
            @if ($bisaLunas)
                <form method="POST" action="{{ route('pesanan.pelunasan', ['order' => $order->code]) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="input-group">
                        <label>Pelunasan Sisa Tagihan</label>
                        <div class="radio-box">
                            <div class="pay-info">
                                Sisa tagihan <strong>{{ \App\Support\Label::rupiah($sisa) }}</strong>
                                <div data-info="transfer">Transfer ke <strong>{{ $info['bank_name'] }} {{ $info['bank_account_number'] }}</strong> a.n. {{ $info['bank_account_name'] }}</div>
                                <div data-info="ewallet" hidden>Kirim ke <strong>{{ $ewallet }}</strong></div>
                                Bisa juga bayar tunai kepada Koordinator Lapangan di hari acara.
                            </div>
                            <label for="metodeLunas">Metode Pembayaran</label>
                            <select id="metodeLunas" name="payment_method" class="pilih-metode" style="margin-bottom: 14px;">
                                @foreach ($metodeList as $nilai => $teks)
                                    <option value="{{ $nilai }}">{{ $teks }}</option>
                                @endforeach
                            </select>
                            <label for="nominalLunas">Nominal (Rp)</label>
                            <input type="number" id="nominalLunas" name="amount" min="1" step="1000" value="{{ (int) $sisa }}" style="margin-bottom: 14px;">
                            <label for="buktiLunas">Bukti Pembayaran</label>
                            <input type="file" id="buktiLunas" name="proof" accept="image/jpeg,image/png,image/webp,application/pdf" required>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit">Kirim Bukti Pelunasan</button>
                </form>
            @endif

            @if ($order->status === 'pending_verification')
                <div class="ringkasan-box" style="margin-top:20px">
                    <h4>Batalkan Pesanan</h4>
                    <p>Pesanan yang masih menunggu verifikasi DP dapat dibatalkan. Jelaskan alasan pembatalan.</p>
                    <form method="POST" action="{{ route('pesanan.batalkan', $order->code) }}" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                        @csrf
                        <label for="alasanBatal">Alasan pembatalan</label>
                        <textarea id="alasanBatal" name="reason" rows="3" maxlength="500" minlength="5" required style="width:100%;padding:10px;margin:8px 0;border:1px solid #d8c5ce;border-radius:8px">{{ old('reason') }}</textarea>
                        <button type="submit" class="btn-submit" style="background:#a33">Batalkan Pesanan</button>
                    </form>
                </div>
            @endif

            <a href="{{ route('pesanan.index') }}" class="back-link">← Semua Pesanan Saya</a>
            <a href="{{ route('beranda') }}" class="back-link">Beranda</a>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Nomor tujuan mengikuti metode pembayaran
    document.querySelectorAll('.pilih-metode').forEach(pilih => {
        pilih.addEventListener('change', () => {
            pilih.closest('.radio-box').querySelectorAll('[data-info]')
                .forEach(el => el.hidden = el.dataset.info !== pilih.value);
        });
        pilih.dispatchEvent(new Event('change'));
    });
</script>
@endpush

@if (session('baru'))
    @push('scripts')
        <script>
            // Setelah pesanan tersimpan, arahkan pelanggan ke WhatsApp sanggar
            const tujuanWA = @json($waUrl);
            let sisaDetik = 5;
            const label = document.getElementById('hitungMundur');
            const timer = setInterval(() => {
                sisaDetik--;
                label.textContent = sisaDetik;
                if (sisaDetik <= 0) {
                    clearInterval(timer);
                    window.location.href = tujuanWA;
                }
            }, 1000);

            document.getElementById('batalAlihkan').addEventListener('click', e => {
                e.preventDefault();
                clearInterval(timer);
                document.getElementById('bannerBaru').innerHTML = '<strong>Pesanan berhasil dikirim!</strong> Status: Menunggu Verifikasi DP. Tekan tombol hijau di bawah untuk konfirmasi lewat WhatsApp.';
            });
        </script>
    @endpush
@endif

@extends('layouts.app')

@section('title', 'Pembayaran DP - Sanggar Tri Arga')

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
.form-container .ringkasan-box, .form-container .pay-box { margin-top: 22px; padding: 22px; background: #fff; border: 1px solid #e6d5ae; border-radius: 14px; }
.form-container .ringkasan-box h4 { margin: 0 0 8px; font-size: 20px; color: #4A1216; }
.form-container .biaya-row { display: flex; justify-content: space-between; gap: 20px; padding: 10px 0; border-bottom: 1px dashed #e6d5ae; font-size: 16px; }
.form-container .biaya-row > :last-child { text-align: right; }
.form-container .biaya-row:last-child { border-bottom: 0; }
.form-container .biaya-row.total { font-size: 20px; font-weight: 700; color: #4A1216; }
.form-container .pay-box { margin-top: 0; }
.form-container .pay-info { padding: 18px; margin-bottom: 20px; background: #4A1216; color: #F5EBD2; border-radius: 12px; font-size: 17px; line-height: 1.7; }
.form-container .pay-info strong { color: #FFD966; font-size: 20px; }
.form-container .pay-box label { display: block; margin-bottom: 8px; font-weight: 700; color: #4A1216; }
.form-container .pay-box input { width: 100%; box-sizing: border-box; padding: 13px 14px; margin-bottom: 18px; font: inherit; background: #fff; border: 1px solid #d8c29a; border-radius: 10px; }
.form-container .pay-box select { margin-bottom: 18px; }
</style>
@endpush

@section('content')
    @php $info = $quote['payment_info']; @endphp

    <section class="form-section">
        <div class="form-container">
            <h2>Rincian Biaya & Pembayaran DP</h2>
            <p>Langkah 2 dari 2: periksa pesanan Anda, transfer DP, lalu unggah bukti pembayaran.</p>

            @include('pesan._galat')

            <div class="ringkasan-box">
                <h4>Ringkasan Acara</h4>
                <div class="biaya-row"><span>Pemesan</span><span>{{ auth()->user()->name }}</span></div>
                <div class="biaya-row"><span>Paket</span><span>{{ $paket->name }}</span></div>
                <div class="biaya-row"><span>Add-on</span><span>{{ $addons->isEmpty() ? '-' : $addons->pluck('name')->implode(', ') }}</span></div>
                <div class="biaya-row"><span>Tanggal acara</span><span>{{ \App\Support\Label::tanggal($draft['event_date']) }}</span></div>
                @if ($draft['event_time'])
                    <div class="biaya-row"><span>Jam acara</span><span>{{ $draft['event_time'] }}</span></div>
                @endif
                <div class="biaya-row"><span>Lokasi</span><span>{{ $draft['event_location'] }}</span></div>
                @if ($draft['notes'])
                    <div class="biaya-row"><span>Catatan</span><span>{{ $draft['notes'] }}</span></div>
                @endif
            </div>

            <div class="ringkasan-box">
                <h4>Rincian Biaya</h4>
                <div class="biaya-row"><span>{{ $paket->name }}</span><span>{{ \App\Support\Label::rupiah($quote['package_price']) }}</span></div>
                @foreach ($addons as $a)
                    <div class="biaya-row"><span>{{ $a->name }}</span><span>+{{ \App\Support\Label::rupiah($a->price) }}</span></div>
                @endforeach
                <div class="biaya-row total"><span>Total Biaya</span><span>{{ \App\Support\Label::rupiah($quote['total_amount']) }}</span></div>
                <div class="biaya-row"><span>DP minimal ({{ rtrim(rtrim(number_format($info['dp_percent'], 2, '.', ''), '0'), '.') }}%)</span><strong>{{ \App\Support\Label::rupiah($quote['min_dp_amount']) }}</strong></div>
                <div class="biaya-row"><span>Sisa pelunasan setelah DP</span><span>{{ \App\Support\Label::rupiah($quote['remaining_after_min_dp']) }}</span></div>
            </div>

            <form method="POST" action="{{ route('pesan.kirim') }}" enctype="multipart/form-data">
                @csrf

                <div class="input-group">
                    <label>Tujuan Pembayaran DP</label>
                    <div class="pay-box">
                        <div class="pay-info">
                            <div id="infoBank">
                                Transfer ke <strong>{{ $info['bank_name'] }} {{ $info['bank_account_number'] }}</strong><br>
                                a.n. {{ $info['bank_account_name'] }}
                            </div>
                            {{-- GANTI nomor dan nama e-wallet --}}
                            <div id="infoWallet" hidden>
                                Kirim ke DANA <strong>081269209838</strong><br>
                                a.n. sanggar
                            </div>
                        </div>

                        <label for="metodeBayar">Metode Pembayaran</label>
                        <select id="metodeBayar" name="payment_method">
                            @foreach (['transfer' => 'Transfer Bank', 'ewallet' => 'E-Wallet'] as $nilai => $teks)
                                <option value="{{ $nilai }}" @selected(old('payment_method', 'transfer') === $nilai)>{{ $teks }}</option>
                            @endforeach
                        </select>

                        <label for="nominalDp">Nominal DP yang dibayarkan (Rp)</label>
                        <input type="number" id="nominalDp" name="dp_amount" min="{{ $quote['min_dp_amount'] }}" step="1000"
                               value="{{ old('dp_amount', (int) $quote['min_dp_amount']) }}" required>

                        <label for="buktiBayar">Unggah Bukti Pembayaran (JPG, PNG, WEBP, atau PDF, maks. 5 MB)</label>
                        <input type="file" id="buktiBayar" name="proof" accept="image/jpeg,image/png,image/webp,application/pdf" required>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Konfirmasi & Kirim Pesanan</button>
            </form>

            <a href="{{ route('pesan') }}" class="back-link">← Ubah Data Acara</a>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    const metode = document.getElementById('metodeBayar');
    function aturTujuan() {
        const wallet = metode.value === 'ewallet';
        document.getElementById('infoBank').hidden = wallet;
        document.getElementById('infoWallet').hidden = !wallet;
    }
    metode.addEventListener('change', aturTujuan);
    aturTujuan();
</script>
@endpush
@extends('layouts.app')

@section('title', 'Formulir Pemesanan - Sanggar Tri Arga')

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
</style>
@endpush

@section('content')
    @php
        // Mengambil isian sebelumnya atau data draft
        $nilai = fn (string $kunci, $bawaan = null) => old($kunci, $draft[$kunci] ?? $bawaan);
        $opsi = $nilai('opsi_addon', 'normal');
        $addonDipilih = collect(old('addon_ids', $draft['addon_ids'] ?? []))
            ->map(fn ($x) => (int) $x)
            ->all();
        $sekarang = \Carbon\Carbon::now('Asia/Jakarta');
        $namaBulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    @endphp

    <section class="form-section">
        <div class="form-container">
            <h2>Formulir Pemesanan Acara</h2>
            <p>Langkah 1 dari 2: lengkapi detail acara Anda. Rincian biaya dan DP dihitung pada langkah berikutnya.</p>

            @include('pesan._galat')

            <form method="POST" action="{{ route('pesan.rincian') }}">
                @csrf

                <div class="input-group">
                    <label for="namaPemesan">Nama Lengkap Pemesan</label>
                    <input type="text" id="namaPemesan" value="{{ auth()->user()->name }}" readonly>
                </div>

                <div class="input-group">
                    <label>Pilih Paket Pertunjukan</label>
                    <div class="radio-box">
                        @forelse ($paket as $p)
                            <label class="option-item">
                                <div class="option-left">
                                    <input type="radio" name="package_id" value="{{ $p->id }}" @checked((int) $nilai('package_id') === (int) $p->id) required>
                                    <span>{{ $p->name }}<small>{{ $p->description }}</small></span>
                                </div>
                                <strong>Rp {{ number_format($p->price, 0, ',', '.') }}</strong>
                            </label>
                        @empty
                            <p>Belum ada paket yang tersedia.</p>
                        @endforelse
                    </div>
                </div>

                <div class="input-group">
                    <label>Tanggal Pelaksanaan Acara</label>
                    <div class="date-picker-grid">
                        <select name="tanggal" id="pilihTanggal" required>
                            <option value="">Tanggal</option>
                            @for ($i = 1; $i <= 31; $i++)
                                <option value="{{ $i }}" @selected((int) $nilai('tanggal') === $i)>{{ $i }}</option>
                            @endfor
                        </select>
                        <select name="bulan" id="pilihBulan" required>
                            <option value="">Bulan</option>
                            @foreach (range(1, 12) as $b)
                                <option value="{{ $b }}" @selected((int) $nilai('bulan') === $b)>{{ $namaBulan[$b - 1] }}</option>
                            @endforeach
                        </select>
                        <select name="tahun" id="pilihTahun" required>
                            @foreach ($tahun as $t)
                                <option value="{{ $t }}" @selected((int) $nilai('tahun', $tahun[0]) === (int) $t)>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <small>
                        Maksimal 3 acara per hari. Pesanan dapat dibuat untuk besok dan seterusnya.
                        <a href="{{ route('beranda', ['bulan' => $sekarang->format('Y-m')]) }}#kalender" target="_blank" style="color: var(--maroon); font-weight: 700;">Lihat kalender</a>
                    </small>
                </div>

                <div class="input-group">
                    <label for="jamAcara">Jam Acara (boleh dikosongkan)</label>
                    <input type="time" id="jamAcara" name="event_time" value="{{ $nilai('event_time') }}">
                </div>

                <div class="input-group">
                    <label for="lokasiAcara">Lokasi Acara (alamat lengkap)</label>
                    <textarea id="lokasiAcara" name="event_location" rows="3" required placeholder="Contoh: Gedung Serbaguna, Jl. Sudirman No. 10, Pekanbaru">{{ $nilai('event_location') }}</textarea>
                </div>

                <div class="input-group">
                    <label for="catatan">Catatan Khusus (boleh dikosongkan)</label>
                    <textarea id="catatan" name="notes" rows="3" placeholder="Contoh: tema acara, permintaan khusus">{{ $nilai('notes') }}</textarea>
                </div>

                <div class="input-group">
                    <label>Opsi Tambahan (Pilih Salah Satu)</label>
                    <div class="radio-box">
                        <label class="option-item">
                            <div class="option-left">
                                <input type="radio" name="opsi_addon" value="normal" @checked($opsi !== 'addon') onclick="toggleAddons(false)">
                                <span>Normal<small>Tidak ada tambahan add-on</small></span>
                            </div>
                        </label>
                        <label class="option-item">
                            <div class="option-left">
                                <input type="radio" name="opsi_addon" value="addon" @checked($opsi === 'addon') onclick="toggleAddons(true)">
                                <span>Pilih Add-on Acara<small>Bebas pilih rincian add-on</small></span>
                            </div>
                        </label>

                        <div class="sub-conditional-box" id="subAddonsContainer" style="display: {{ $opsi === 'addon' ? 'block' : 'none' }};">
                            <h4>Pilih Rincian Add-on:</h4>
                            @foreach ($addons as $a)
                                <label class="option-item">
                                    <div class="option-left">
                                        <input type="checkbox" name="addon_ids[]" value="{{ $a->id }}" @checked(in_array((int) $a->id, $addonDipilih, true))>
                                        <span>{{ $a->name }}<small>{{ $a->description }}</small></span>
                                    </div>
                                    <strong>+Rp {{ number_format($a->price, 0, ',', '.') }}</strong>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Lanjut ke Rincian & Pembayaran</button>
            </form>

            <a href="{{ route('beranda') }}" class="back-link">← Kembali ke Beranda</a>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Tampilkan atau sembunyikan daftar add-on
    function toggleAddons(tampil) {
        document.getElementById('subAddonsContainer').style.display = tampil ? 'block' : 'none';
        if (!tampil) {
            document.querySelectorAll('input[name="addon_ids[]"]').forEach(el => el.checked = false);
        }
    }

    const HARI_INI = { t: {{ $sekarang->year }}, b: {{ $sekarang->month }}, h: {{ $sekarang->day }} };
    const selTanggal = document.getElementById('pilihTanggal');
    const selBulan = document.getElementById('pilihBulan');
    const selTahun = document.getElementById('pilihTahun');

    // Jumlah tanggal mengikuti bulan dan tahun, tanggal yang sudah lewat disembunyikan
    function isiTanggal() {
        const bulan = parseInt(selBulan.value);
        const tahun = parseInt(selTahun.value);
        const jumlah = (bulan && tahun) ? new Date(tahun, bulan, 0).getDate() : 31;
        const dipilih = selTanggal.value;

        selTanggal.innerHTML = '<option value="">Tanggal</option>';
        for (let d = 1; d <= jumlah; d++) {
            if (tahun === HARI_INI.t && bulan === HARI_INI.b && d <= HARI_INI.h) continue;
            selTanggal.add(new Option(d, d));
        }
        selTanggal.value = dipilih;
    }

    selBulan.addEventListener('change', isiTanggal);
    selTahun.addEventListener('change', isiTanggal);
    isiTanggal();
</script>
@endpush
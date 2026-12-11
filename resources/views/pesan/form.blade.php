
@extends('layouts.app')

@section('title', 'Formulir Pemesanan - Sanggar Tri Arga')

@push('styles')
<style>
.form-section {
    padding: 48px 16px;
    background: #F5EBD2;
}

.form-section .form-container {
    width: 100%;
    max-width: 850px;
    margin: 0 auto;
    padding: 0;
    box-sizing: border-box;
    background: #fffdf8;
    border: 1px solid #D4AF37;
    border-top: 8px solid #4A1216;
    border-radius: 18px;
    overflow: hidden;
}

.form-container .form-heading {
    padding: 35px 36px 28px;
    border-bottom: 1px solid #eadfc8;
}

.form-container h2 {
    font-size: 35px;
    line-height: 1.3;
    color: #4A1216;
    margin: 0 0 12px;
    font-weight: 700;
}

.form-container .form-heading p {
    font-size: 17px;
    line-height: 1.7;
    color: #786c60;
    margin: 0;
}

.form-container form {
    padding: 28px 36px;
}

.form-container .input-group {
    margin: 0 0 26px;
}

.form-container .input-group > label {
    display: block;
    font-size: 18px;
    font-weight: 700;
    color: #4A1216;
    margin-bottom: 12px;
}

.form-container .input-group > input,
.form-container textarea,
.form-container select {
    width: 100%;
    box-sizing: border-box;
    padding: 15px 16px;
    font: inherit;
    font-size: 17px;
    color: #352b28;
    background: #fff;
    border: 1px solid #d8c29a;
    border-radius: 10px;
}

.form-container .input-group > input[readonly] {
    background: #F5EBD2;
}

.form-container textarea {
    resize: vertical;
    min-height: 100px;
}

.form-container .input-group > input:focus,
.form-container textarea:focus,
.form-container select:focus {
    outline: 3px solid #D4AF37;
    outline-offset: 1px;
}

.form-container .input-group > small {
    display: block;
    margin-top: 10px;
    font-size: 15px;
    line-height: 1.7;
    color: #75685e;
}

/* BAGIAN JUDUL SETIAP FORM */
.form-container .section-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 17px 20px;
    margin: 0 0 22px;
    color: white;
    background: #4A1216;
    border-radius: 10px;
    font-size: 19px;
    font-weight: 700;
}

.form-container .section-number {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex: none;
    color: #4A1216;
    background: #D4AF37;
    border-radius: 50%;
    font-size: 16px;
}

/* PILIHAN PAKET DAN ADD-ON */
.form-container .radio-box {
    padding: 0;
    background: none;
    border: 0;
}

.form-container label.option-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    margin: 0 0 12px;
    padding: 18px;
    background: #fff;
    border: 1.5px solid #e6d5ae;
    border-radius: 12px;
    cursor: pointer;
    transition: .2s;
}

.form-container label.option-item:hover {
    border-color: #D4AF37;
    background: #fffaf0;
}

.form-container label.option-item:has(input:checked) {
    border: 2px solid #4A1216;
    background: #F5EBD2;
}

.form-container .option-left {
    display: flex;
    align-items: center;
    gap: 14px;
    text-align: left;
    min-width: 0;
}

.form-container .option-left input {
    width: 20px;
    height: 20px;
    flex: none;
    margin: 0;
    accent-color: #4A1216;
}

.form-container .option-left span {
    font-size: 18px;
    font-weight: 700;
    color: #4A1216;
}

.form-container .option-left small {
    display: block;
    margin-top: 5px;
    font-size: 15px;
    line-height: 1.5;
    font-weight: 400;
    color: #6b5a55;
}

.form-container .option-item > strong {
    font-size: 18px;
    color: #4A1216;
    white-space: nowrap;
}

/* TANGGAL */
.form-container .date-picker-grid {
    display: grid;
    grid-template-columns: 1fr 1.4fr 1fr;
    gap: 12px;
}

/* ADD-ON */
.form-container .sub-conditional-box {
    margin-top: 15px;
    padding: 18px;
    border-left: 3px solid #D4AF37;
    background: #faf7f0;
    border-radius: 0 10px 10px 0;
}

.form-container .sub-conditional-box h4 {
    margin: 0 0 16px;
    color: #4A1216;
    font-size: 19px;
}

/* TOMBOL */
.form-container .btn-submit {
    width: 100%;
    padding: 18px;
    margin-top: 8px;
    font: inherit;
    font-size: 19px;
    font-weight: 700;
    color: #F5EBD2;
    background: #4A1216;
    border: 2px solid #D4AF37;
    border-radius: 99px;
    cursor: pointer;
    transition: .2s;
}

.form-container .btn-submit:hover {
    background: #641d21;
}

.form-container .back-link {
    display: inline-block;
    margin: 0 36px 30px;
    font-size: 16px;
    font-weight: 600;
    color: #4A1216;
    text-decoration: none;
}

.form-container .back-link:hover {
    text-decoration: underline;
}

@media (max-width: 600px) {
    .form-section {
        padding: 25px 12px;
    }

    .form-container .form-heading {
        padding: 25px 20px;
    }

    .form-container form {
        padding: 22px 18px;
    }

    .form-container h2 {
        font-size: 27px;
    }

    .form-container .form-heading p {
        font-size: 15px;
    }

    .form-container .section-heading {
        font-size: 17px;
    }

    .form-container .input-group > label {
        font-size: 16px;
    }

    .form-container .option-left span {
        font-size: 16px;
    }

    .form-container .option-left small {
        font-size: 14px;
    }

    .form-container .option-item > strong {
        font-size: 14px;
    }

    .form-container .date-picker-grid {
        grid-template-columns: 1fr;
    }

    .form-container .back-link {
        margin-left: 18px;
    }
}
</style>
@endpush

@section('content')
@php
    $nilai = fn (string $kunci, $bawaan = null) => old($kunci, $draft[$kunci] ?? $bawaan);

    $opsi = $nilai('opsi_addon', 'normal');

    $addonDipilih = collect(old('addon_ids', $draft['addon_ids'] ?? []))
        ->map(fn ($x) => (int) $x)
        ->all();

    $sekarang = \Carbon\Carbon::now('Asia/Jakarta');

    $namaBulan = [
        'Januari', 'Februari', 'Maret', 'April',
        'Mei', 'Juni', 'Juli', 'Agustus',
        'September', 'Oktober', 'November', 'Desember'
    ];
@endphp

<section class="form-section">
    <div class="form-container">

        <div class="form-heading">
            <h2>Formulir Pemesanan Acara</h2>
            <p>Langkah 1 dari 2: lengkapi detail acara Anda. Rincian biaya dan DP dihitung pada langkah berikutnya.</p>
        </div>

        @include('pesan._galat')

        <form method="POST" action="{{ route('pesan.rincian') }}">
            @csrf

            {{-- DATA PEMESAN --}}
            <div class="input-group">
                <div class="section-heading">
                    <span class="section-number">1</span>
                    Data Pemesan
                </div>

                <label for="namaPemesan">Nama Lengkap Pemesan</label>
                <input
                    type="text"
                    id="namaPemesan"
                    value="{{ auth()->user()->name }}"
                    readonly
                >
            </div>

            {{-- DETAIL PAKET --}}
            <div class="input-group">
                <div class="section-heading">
                    <span class="section-number">2</span>
                    Detail Paket Pertunjukan
                </div>

                <label>Pilih Paket Pertunjukan</label>

                <div class="radio-box">
                    @forelse ($paket as $p)
                        <label class="option-item">
                            <div class="option-left">
                                <input
                                    type="radio"
                                    name="package_id"
                                    value="{{ $p->id }}"
                                    @checked((int) $nilai('package_id') === (int) $p->id)
                                    required
                                >

                                <span>
                                    {{ $p->name }}
                                    <small>{{ $p->description }}</small>
                                </span>
                            </div>

                            <strong>
                                Rp {{ number_format($p->price, 0, ',', '.') }}
                            </strong>
                        </label>
                    @empty
                        <p>Belum ada paket yang tersedia.</p>
                    @endforelse
                </div>
            </div>

            {{-- TANGGAL --}}
            <div class="input-group">
                <div class="section-heading">
                    <span class="section-number">3</span>
                    Jadwal dan Lokasi Acara
                </div>

                <label>Tanggal Pelaksanaan Acara</label>

                <div class="date-picker-grid">
                    <select name="tanggal" id="pilihTanggal" required>
                        <option value="">Tanggal</option>

                        @for ($i = 1; $i <= 31; $i++)
                            <option
                                value="{{ $i }}"
                                @selected((int) $nilai('tanggal') === $i)
                            >
                                {{ $i }}
                            </option>
                        @endfor
                    </select>

                    <select name="bulan" id="pilihBulan" required>
                        <option value="">Bulan</option>

                        @foreach (range(1, 12) as $b)
                            <option
                                value="{{ $b }}"
                                @selected((int) $nilai('bulan') === $b)
                            >
                                {{ $namaBulan[$b - 1] }}
                            </option>
                        @endforeach
                    </select>

                    <select name="tahun" id="pilihTahun" required>
                        @foreach ($tahun as $t)
                            <option
                                value="{{ $t }}"
                                @selected((int) $nilai('tahun', $tahun[0]) === (int) $t)
                            >
                                {{ $t }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <small>
                    Maksimal 3 acara per hari. Pesanan dapat dibuat untuk besok dan seterusnya.
                    <a
                        href="{{ route('beranda', ['bulan' => $sekarang->format('Y-m')]) }}#kalender"
                        target="_blank"
                        style="color: #4A1216; font-weight: 700;"
                    >
                        Lihat kalender
                    </a>
                </small>

                <label for="jamAcara">Jam Acara (boleh dikosongkan)</label>
                <input
                    type="time"
                    id="jamAcara"
                    name="event_time"
                    value="{{ $nilai('event_time') }}"
                >

                <label for="lokasiAcara">Lokasi Acara (alamat lengkap)</label>
                <textarea
                    id="lokasiAcara"
                    name="event_location"
                    rows="3"
                    required
                    placeholder="Contoh: Gedung Serbaguna, Jl. Sudirman No. 10, Pekanbaru"
                >{{ $nilai('event_location') }}</textarea>

                <label for="catatan">Catatan Khusus (boleh dikosongkan)</label>
                <textarea
                    id="catatan"
                    name="notes"
                    rows="3"
                    placeholder="Contoh: tema acara, permintaan khusus"
                >{{ $nilai('notes') }}</textarea>
            </div>

            {{-- ADD-ON --}}
            <div class="input-group">
                <div class="section-heading">
                    <span class="section-number">4</span>
                    Opsi Tambahan
                </div>

                <label>Opsi Tambahan (Pilih Salah Satu)</label>

                <div class="radio-box">
                    <label class="option-item">
                        <div class="option-left">
                            <input
                                type="radio"
                                name="opsi_addon"
                                value="normal"
                                @checked($opsi !== 'addon')
                                onclick="toggleAddons(false)"
                            >

                            <span>
                                Normal
                                <small>Tidak ada tambahan add-on.</small>
                            </span>
                        </div>
                    </label>

                    <label class="option-item">
                        <div class="option-left">
                            <input
                                type="radio"
                                name="opsi_addon"
                                value="addon"
                                @checked($opsi === 'addon')
                                onclick="toggleAddons(true)"
                            >

                            <span>
                                Pilih Add-on Acara
                                <small>Bebas memilih tambahan acara.</small>
                            </span>
                        </div>
                    </label>

                    <div
                        class="sub-conditional-box"
                        id="subAddonsContainer"
                        style="display: {{ $opsi === 'addon' ? 'block' : 'none' }};"
                    >
                        <h4>Pilih Rincian Add-on</h4>

                        @forelse ($addons as $a)
                            <label class="option-item">
                                <div class="option-left">
                                    <input
                                        type="checkbox"
                                        name="addon_ids[]"
                                        value="{{ $a->id }}"
                                        @checked(in_array((int) $a->id, $addonDipilih, true))
                                    >

                                    <span>
                                        {{ $a->name }}
                                        <small>{{ $a->description }}</small>
                                    </span>
                                </div>

                                <strong>
                                    +Rp {{ number_format($a->price, 0, ',', '.') }}
                                </strong>
                            </label>
                        @empty
                            <p>Belum ada add-on tersedia.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                Lanjut ke Rincian & Pembayaran
            </button>
        </form>

        <a href="{{ route('beranda') }}" class="back-link">
            ← Kembali ke Beranda
        </a>

    </div>
</section>
@endsection

@push('scripts')
<script>
function toggleAddons(tampil) {
    const container = document.getElementById('subAddonsContainer');

    container.style.display = tampil ? 'block' : 'none';

    if (!tampil) {
        document.querySelectorAll('input[name="addon_ids[]"]').forEach(el => {
            el.checked = false;
        });
    }
}

const HARI_INI = {
    t: {{ $sekarang->year }},
    b: {{ $sekarang->month }},
    h: {{ $sekarang->day }}
};

const selTanggal = document.getElementById('pilihTanggal');
const selBulan = document.getElementById('pilihBulan');
const selTahun = document.getElementById('pilihTahun');

function isiTanggal() {
    const bulan = parseInt(selBulan.value);
    const tahun = parseInt(selTahun.value);
    const jumlah = (bulan && tahun)
        ? new Date(tahun, bulan, 0).getDate()
        : 31;

    const dipilih = selTanggal.value;

    selTanggal.innerHTML = '<option value="">Tanggal</option>';

    for (let d = 1; d <= jumlah; d++) {
        if (
            tahun === HARI_INI.t &&
            bulan === HARI_INI.b &&
            d <= HARI_INI.h
        ) {
            continue;
        }

        selTanggal.add(new Option(d, d));
    }

    selTanggal.value = dipilih;
}

selBulan.addEventListener('change', isiTanggal);
selTahun.addEventListener('change', isiTanggal);

isiTanggal();
</script>
@endpush

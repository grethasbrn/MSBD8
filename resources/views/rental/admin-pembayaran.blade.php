{{-- Verifikasi pembayaran rental untuk Owner --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Verifikasi Pembayaran Rental — Owner</title>
<style>
  :root { --hijau:#166534; --hijau-muda:#dcfce7; --garis:#e5e7eb; }
  * { box-sizing:border-box; }
  body { margin:0; font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif; color:#111827; background:#f8fafc; }
  .wrap { max-width:960px; margin:0 auto; padding:16px; }
  h1 { font-size:clamp(1.2rem,4vw,1.6rem); color:var(--hijau); }
  .kartu { background:#fff; border:1px solid var(--garis); border-radius:12px; padding:16px; margin:12px 0; }
  table { width:100%; border-collapse:collapse; font-size:.88rem; }
  th, td { text-align:left; padding:7px 8px; border-bottom:1px solid var(--garis); vertical-align:top; }
  th { background:var(--hijau-muda); }
  input { padding:7px 9px; border:1px solid var(--garis); border-radius:8px; font-size:.88rem; width:180px; }
  button { border:0; border-radius:8px; padding:8px 14px; font-weight:600; cursor:pointer; color:#fff; }
  .ok { background:var(--hijau); }
  .no { background:#b91c1c; }
  .status { background:var(--hijau-muda); border:1px solid #86efac; border-radius:8px; padding:10px 14px; margin:10px 0; }
  .galat { background:#fef2f2; border:1px solid #fecaca; border-radius:8px; padding:10px 14px; margin:10px 0; color:#b91c1c; }
  .aksi { display:flex; gap:8px; align-items:center; flex-wrap:wrap; }
</style>
</head>
<body>
<div class="wrap">
  <h1>Verifikasi Pembayaran Rental</h1>

  @if (session('status'))
    <div class="status">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div class="galat">
      <ul style="margin:0; padding-left:18px;">
        @foreach ($errors->all() as $galat)
          <li>{{ $galat }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="kartu">
    <strong>Menunggu verifikasi: {{ $ringkasan['menunggu'] }} bukti (Rp {{ number_format((float) $ringkasan['total_pending'], 0, ',', '.') }})</strong>
    <div style="overflow-x:auto;">
      <table style="margin-top:10px;">
        <thead>
          <tr>
            <th>#</th>
            <th>Pesanan</th>
            <th>Jenis</th>
            <th>Metode</th>
            <th>Nominal</th>
            <th>Total tagihan</th>
            <th>Sudah dibayar</th>
            <th>Sisa tagihan</th>
            <th>Status rental</th>
            <th>Bukti</th><th>Verifikasi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($pending as $p)
            <tr>
              <td>{{ $p->id }}</td>
              <td>{{ $p->order?->code }}<br><small>{{ $p->order?->event_date?->format('d-m-Y') }}</small></td>
              <td>{{ $p->type === 'rental_dp' ? 'DP Rental' : 'Pelunasan Rental' }}</td>
              <td>{{ \App\Support\Label::metode($p->method) }}</td>
              <td>Rp {{ number_format((float) $p->amount, 0, ',', '.') }}</td>
              @php($rekap = $ringkasanPesanan[$p->order?->id] ?? null)
              <td>{{ $rekap ? 'Rp ' . number_format($rekap['total'], 0, ',', '.') : '-' }}</td>
              <td>{{ $rekap ? 'Rp ' . number_format($rekap['dibayar'], 0, ',', '.') : '-' }}</td>
              <td><strong>{{ $rekap ? 'Rp ' . number_format($rekap['sisa'], 0, ',', '.') : '-' }}</strong></td>
              <td>{{ \App\Support\Label::statusPesanan($p->order?->status ?? '') }}</td><td>@if($p->proof_path)<a href="{{ asset('storage/'.$p->proof_path) }}" target="_blank">Lihat</a>@else - @endif</td>
              <td>
                <form method="POST" action="{{ route('rental.admin.verifikasi', ['payment' => $p->id]) }}">
                  @csrf
                  <button type="submit" class="ok">Verifikasi</button>
                </form>
                <form method="POST" action="{{ route('rental.admin.tolak', ['payment' => $p->id]) }}" class="aksi" style="margin-top:6px;">
                  @csrf
                  <input type="text" name="reason" placeholder="alasan penolakan" required minlength="5">
                  <button type="submit" class="no">Tolak</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="11">Tidak ada pembayaran rental yang menunggu verifikasi.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="kartu">
    <strong>Riwayat terakhir</strong>
    <div style="overflow-x:auto;">
      <table style="margin-top:10px;">
        <thead><tr><th>#</th><th>Pesanan</th><th>Jenis</th><th>Nominal</th><th>Status</th></tr></thead>
        <tbody>
          @forelse ($riwayat as $p)
            <tr>
              <td>{{ $p->id }}</td>
              <td>{{ $p->order?->code }}</td>
              <td>{{ $p->type === 'rental_dp' ? 'DP Rental' : 'Pelunasan Rental' }}</td>
              <td>Rp {{ number_format((float) $p->amount, 0, ',', '.') }}</td>
              <td>{{ \App\Support\Label::statusBayar($p->status) }}{{ $p->reject_reason ? ' — ' . $p->reject_reason : '' }}</td>
            </tr>
          @empty
            <tr><td colspan="5">Belum ada riwayat.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>

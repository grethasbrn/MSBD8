{{--
    Tanda status acara. Cara pakai:
    @include('dashboard.partials.tanda-acara', [
        'statusPesanan' => $order->status,
        'tanggalAcara'  => $order->event_date,
    ])

    - completed  : "Acara selesai" (hijau)
    - cancelled  : "Pesanan dibatalkan" (merah)
    - tanggal acara sudah lewat tetapi belum diselesaikan : "Acara sudah lewat" (kuning)
    - selain itu tidak menampilkan apa-apa
--}}
@php
    $tandaStatus  = $statusPesanan ?? null;
    $tandaTanggal = !empty($tanggalAcara)
        ? \Illuminate\Support\Carbon::parse($tanggalAcara)->toDateString()
        : null;
    $tandaHariIni = now('Asia/Jakarta')->toDateString();
@endphp

@if ($tandaStatus === 'completed')
    <span style="display:inline-block;margin:8px 8px 2px 0;padding:5px 12px;border-radius:30px;font-size:11px;font-weight:bold;background:#e2f1e6;color:#27693f;">✓ Acara selesai</span>
@elseif ($tandaStatus === 'cancelled')
    <span style="display:inline-block;margin:8px 8px 2px 0;padding:5px 12px;border-radius:30px;font-size:11px;font-weight:bold;background:#fbeaea;color:#983131;">✕ Pesanan dibatalkan</span>
@elseif ($tandaTanggal && $tandaTanggal < $tandaHariIni)
    <span style="display:inline-block;margin:8px 8px 2px 0;padding:5px 12px;border-radius:30px;font-size:11px;font-weight:bold;background:#fff1c9;color:#7a5a00;">◷ Acara sudah lewat</span>
@endif

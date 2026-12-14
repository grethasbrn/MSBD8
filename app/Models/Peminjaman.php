<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    public const STATUS = ['menunggu', 'disetujui', 'ditolak', 'diserahkan', 'dikembalikan'];

    protected $fillable = [
        'user_id',
        'order_id',
        'barang_id',
        'jumlah',
        'keperluan',
        'tanggal_pinjam',
        'tanggal_serah',
        'status',
        'catatan_owner',
        'kondisi_kembali',
        'jumlah_baik',
        'jumlah_rusak',
        'jumlah_hilang',
        'catatan_kembali',
        'tanggal_kembali',
    ];

    protected $casts = [
        'jumlah'          => 'integer',
        'jumlah_baik'     => 'integer',
        'jumlah_rusak'    => 'integer',
        'jumlah_hilang'   => 'integer',
        'tanggal_pinjam'  => 'date',
        'tanggal_serah'   => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function getLabelStatusAttribute(): string
    {
        return match ($this->status) {
            'menunggu'     => 'Menunggu',
            'disetujui'    => 'Disetujui',
            'ditolak'      => 'Ditolak',
            'diserahkan'   => 'Diserahkan',
            'dikembalikan' => 'Dikembalikan',
            default        => ucfirst((string) $this->status),
        };
    }

    /**
     * Barang sudah diserahkan, tetapi acaranya sudah lewat dan belum dikembalikan.
     */
    public function getTerlambatAttribute(): bool
    {
        if ($this->status !== 'diserahkan') {
            return false;
        }

        $tanggalAcara = $this->order?->event_date;

        return $tanggalAcara
            && $tanggalAcara->toDateString() < now('Asia/Jakarta')->toDateString();
    }

    /**
     * Contoh hasil: "3 baik, 1 rusak".
     */
    public function getRingkasanKembaliAttribute(): string
    {
        $bagian = [];

        if ($this->jumlah_baik > 0)   { $bagian[] = $this->jumlah_baik . ' baik'; }
        if ($this->jumlah_rusak > 0)  { $bagian[] = $this->jumlah_rusak . ' rusak'; }
        if ($this->jumlah_hilang > 0) { $bagian[] = $this->jumlah_hilang . ' hilang'; }

        return $bagian ? implode(', ', $bagian) : '-';
    }
}

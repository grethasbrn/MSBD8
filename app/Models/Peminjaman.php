<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    public const STATUS = ['menunggu', 'disetujui', 'ditolak', 'diserahkan', 'dikembalikan'];

    protected $fillable = [
        'user_id',
        'barang_id',
        'jumlah',
        'keperluan',
        'tanggal_pinjam',
        'status',
        'catatan_owner',
        'kondisi_kembali',
        'catatan_kembali',
        'tanggal_kembali',
    ];

    protected $casts = [
        'jumlah'          => 'integer',
        'tanggal_pinjam'  => 'date',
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
}

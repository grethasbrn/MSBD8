<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = ['nama', 'kategori', 'deskripsi', 'stok'];

    public const KATEGORI = ['kostum', 'alat_musik'];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'barang_id');
    }

    public function getLabelKategoriAttribute(): string
    {
        return $this->kategori === 'alat_musik' ? 'Alat Musik' : 'Kostum';
    }
}

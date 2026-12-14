<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Pembagian tugas peminjaman barang antar Helper pada satu acara.
 * Contoh: acara SNG-261214 -> Rina memegang "kostum", Joko memegang "alat_musik".
 */
class TugasBarangHelper extends Model
{
    protected $table = 'tugas_barang_helper';

    protected $fillable = ['order_id', 'user_id', 'kategori'];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

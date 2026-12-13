<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Kostum / baju
            ['Baju Kurung Melayu Penari',   'kostum',     'Baju kurung untuk penari putri', 10],
            ['Baju Teluk Belanga',          'kostum',     'Pakaian adat Melayu untuk penari putra', 8],
            ['Kostum Tari Piring',          'kostum',     'Satu set kostum tari piring', 6],
            ['Kostum Tari Payung',          'kostum',     'Satu set kostum tari payung', 6],
            ['Selendang Songket',           'kostum',     'Selendang songket pelengkap penari', 15],
            ['Mahkota Penari',              'kostum',     'Mahkota untuk penari utama', 5],

            // Alat musik
            ['Gendang Melayu',              'alat_musik', 'Gendang untuk iringan tari', 4],
            ['Akordion',                    'alat_musik', 'Akordion pengiring musik Melayu', 2],
            ['Biola',                       'alat_musik', 'Biola pengiring musik Melayu', 3],
            ['Gong',                        'alat_musik', 'Gong kecil', 2],
            ['Seruling',                    'alat_musik', 'Seruling bambu', 5],
        ];

        foreach ($data as [$nama, $kategori, $deskripsi, $stok]) {
            Barang::updateOrCreate(
                ['nama' => $nama],
                ['kategori' => $kategori, 'deskripsi' => $deskripsi, 'stok' => $stok]
            );
        }
    }
}

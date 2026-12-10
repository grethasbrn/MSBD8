<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class KatalogInventarisSanggarSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $totalAwal = DB::table('inventory_items')->count();
            $jumlahAlat = DB::table('inventory_items')->where('category', 'alat_musik')->count();
            $jumlahKostum = DB::table('inventory_items')->where('category', 'kostum')->count();
            $jumlahAksesori = DB::table('inventory_items')->where('category', 'aksesoris')->count();

            if ($totalAwal !== 38 || $jumlahAlat !== 26 || $jumlahKostum !== 12 || $jumlahAksesori !== 0) {
                throw new RuntimeException(
                    "Struktur awal tidak sesuai. Total: {$totalAwal}, alat musik: {$jumlahAlat}, kostum: {$jumlahKostum}, aksesori: {$jumlahAksesori}. Tidak ada perubahan dilakukan."
                );
            }

            $oldIds = DB::table('inventory_items')
                ->where('category', 'kostum')
                ->pluck('id');

            if (DB::table('item_loans')->whereIn('item_id', $oldIds)->exists()) {
                throw new RuntimeException('Ada riwayat peminjaman kostum lama. Seeder dihentikan.');
            }

            $oldRentals = DB::table('order_rentals')
                ->whereIn('item_id', $oldIds)
                ->get(['id', 'item_name_snapshot']);

            foreach ($oldRentals as $rental) {
                if (trim((string) $rental->item_name_snapshot) === '') {
                    throw new RuntimeException('Ada transaksi rental tanpa snapshot nama barang. Seeder dihentikan.');
                }
            }

            $items = [];

            $add = function (
                string $category,
                string $name,
                string $subcategory,
                int $quantity,
                string $image,
                string $description
            ) use (&$items) {
                $items[] = compact(
                    'category',
                    'name',
                    'subcategory',
                    'quantity',
                    'image',
                    'description'
                );
            };

            // MINANG - PENARI LAKI-LAKI
            $g = 'Minang - Laki-laki';
            $d = 'Pakaian tari Minang untuk penari laki-laki.';
            $add('kostum', 'Baju Baldu Merah Strip Gold', $g, 4, 'Baju Baldu Merah Strip Gold.png', $d);
            $add('kostum', 'Celana Baldu Merah Strip Gold', $g, 4, 'Celana Baldu Merah Strip Gold.png', $d);
            $add('kostum', 'Baju Baldu Marun', $g, 3, 'Baju Baldu Marun.png', $d);
            $add('kostum', 'Celana Baldu Marun', $g, 3, 'Celana Baldu Marun.png', $d);
            $add('kostum', 'Baju Satin Merah', $g, 4, 'Baju Satin Merah.png', $d);
            $add('kostum', 'Celana Satin Merah', $g, 4, 'Celana Satin Merah.png', $d);
            $add('kostum', 'Baju Satin Biru', $g, 4, 'Baju Satin Biru.png', $d);
            $add('kostum', 'Celana Satin Biru', $g, 4, 'Celana Satin Biru.png', $d);
            $add('kostum', 'Baju Baldu Oranye', $g, 4, 'Baju Baldu Oranye.png', $d);
            $add('kostum', 'Celana Baldu Oranye', $g, 4, 'Celana Baldu Oranye.png', $d);

            // MINANG - DESTAR
            $g = 'Minang - Destar';
            $d = 'Aksesori kepala untuk tari Minang.';
            $add('aksesoris', 'Destar Merah', $g, 5, 'Destar Merah.png', $d);
            $add('aksesoris', 'Destar Hitam', $g, 5, 'Destar Hitam.png', $d);
            $add('aksesoris', 'Destar Kuning', $g, 5, 'Destar Kuning.png', $d);

            // MINANG - PENARI PEREMPUAN
            $g = 'Minang - Perempuan';
            $d = 'Pakaian tari Minang untuk penari perempuan.';
            $add('kostum', 'Baju Baldu Merah Strip Gold', $g, 4, 'Baju Baldu Merah Strip Gold copy Prp.png', $d);
            $add('kostum', 'Rok Baldu Merah Strip Gold', $g, 4, 'Rok Baldu Merah Strip Gold.png', $d);
            $add('kostum', 'Baju Baldu Marun', $g, 4, 'Baju Baldu Marun Prp.png', $d);
            $add('kostum', 'Baju Satin Merah', $g, 6, 'Baju Satin Merah Prp.png', $d);
            $add('kostum', 'Rok Satin Merah', $g, 6, 'Rok Satin Merah.png', $d);
            $add('kostum', 'Songket Hitam Minang', $g, 5, 'Songket Hitam Minang.png', $d);

            // MANDAILING - PEREMPUAN
            $g = 'Mandailing - Perempuan';
            $d = 'Pakaian dan aksesori tari Mandailing untuk penari perempuan.';
            $add('kostum', 'Baju Satin Merah Strip Gold', $g, 5, 'Baju Satin Merah Gold Mandailing.png', $d);
            $add('kostum', 'Songket Hitam Mandailing', $g, 5, 'Songket Hitam Mandailing.png', $d);
            $add('aksesoris', 'Kain Slempang Mandailing', $g, 6, 'Kain Slempang Mandailing.png', $d);
            $add('aksesoris', 'Keranjang Merah', $g, 5, 'Keranjang Merah.png', $d);
            $add('aksesoris', 'Kalung Mandailing', $g, 5, 'Kalung Mandailing.png', $d);
            $add('aksesoris', 'Tokah Hitam', $g, 5, 'Tokah Hitam.png', $d);
            $add('aksesoris', 'Bulang Mandailing', $g, 1, 'Bulang Mandailing.png', $d);

            // MANDAILING - LAKI-LAKI
            $g = 'Mandailing - Laki-laki';
            $d = 'Pakaian dan aksesori tari Mandailing untuk penari laki-laki.';
            $add('kostum', 'Blazer Hitam', $g, 5, 'Blazer Hitam Mandailing.png', $d);
            $add('kostum', 'Kain Songket Mandailing', $g, 5, 'Kain Songket Mandailing Lk.png', $d);
            $add('aksesoris', 'Topi Mandailing', $g, 5, 'Topi Mandailing.png', $d);
            $add('aksesoris', 'Bros Mandailing', $g, 1, 'Bros Mandailing.png', $d);

            // ACEH - PAKAIAN DAN AKSESORI
            $g = 'Aceh - Pakaian dan Aksesori';
            $d = 'Pakaian dan aksesori tari tradisional Aceh.';
            $add('kostum', 'Baju Bordir Hijau', $g, 4, 'Baju Bordir Hijau Aceh.png', $d);
            $add('kostum', 'Celana Bordir Hijau', $g, 4, 'Celana Bordir Hijau Aceh.png', $d);
            $add('aksesoris', 'Topi Aceh', $g, 4, 'Topi Aceh.png', $d);
            $add('aksesoris', 'Slempang Aceh', $g, 4, 'Slempang Aceh.png', $d);

            // ACEH - LAKI-LAKI
            $g = 'Aceh - Laki-laki';
            $d = 'Pakaian tari Aceh untuk penari laki-laki.';
            $add('kostum', 'Baju Satin Hijau', $g, 3, 'Baju Satin Hijau Lk Aceh.png', $d);
            $add('kostum', 'Baju Satin Pink', $g, 3, 'Baju Satin Pink Lk Aceh.png', $d);
            $add('kostum', 'Celana Satin Hitam', $g, 6, 'Celana Satin Hitam Aceh.png', $d);

            $prices = [50000, 55000, 60000, 65000, 70000];
            $sequence = ['kostum' => 0, 'aksesoris' => 0];
            $rows = [];

            foreach ($items as $index => $item) {
                $imagePath = public_path('images/' . $item['image']);

                if (!is_file($imagePath)) {
                    throw new RuntimeException('Gambar tidak ditemukan: ' . $imagePath);
                }

                $price = $prices[$index % count($prices)];

                for ($unit = 1; $unit <= $item['quantity']; $unit++) {
                    $category = $item['category'];
                    $sequence[$category]++;

                    $prefix = $category === 'kostum' ? 'KST' : 'AKS';
                    $code = sprintf('%s-%03d', $prefix, $sequence[$category]);

                    $rows[] = [
                        'code' => $code,
                        'name' => $item['name'],
                        'category' => $category,
                        'status' => 'tersedia',
                        'description' => $item['description'],
                        'image_url' => 'images/' . $item['image'],
                        'stock_quantity' => 1,
                        'rental_price' => $price,
                        'subcategory' => $item['subcategory'],
                        'unit_label' => 'Pcs',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            if (count($items) !== 37 || count($rows) !== 158
                || $sequence['kostum'] !== 107
                || $sequence['aksesoris'] !== 51) {
                throw new RuntimeException('Pemeriksaan jumlah barang gagal. Seeder dibatalkan.');
            }

            DB::table('inventory_items')->upsert(
                $rows,
                ['code'],
                [
                    'name',
                    'category',
                    'status',
                    'description',
                    'image_url',
                    'stock_quantity',
                    'rental_price',
                    'subcategory',
                    'unit_label',
                    'updated_at',
                ]
            );

            $hasil = [
                'total_inventaris' => DB::table('inventory_items')->count(),
                'alat_musik' => DB::table('inventory_items')->where('category', 'alat_musik')->count(),
                'kostum' => DB::table('inventory_items')->where('category', 'kostum')->count(),
                'aksesoris' => DB::table('inventory_items')->where('category', 'aksesoris')->count(),
                'riwayat_rental_lama' => DB::table('order_rentals')
                    ->whereIn('item_id', $oldIds)
                    ->count(),
            ];

            if (
                $hasil['total_inventaris'] !== 184 ||
                $hasil['alat_musik'] !== 26 ||
                $hasil['kostum'] !== 107 ||
                $hasil['aksesoris'] !== 51
            ) {
                throw new RuntimeException('Hasil akhir tidak sesuai target. Transaksi database dibatalkan.');
            }

            $this->command->info('KATALOG BERHASIL DIISI!');
            $this->command->table(
                ['Kategori', 'Jumlah unit'],
                [
                    ['Alat musik', $hasil['alat_musik']],
                    ['Kostum', $hasil['kostum']],
                    ['Aksesori', $hasil['aksesoris']],
                    ['TOTAL', $hasil['total_inventaris']],
                ]
            );
            $this->command->info('Riwayat rental lama tetap tersimpan: ' . $hasil['riwayat_rental_lama']);
        });
    }
}

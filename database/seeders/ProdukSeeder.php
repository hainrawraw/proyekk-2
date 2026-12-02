<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $dataProduk = [
            // Fresh Flower
            [
                'nama_produk' => 'Fresh Rose Bouquet Classic',
                'kategori'    => 'Fresh Flower',
                'deskripsi'   => 'Buket bunga mawar segar pilihan dengan wrapping elegan untuk momen spesial.',
                'harga'       => 135000,
                'stok'        => 10,
                'foto'        => null,
            ],
            [
                'nama_produk' => 'Fresh Lily & Rose Mix',
                'kategori'    => 'Fresh Flower',
                'deskripsi'   => 'Perpaduan lily harum dan mawar segar yang tampil manis dan berkelas.',
                'harga'       => 175000,
                'stok'        => 6,
                'foto'        => null,
            ],

            // Artificial Flower
            [
                'nama_produk' => 'Artificial Pastel Bloom',
                'kategori'    => 'Artificial Flower',
                'deskripsi'   => 'Buket bunga artificial bernuansa pastel yang awet dan mudah disimpan.',
                'harga'       => 95000,
                'stok'        => 12,
                'foto'        => null,
            ],

            // Hot Air Balon
            [
                'nama_produk' => 'Hot Air Balon Sweet Gift',
                'kategori'    => 'Hot Air Balon',
                'deskripsi'   => 'Rangkaian hot air balon cantik yang cocok untuk kado ulang tahun atau anniversary.',
                'harga'       => 125000,
                'stok'        => 8,
                'foto'        => null,
            ],

            // Sun Flower
            [
                'nama_produk' => 'Sun Flower Cheerful Bouquet',
                'kategori'    => 'Sun Flower',
                'deskripsi'   => 'Buket bunga matahari cerah yang membawa hangat dan semangat.',
                'harga'       => 115000,
                'stok'        => 9,
                'foto'        => null,
            ],

            // Bouquet Graduation
            [
                'nama_produk' => 'Graduation Bouquet Medium',
                'kategori'    => 'Bouquet Graduation',
                'deskripsi'   => 'Buket wisuda ukuran medium dengan sentuhan pita dan kartu ucapan.',
                'harga'       => 150000,
                'stok'        => 10,
                'foto'        => null,
            ],

            // Money Bouquet
            [
                'nama_produk' => 'Money Bouquet 20 Lembar',
                'kategori'    => 'Money Bouquet',
                'deskripsi'   => 'Buket uang rapi dengan 20 lembar uang untuk kejutan istimewa.',
                'harga'       => 250000,
                'stok'        => 5,
                'foto'        => null,
            ],

            // Bouquet Snack
            [
                'nama_produk' => 'Bouquet Snack Sweet Mix',
                'kategori'    => 'Bouquet Snack',
                'deskripsi'   => 'Buket camilan favorit aneka rasa yang cocok untuk hadiah santai.',
                'harga'       => 85000,
                'stok'        => 11,
                'foto'        => null,
            ],
        ];

        foreach ($dataProduk as $item) {
            Product::firstOrCreate(
                ['nama_produk' => $item['nama_produk']],
                $item
            );
        }
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Food;

class FoodSeeder extends Seeder
{
    public function run(): void
    {
        Food::create([
            'nama' => 'Ayam Geprek',
            'kategori' => 'Makanan',
            'harga' => 15000,
            'deskripsi' => 'Ayam crispy dengan sambal geprek pedas.',
            'gambar' => 'ayam-geprek.jpg',
            'status' => 'Tersedia',
        ]);

        Food::create([
            'nama' => 'Nasi Goreng Spesial',
            'kategori' => 'Makanan',
            'harga' => 18000,
            'deskripsi' => 'Nasi goreng spesial dengan telur dan sayuran.',
            'gambar' => 'nasi-goreng.jpg',
            'status' => 'Tersedia',
        ]);

        Food::create([
            'nama' => 'Mie Goreng',
            'kategori' => 'Makanan',
            'harga' => 15000,
            'deskripsi' => 'Mie goreng dengan sayuran dan udang.',
            'gambar' => 'mie-goreng.jpg',
            'status' => 'Tersedia',
        ]);

        Food::create([
            'nama' => 'Ayam Bakar',
            'kategori' => 'Makanan',
            'harga' => 22000,
            'deskripsi' => 'Ayam bakar dengan bumbu khas.',
            'gambar' => 'ayam-bakar.jpg',
            'status' => 'Tersedia',
        ]);

        Food::create([
            'nama' => 'Soto Ayam',
            'kategori' => 'Makanan',
            'harga' => 17000,
            'deskripsi' => 'Soto ayam dengan kuah gurih dan pelengkap.',
            'gambar' => 'soto-ayam.jpg',
            'status' => 'Tersedia',
        ]);

        Food::create([
            'nama' => 'Bakso Sapi',
            'kategori' => 'Makanan',
            'harga' => 18000,
            'deskripsi' => 'Bakso sapi dengan kuah gurih dan mie.',
            'gambar' => 'bakso.jpg',
            'status' => 'Tersedia',
        ]);

        Food::create([
            'nama' => 'Beef Burger',
            'kategori' => 'Burger',
            'harga' => 25000,
            'deskripsi' => 'Burger dengan daging sapi dan sayuran segar.',
            'gambar' => 'beef-burger.jpg',
            'status' => 'Tersedia',
        ]);

        Food::create([
            'nama' => 'Chicken Burger',
            'kategori' => 'Burger',
            'harga' => 22000,
            'deskripsi' => 'Burger ayam crispy dengan saus spesial.',
            'gambar' => 'chicken-burger.jpg',
            'status' => 'Tersedia',
        ]);

        Food::create([
            'nama' => 'Spaghetti Bolognese',
            'kategori' => 'Pasta',
            'harga' => 23000,
            'deskripsi' => 'Spaghetti dengan saus bolognese dan daging sapi.',
            'gambar' => 'spaghetti.jpg',
            'status' => 'Tersedia',
        ]);

        Food::create([
            'nama' => 'Kentang Goreng',
            'kategori' => 'Snack',
            'harga' => 12000,
            'deskripsi' => 'Kentang goreng renyah dengan saus pilihan.',
            'gambar' => 'kentang-goreng.jpg',
            'status' => 'Tersedia',
        ]);
    }
}
<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('menus')->insert([
            ['nama_menu' => 'Nasi Goreng', 'kategori' => 'Makanan', 'harga' => 25000],
            ['nama_menu' => 'Ayam Bakar', 'kategori' => 'Makanan', 'harga' => 35000],
            ['nama_menu' => 'Es Teh Manis', 'kategori' => 'Minuman', 'harga' => 5000],
            ['nama_menu' => 'Jus Jeruk', 'kategori' => 'Minuman', 'harga' => 12000],
            ['nama_menu' => 'Pisang Goreng', 'kategori' => 'Cemilan', 'harga' => 15000],
        ]);
    }
}
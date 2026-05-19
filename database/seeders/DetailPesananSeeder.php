<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DetailPesananSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('detail_pesanans')->insert([
            ['id_pesanan' => 1, 'id_menu' => 1, 'jumlah' => 1, 'subtotal' => 25000],
            ['id_pesanan' => 1, 'id_menu' => 3, 'jumlah' => 1, 'subtotal' => 5000],
            ['id_pesanan' => 2, 'id_menu' => 2, 'jumlah' => 1, 'subtotal' => 35000],
            ['id_pesanan' => 4, 'id_menu' => 2, 'jumlah' => 2, 'subtotal' => 70000],
            ['id_pesanan' => 5, 'id_menu' => 1, 'jumlah' => 1, 'subtotal' => 25000],
        ]);
    }
}
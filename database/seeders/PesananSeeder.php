<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PesananSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pesanans')->insert([
            ['id_pelanggan' => 1, 'id_meja' => 1, 'tanggal' => '2023-11-01', 'total_harga' => 30000],
            ['id_pelanggan' => 2, 'id_meja' => 3, 'tanggal' => '2023-11-01', 'total_harga' => 50000],
            ['id_pelanggan' => 3, 'id_meja' => 2, 'tanggal' => '2023-11-02', 'total_harga' => 15000],
            ['id_pelanggan' => 4, 'id_meja' => 5, 'tanggal' => '2023-11-02', 'total_harga' => 70000],
            ['id_pelanggan' => 5, 'id_meja' => 4, 'tanggal' => '2023-11-03', 'total_harga' => 25000],
        ]);
    }
}
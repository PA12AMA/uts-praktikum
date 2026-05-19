<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KursiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kursis')->insert([
            ['id_meja' => 1, 'nomor_kursi' => 101, 'kursi_panjang' => false],
            ['id_meja' => 1, 'nomor_kursi' => 102, 'kursi_panjang' => false],
            ['id_meja' => 3, 'nomor_kursi' => 301, 'kursi_panjang' => true],
            ['id_meja' => 5, 'nomor_kursi' => 501, 'kursi_panjang' => true],
            ['id_meja' => 2, 'nomor_kursi' => 201, 'kursi_panjang' => false],
        ]);
    }
}
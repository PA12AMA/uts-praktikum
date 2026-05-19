<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MejaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mejas')->insert([
            ['nomor_meja' => 1, 'kapasitas' => 2],
            ['nomor_meja' => 2, 'kapasitas' => 2],
            ['nomor_meja' => 3, 'kapasitas' => 4],
            ['nomor_meja' => 4, 'kapasitas' => 4],
            ['nomor_meja' => 5, 'kapasitas' => 8],
        ]);
    }
}
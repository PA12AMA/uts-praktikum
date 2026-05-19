<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pelanggans')->insert([
            ['nama' => 'Andi Wijaya', 'no_telp' => '081234567890'],
            ['nama' => 'Siti Aminah', 'no_telp' => '081298765432'],
            ['nama' => 'Budi Santoso', 'no_telp' => '081311223344'],
            ['nama' => 'Citra Lestari', 'no_telp' => '081355667788'],
            ['nama' => 'Dewi Sartika', 'no_telp' => '081244556677'],
        ]);
    }
}
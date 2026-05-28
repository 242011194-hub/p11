<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Penduduk;

class PendudukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Penduduk::create([
            'nik' => '1234567890',
            'nama' => 'Budi santoso',
            'jk' => 'l',
            'alamat' => 'Jl.jalan-jalan'
        ]);

        Penduduk::create([
            'nik' => '1234567891',
            'nama' => 'Rani santoso',
            'jk' => 'p',
            'alamat' => 'Jl.jalan-jalan'
        ]);
    }
}

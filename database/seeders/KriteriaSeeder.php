<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use Illuminate\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode' => 'C1', 'nama' => 'Layanan Dasar', 'jenis' => 'cost', 'bobot' => 25],
            ['kode' => 'C2', 'nama' => 'Sosial', 'jenis' => 'cost', 'bobot' => 15],
            ['kode' => 'C3', 'nama' => 'Ekonomi', 'jenis' => 'cost', 'bobot' => 20],
            ['kode' => 'C4', 'nama' => 'Lingkungan', 'jenis' => 'cost', 'bobot' => 10],
            ['kode' => 'C5', 'nama' => 'Aksesibilitas', 'jenis' => 'cost', 'bobot' => 15],
            ['kode' => 'C6', 'nama' => 'Tata Kelola Pemerintahan Desa', 'jenis' => 'cost', 'bobot' => 15],
        ];

        foreach ($data as $row) {
            Kriteria::updateOrCreate(['kode' => $row['kode']], $row);
        }
    }
}

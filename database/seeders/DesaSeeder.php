<?php

namespace Database\Seeders;

use App\Models\Desa;
use Illuminate\Database\Seeder;

class DesaSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(database_path('seeders/data/desa.json')), true);

        Desa::query()->delete();

        foreach ($data as $i => $row) {
            Desa::create([
                'kode' => 'A' . ($i + 1),
                'kecamatan' => $row['kecamatan'],
                'nama' => $row['nama'],
                'c1' => $row['c1'],
                'c2' => $row['c2'],
                'c3' => $row['c3'],
                'c4' => $row['c4'],
                'c5' => $row['c5'],
                'c6' => $row['c6'],
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use App\Models\Parameter;
use Illuminate\Database\Seeder;

class ParameterSeeder extends Seeder
{
    /**
     * Batas nilai indeks (%) per kriteria: [skor1 jika >, skor2 jika >=, skor3 jika >=, skor4 jika >=].
     * Skor 5 = nilai indeks paling rendah = paling perlu dibina.
     */
    private array $batas = [
        'C1' => [20.9, 19.7, 18.6, 17.2],
        'C2' => [10.5, 10.1, 9.4, 8.5],
        'C3' => [14.0, 12.1, 10.9, 9.4],
        'C4' => [8.2, 7.6, 6.9, 6.3],
        'C5' => [6.5, 6.0, 5.5, 5.0],
        'C6' => [9.8, 9.3, 8.8, 8.3],
    ];

    public function run(): void
    {
        Parameter::query()->delete();

        foreach ($this->batas as $kode => [$t1, $t2, $t3, $t4]) {
            $kriteria = Kriteria::where('kode', $kode)->first();
            if (! $kriteria) {
                continue;
            }

            $rows = [
                [1, $t1, null, '> ' . $this->f($t1)],
                [2, $t2, $t1, $this->f($t2) . ' – ' . $this->f($t1)],
                [3, $t3, round($t2 - 0.1, 1), $this->f($t3) . ' – ' . $this->f(round($t2 - 0.1, 1))],
                [4, $t4, round($t3 - 0.1, 1), $this->f($t4) . ' – ' . $this->f(round($t3 - 0.1, 1))],
                [5, null, $t4, '< ' . $this->f($t4)],
            ];

            foreach ($rows as [$skor, $min, $maks, $ket]) {
                Parameter::create([
                    'kriteria_id' => $kriteria->id,
                    'skor' => $skor,
                    'batas_min' => $min,
                    'batas_maks' => $maks,
                    'keterangan' => $ket,
                ]);
            }
        }
    }

    private function f(float $v): string
    {
        return str_replace('.', ',', number_format($v, 1, '.', ''));
    }
}

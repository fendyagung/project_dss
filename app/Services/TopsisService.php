<?php

namespace App\Services;

use App\Models\Desa;
use App\Models\Kriteria;
use Illuminate\Support\Collection;

class TopsisService
{
    /**
     * Hitung perangkingan desa menggunakan metode TOPSIS.
     *
     * @param  string  $mode  'indeks' (nilai asli c1..c6) atau 'skor' (skor parameter 1..5)
     */
    public function calculate(string $mode = 'indeks'): array
    {
        $mode = in_array($mode, ['indeks', 'skor'], true) ? $mode : 'indeks';

        $kriteriaList = Kriteria::with(['parameter' => fn ($q) => $q->orderBy('skor')])
            ->orderBy('kode')
            ->get();

        $desaList = Desa::orderBy('id')->get();

        $totalBobot = (float) $kriteriaList->sum('bobot');

        if ($kriteriaList->isEmpty() || $desaList->isEmpty()) {
            return [
                'mode' => $mode,
                'kriteria' => $kriteriaList,
                'totalBobot' => $totalBobot,
                'pembagi' => [],
                'idealPositif' => [],
                'idealNegatif' => [],
                'hasil' => collect(),
            ];
        }

        // Bobot ternormalisasi agar selalu berjumlah 1.0 meskipun totalBobot != 100
        $bobotNorm = [];
        foreach ($kriteriaList as $k) {
            $bobotNorm[$k->kode] = $totalBobot > 0 ? ((float) $k->bobot / $totalBobot) : 0.0;
        }

        // 1. Bentuk matriks keputusan (X) sekaligus simpan nilai indeks & skor parameter
        $rows = [];
        foreach ($desaList as $desa) {
            $nilaiAsli = [];
            $skorParam = [];
            $x = [];

            foreach ($kriteriaList as $k) {
                $col = strtolower($k->kode);
                $raw = isset($desa->{$col}) ? (float) $desa->{$col} : 0.0;
                $skor = $this->resolveSkor($raw, $k->parameter);

                $nilaiAsli[$k->kode] = $raw;
                $skorParam[$k->kode] = $skor;
                $x[$k->kode] = $mode === 'skor' ? (float) $skor : $raw;
            }

            $rows[] = [
                'desa' => $desa,
                'nilai_asli' => $nilaiAsli,
                'skor_parameter' => $skorParam,
                'x' => $x,
            ];
        }

        // 2. Hitung pembagi (akar jumlah kuadrat tiap kolom kriteria)
        $pembagi = [];
        foreach ($kriteriaList as $k) {
            $sumSq = 0.0;
            foreach ($rows as $row) {
                $val = $row['x'][$k->kode];
                $sumSq += $val * $val;
            }
            $pembagi[$k->kode] = sqrt($sumSq);
        }

        // 3. Normalisasi (R) dan Normalisasi Terbobot (Y)
        foreach ($rows as &$row) {
            $r = [];
            $y = [];
            foreach ($kriteriaList as $k) {
                $div = $pembagi[$k->kode];
                $rij = $div > 0 ? ($row['x'][$k->kode] / $div) : 0.0;
                $r[$k->kode] = $rij;
                $y[$k->kode] = $rij * $bobotNorm[$k->kode];
            }
            $row['r'] = $r;
            $row['y'] = $y;
        }
        unset($row);

        // 4. Tentukan Solusi Ideal Positif (A+) dan Solusi Ideal Negatif (A-)
        // Pada mode 'indeks', ikuti jenis kriteria ('cost' -> min ideal positif, 'benefit' -> max ideal positif).
        // Pada mode 'skor', skor 5 = paling perlu dibina sehingga selalu bertipe benefit (max ideal positif).
        $idealPositif = [];
        $idealNegatif = [];
        foreach ($kriteriaList as $k) {
            $colValues = array_map(fn ($row) => $row['y'][$k->kode], $rows);
            $maxVal = max($colValues);
            $minVal = min($colValues);

            $isBenefit = $mode === 'skor' || $k->jenis === 'benefit';
            $idealPositif[$k->kode] = $isBenefit ? $maxVal : $minVal;
            $idealNegatif[$k->kode] = $isBenefit ? $minVal : $maxVal;
        }

        // 5. Hitung jarak D+ & D- serta nilai preferensi Vi
        foreach ($rows as &$row) {
            $sumPlus = 0.0;
            $sumMinus = 0.0;

            foreach ($kriteriaList as $k) {
                $yVal = $row['y'][$k->kode];
                $diffPlus = $yVal - $idealPositif[$k->kode];
                $diffMinus = $yVal - $idealNegatif[$k->kode];

                $sumPlus += $diffPlus * $diffPlus;
                $sumMinus += $diffMinus * $diffMinus;
            }

            $dPlus = sqrt($sumPlus);
            $dMinus = sqrt($sumMinus);
            $denom = $dPlus + $dMinus;
            $preferensi = $denom > 0 ? ($dMinus / $denom) : 0.0;

            $row['d_plus'] = $dPlus;
            $row['d_minus'] = $dMinus;
            $row['preferensi'] = $preferensi;
        }
        unset($row);

        // 6. Urutkan dari preferensi tertinggi ke terendah dan tetapkan peringkat
        usort($rows, function (array $a, array $b) {
            $cmp = $b['preferensi'] <=> $a['preferensi'];
            if ($cmp !== 0) {
                return $cmp;
            }

            return strcmp($a['desa']->kode, $b['desa']->kode);
        });

        $hasil = collect($rows)->values()->map(function (array $row, int $idx) {
            $row['rank'] = $idx + 1;
            $row['kategori_prioritas'] = $this->prioritasLabel($row['preferensi']);

            return $row;
        });

        return [
            'mode' => $mode,
            'kriteria' => $kriteriaList->map(function (Kriteria $k) use ($bobotNorm) {
                $k->bobot_normal = $bobotNorm[$k->kode] ?? 0.0;

                return $k;
            }),
            'totalBobot' => $totalBobot,
            'pembagi' => $pembagi,
            'idealPositif' => $idealPositif,
            'idealNegatif' => $idealNegatif,
            'hasil' => $hasil,
        ];
    }

    /**
     * Petakan nilai indeks (%) ke skor parameter (1-5).
     */
    private function resolveSkor(float $nilai, Collection $parameters): int
    {
        if ($parameters->isEmpty()) {
            return 1;
        }

        // Cek rentang batas_min..batas_maks secara langsung terlebih dahulu
        foreach ($parameters as $param) {
            $min = $param->batas_min !== null ? (float) $param->batas_min : null;
            $maks = $param->batas_maks !== null ? (float) $param->batas_maks : null;

            if ($min !== null && $maks === null && $nilai > $min) {
                return (int) $param->skor;
            }
            if ($min !== null && $maks !== null && $nilai >= $min && $nilai <= $maks) {
                return (int) $param->skor;
            }
            if ($min === null && $maks !== null && $nilai < $maks) {
                return (int) $param->skor;
            }
        }

        // Tangani celah pembulatan 0.1 (mis. 19.65 antara 19.6 dan 19.7) berdasarkan batas_min menurun
        foreach ($parameters->sortBy('skor') as $param) {
            if ($param->batas_min !== null && $nilai >= (float) $param->batas_min) {
                return (int) $param->skor;
            }
        }

        return (int) $parameters->sortByDesc('skor')->first()->skor;
    }

    private function prioritasLabel(float $preferensi): array
    {
        if ($preferensi >= 0.60) {
            return ['label' => 'Prioritas Tinggi', 'badge' => 'danger'];
        }
        if ($preferensi >= 0.40) {
            return ['label' => 'Prioritas Sedang', 'badge' => 'warning'];
        }

        return ['label' => 'Prioritas Rendah', 'badge' => 'success'];
    }
}

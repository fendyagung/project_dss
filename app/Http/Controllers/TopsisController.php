<?php

namespace App\Http\Controllers;

use App\Services\TopsisService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TopsisController extends Controller
{
    public function index(Request $request, TopsisService $topsisService)
    {
        $mode = $request->query('mode', 'indeks');
        $kecamatan = trim((string) $request->query('kecamatan', ''));
        $q = trim((string) $request->query('q', ''));

        $data = $topsisService->calculate($mode);

        /** @var Collection $semuaHasil */
        $semuaHasil = $data['hasil'];

        $daftarKecamatan = $semuaHasil
            ->pluck('desa.kecamatan')
            ->unique()
            ->sort()
            ->values();

        $hasilTampil = $semuaHasil
            ->when($kecamatan !== '', fn (Collection $c) => $c->filter(
                fn (array $row) => $row['desa']->kecamatan === $kecamatan
            ))
            ->when($q !== '', function (Collection $c) use ($q) {
                $needle = mb_strtolower($q);

                return $c->filter(function (array $row) use ($needle) {
                    $desa = $row['desa'];

                    return str_contains(mb_strtolower($desa->nama), $needle)
                        || str_contains(mb_strtolower($desa->kode), $needle)
                        || str_contains(mb_strtolower($desa->kecamatan), $needle);
                });
            })
            ->values();

        if ($request->query('export') === 'csv') {
            return $this->exportCsv($hasilTampil, $data['kriteria'], $data['mode']);
        }

        $ringkasan = [
            'total_desa' => $semuaHasil->count(),
            'prioritas_tinggi' => $semuaHasil->filter(fn ($r) => $r['kategori_prioritas']['label'] === 'Prioritas Tinggi')->count(),
            'prioritas_sedang' => $semuaHasil->filter(fn ($r) => $r['kategori_prioritas']['label'] === 'Prioritas Sedang')->count(),
            'prioritas_rendah' => $semuaHasil->filter(fn ($r) => $r['kategori_prioritas']['label'] === 'Prioritas Rendah')->count(),
            'top_desa' => $semuaHasil->first(),
        ];

        return view('topsis.index', [
            'mode' => $data['mode'],
            'kriteria' => $data['kriteria'],
            'totalBobot' => $data['totalBobot'],
            'pembagi' => $data['pembagi'],
            'idealPositif' => $data['idealPositif'],
            'idealNegatif' => $data['idealNegatif'],
            'hasil' => $hasilTampil,
            'daftarKecamatan' => $daftarKecamatan,
            'kecamatan' => $kecamatan,
            'q' => $q,
            'ringkasan' => $ringkasan,
        ]);
    }

    private function exportCsv(Collection $hasil, Collection $kriteria, string $mode): StreamedResponse
    {
        $filename = 'ranking-topsis-desa-' . $mode . '-' . date('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($hasil, $kriteria, $mode) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar terbaca rapi di Excel
            fwrite($out, "\xEF\xBB\xBF");

            $header = ['Peringkat', 'Kode', 'Kecamatan', 'Desa'];
            foreach ($kriteria as $k) {
                $header[] = $k->kode . ($mode === 'skor' ? ' (Skor)' : ' (%)');
            }
            $header = array_merge($header, ['D+', 'D-', 'Preferensi (Vi)', 'Kategori Prioritas']);
            fputcsv($out, $header);

            foreach ($hasil as $row) {
                $desa = $row['desa'];
                $line = [$row['rank'], $desa->kode, $desa->kecamatan, $desa->nama];
                foreach ($kriteria as $k) {
                    $line[] = $mode === 'skor'
                        ? $row['skor_parameter'][$k->kode]
                        : number_format($row['nilai_asli'][$k->kode], 2, '.', '');
                }
                $line[] = number_format($row['d_plus'], 6, '.', '');
                $line[] = number_format($row['d_minus'], 6, '.', '');
                $line[] = number_format($row['preferensi'], 6, '.', '');
                $line[] = $row['kategori_prioritas']['label'];
                fputcsv($out, $line);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}

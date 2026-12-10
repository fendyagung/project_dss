@extends('layouts.app')
@section('title', 'Perhitungan & Ranking TOPSIS')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="mb-0">Perhitungan &amp; Ranking DSS (Metode TOPSIS)</h4>
        <div class="text-muted small">
            @if ($mode === 'skor')
                Basis perhitungan: <strong>Skor Parameter (1–5)</strong> — Skor 5 berarti indeks paling rendah / paling perlu dibina (Benefit terhadap prioritas).
            @else
                Basis perhitungan: <strong>Nilai Indeks Asli (%)</strong> — Mengikuti jenis kriteria pada Data Kriteria (Cost: indeks rendah = lebih prioritas).
            @endif
        </div>
    </div>
    <a href="{{ route('topsis.index', array_merge(request()->query(), ['export' => 'csv'])) }}"
       class="btn btn-outline-success">
        Export CSV
    </a>
</div>

@if (round($totalBobot, 2) != 100)
    <div class="alert alert-warning">
        Total bobot kriteria saat ini <strong>{{ rtrim(rtrim(number_format($totalBobot, 2, '.', ''), '0'), '.') }}%</strong> (bukan 100%).
        Sistem otomatis menormalisasi bobot agar jumlahnya tetap 1,00 pada perhitungan TOPSIS.
    </div>
@endif

@if ($ringkasan['total_desa'] === 0 || $kriteria->isEmpty())
    <div class="alert alert-info mb-0">
        Data kriteria atau data desa masih kosong. Silakan lengkapi data terlebih dahulu untuk melihat perhitungan TOPSIS.
    </div>
@else
    {{-- Kartu Ringkasan --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Prioritas #1 (Paling Perlu Dibina)</div>
                    @if ($ringkasan['top_desa'])
                        <div class="fs-5 fw-bold mt-1">
                            {{ $ringkasan['top_desa']['desa']->nama }}
                        </div>
                        <div class="small text-muted">
                            {{ $ringkasan['top_desa']['desa']->kode }} &middot; Kec. {{ $ringkasan['top_desa']['desa']->kecamatan }}
                            &middot; V = <strong>{{ number_format($ringkasan['top_desa']['preferensi'], 4, ',', '') }}</strong>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-6 col-md-2">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Desa</div>
                    <div class="fs-4 fw-bold mt-1">{{ $ringkasan['total_desa'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-2">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Prioritas Tinggi</div>
                    <div class="fs-4 fw-bold text-danger mt-1">{{ $ringkasan['prioritas_tinggi'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-2">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Prioritas Sedang</div>
                    <div class="fs-4 fw-bold text-warning mt-1">{{ $ringkasan['prioritas_sedang'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-2">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Prioritas Rendah</div>
                    <div class="fs-4 fw-bold text-success mt-1">{{ $ringkasan['prioritas_rendah'] }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Pilihan Mode --}}
    <form method="GET" action="{{ route('topsis.index') }}" class="card card-body border-0 shadow-sm mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Basis Matriks Keputusan</label>
                <select name="mode" class="form-select">
                    <option value="indeks" @selected($mode === 'indeks')>Nilai Indeks Asli (%)</option>
                    <option value="skor" @selected($mode === 'skor')>Skor Parameter (1–5)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Filter Kecamatan</label>
                <select name="kecamatan" class="form-select">
                    <option value="">-- Semua Kecamatan --</option>
                    @foreach ($daftarKecamatan as $kec)
                        <option value="{{ $kec }}" @selected($kecamatan === $kec)>{{ $kec }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small mb-1">Cari Desa / Kode</label>
                <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Nama desa, kode, atau kecamatan...">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary w-100">Terapkan</button>
                <a href="{{ route('topsis.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    {{-- Navigasi Tab Tahapan TOPSIS --}}
    <ul class="nav nav-tabs mb-3" id="topsisTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="ranking-tab" data-bs-toggle="tab" data-bs-target="#tab-ranking" type="button" role="tab">
                1. Hasil &amp; Ranking ({{ $hasil->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="matriks-tab" data-bs-toggle="tab" data-bs-target="#tab-matriks" type="button" role="tab">
                2. Matriks Keputusan (X)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="normalisasi-tab" data-bs-toggle="tab" data-bs-target="#tab-normalisasi" type="button" role="tab">
                3. Normalisasi (R) &amp; Terbobot (Y)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="ideal-tab" data-bs-toggle="tab" data-bs-target="#tab-ideal" type="button" role="tab">
                4. Solusi Ideal (A+ / A-) &amp; Bobot
            </button>
        </li>
    </ul>

    <div class="tab-content" id="topsisTabsContent">
        {{-- TAB 1: HASIL & RANKING --}}
        <div class="tab-pane fade show active" id="tab-ranking" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-sm mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">Rank</th>
                                <th>Kode</th>
                                <th>Kecamatan</th>
                                <th>Desa</th>
                                <th class="text-end">D+</th>
                                <th class="text-end">D-</th>
                                <th class="text-end">Preferensi (V<sub>i</sub>)</th>
                                <th class="text-center">Prioritas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($hasil as $row)
                                @php $desa = $row['desa']; @endphp
                                <tr>
                                    <td class="text-center fw-bold">
                                        @if ($row['rank'] <= 3)
                                            <span class="badge text-bg-dark">#{{ $row['rank'] }}</span>
                                        @else
                                            #{{ $row['rank'] }}
                                        @endif
                                    </td>
                                    <td>{{ $desa->kode }}</td>
                                    <td>{{ $desa->kecamatan }}</td>
                                    <td class="fw-semibold">{{ $desa->nama }}</td>
                                    <td class="text-end">{{ number_format($row['d_plus'], 5, ',', '') }}</td>
                                    <td class="text-end">{{ number_format($row['d_minus'], 5, ',', '') }}</td>
                                    <td class="text-end fw-bold">{{ number_format($row['preferensi'], 5, ',', '') }}</td>
                                    <td class="text-center">
                                        <span class="badge text-bg-{{ $row['kategori_prioritas']['badge'] }}">
                                            {{ $row['kategori_prioritas']['label'] }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Tidak ada desa yang sesuai filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <p class="text-muted small mt-2">
                Peringkat dihitung secara global terhadap seluruh {{ $ringkasan['total_desa'] }} desa.
                Nilai preferensi V<sub>i</sub> = D<sup>-</sup> / (D<sup>+</sup> + D<sup>-</sup>) mendekati 1 menandakan desa paling prioritas untuk dibina.
            </p>
        </div>

        {{-- TAB 2: MATRIKS KEPUTUSAN (X) --}}
        <div class="tab-pane fade" id="tab-matriks" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-striped table-sm mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Rank</th>
                                <th>Kode</th>
                                <th>Desa</th>
                                @foreach ($kriteria as $k)
                                    <th class="text-end">{{ $k->kode }} <span class="text-muted fw-normal">({{ $k->nama }})</span></th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($hasil as $row)
                                <tr>
                                    <td>#{{ $row['rank'] }}</td>
                                    <td>{{ $row['desa']->kode }}</td>
                                    <td>{{ $row['desa']->nama }}</td>
                                    @foreach ($kriteria as $k)
                                        <td class="text-end text-nowrap">
                                            @if ($mode === 'skor')
                                                <strong>{{ $row['skor_parameter'][$k->kode] }}</strong>
                                                <span class="text-muted small">({{ number_format($row['nilai_asli'][$k->kode], 2, ',', '') }}%)</span>
                                            @else
                                                {{ number_format($row['nilai_asli'][$k->kode], 2, ',', '') }}
                                                <span class="badge text-bg-light border text-dark">S{{ $row['skor_parameter'][$k->kode] }}</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ 3 + $kriteria->count() }}" class="text-center text-muted py-4">Tidak ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- TAB 3: MATRIKS NORMALISASI (R) & TERBOBOT (Y) --}}
        <div class="tab-pane fade" id="tab-normalisasi" role="tabpanel">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">Matriks Normalisasi (R<sub>ij</sub> = x<sub>ij</sub> / &radic;&Sigma;x<sub>ij</sub><sup>2</sup>)</div>
                <div class="table-responsive">
                    <table class="table table-striped table-sm mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Desa</th>
                                @foreach ($kriteria as $k)
                                    <th class="text-end">{{ $k->kode }} (R)</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($hasil as $row)
                                <tr>
                                    <td>{{ $row['desa']->kode }}</td>
                                    <td>{{ $row['desa']->nama }}</td>
                                    @foreach ($kriteria as $k)
                                        <td class="text-end">{{ number_format($row['r'][$k->kode], 5, ',', '') }}</td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ 2 + $kriteria->count() }}" class="text-center text-muted py-4">Tidak ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Matriks Normalisasi Terbobot (Y<sub>ij</sub> = w<sub>j</sub> &times; R<sub>ij</sub>)</div>
                <div class="table-responsive">
                    <table class="table table-striped table-sm mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Desa</th>
                                @foreach ($kriteria as $k)
                                    <th class="text-end">{{ $k->kode }} (Y)</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($hasil as $row)
                                <tr>
                                    <td>{{ $row['desa']->kode }}</td>
                                    <td>{{ $row['desa']->nama }}</td>
                                    @foreach ($kriteria as $k)
                                        <td class="text-end">{{ number_format($row['y'][$k->kode], 5, ',', '') }}</td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ 2 + $kriteria->count() }}" class="text-center text-muted py-4">Tidak ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- TAB 4: SOLUSI IDEAL & BOBOT --}}
        <div class="tab-pane fade" id="tab-ideal" role="tabpanel">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">Parameter Kriteria, Pembagi &amp; Solusi Ideal</div>
                <div class="table-responsive">
                    <table class="table table-striped table-sm mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Nama Kriteria</th>
                                <th>Jenis</th>
                                <th class="text-end">Bobot (%)</th>
                                <th class="text-end">Bobot Normal (w<sub>j</sub>)</th>
                                <th class="text-end">Pembagi (&radic;&Sigma;x<sup>2</sup>)</th>
                                <th class="text-end">Ideal Positif (A<sup>+</sup>)</th>
                                <th class="text-end">Ideal Negatif (A<sup>-</sup>)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kriteria as $k)
                                <tr>
                                    <td>{{ $k->kode }}</td>
                                    <td>{{ $k->nama }}</td>
                                    <td>
                                        @if ($mode === 'skor')
                                            <span class="badge text-bg-info">Benefit (Skor 1–5)</span>
                                        @else
                                            <span class="badge text-bg-secondary">{{ ucfirst($k->jenis) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end">{{ rtrim(rtrim(number_format($k->bobot, 2, '.', ''), '0'), '.') }}</td>
                                    <td class="text-end">{{ number_format($k->bobot_normal, 4, ',', '') }}</td>
                                    <td class="text-end">{{ number_format($pembagi[$k->kode] ?? 0, 5, ',', '') }}</td>
                                    <td class="text-end fw-semibold text-success">{{ number_format($idealPositif[$k->kode] ?? 0, 5, ',', '') }}</td>
                                    <td class="text-end fw-semibold text-danger">{{ number_format($idealNegatif[$k->kode] ?? 0, 5, ',', '') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body small text-muted">
                    <strong>Ringkasan Tahapan TOPSIS:</strong>
                    <ol class="mb-0 mt-1">
                        <li>Menentukan matriks keputusan <em>X</em> dari seluruh {{ $ringkasan['total_desa'] }} desa.</li>
                        <li>Menghitung pembagi dan matriks ternormalisasi <em>R<sub>ij</sub> = x<sub>ij</sub> / &radic;&Sigma;x<sub>ij</sub><sup>2</sup></em>.</li>
                        <li>Menghitung matriks ternormalisasi terbobot <em>Y<sub>ij</sub> = w<sub>j</sub> &times; R<sub>ij</sub></em>.</li>
                        <li>Menentukan solusi ideal positif (<em>A<sup>+</sup></em>) dan negatif (<em>A<sup>-</sup></em>) sesuai jenis kriteria.</li>
                        <li>Menghitung jarak Euclidean <em>D<sub>i</sub><sup>+</sup></em> dan <em>D<sub>i</sub><sup>-</sup></em> untuk setiap desa.</li>
                        <li>Menghitung nilai preferensi <em>V<sub>i</sub> = D<sub>i</sub><sup>-</sup> / (D<sub>i</sub><sup>+</sup> + D<sub>i</sub><sup>-</sup>)</em> lalu mengurutkan dari nilai terbesar (Rank #1).</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

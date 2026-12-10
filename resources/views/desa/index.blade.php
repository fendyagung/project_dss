@extends('layouts.app')
@section('title', 'Data Desa')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Desa (Alternatif)</h4>
    <a href="{{ route('desa.create') }}" class="btn btn-primary">+ Tambah Desa</a>
</div>

<form method="GET" action="{{ route('desa.index') }}" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari nama desa atau kecamatan">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-secondary">Cari</button>
        <a href="{{ route('desa.index') }}" class="btn btn-link">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-sm mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Kecamatan</th>
                    <th>Desa</th>
                    <th class="text-end">C1</th>
                    <th class="text-end">C2</th>
                    <th class="text-end">C3</th>
                    <th class="text-end">C4</th>
                    <th class="text-end">C5</th>
                    <th class="text-end">C6</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($desa as $d)
                    <tr>
                        <td>{{ $d->kode }}</td>
                        <td>{{ $d->kecamatan }}</td>
                        <td>{{ $d->nama }}</td>
                        <td class="text-end">{{ number_format($d->c1, 2, ',', '') }}</td>
                        <td class="text-end">{{ number_format($d->c2, 2, ',', '') }}</td>
                        <td class="text-end">{{ number_format($d->c3, 2, ',', '') }}</td>
                        <td class="text-end">{{ number_format($d->c4, 2, ',', '') }}</td>
                        <td class="text-end">{{ number_format($d->c5, 2, ',', '') }}</td>
                        <td class="text-end">{{ number_format($d->c6, 2, ',', '') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('desa.edit', $d) }}" class="btn btn-sm btn-warning">Ubah</a>
                            <form action="{{ route('desa.destroy', $d) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus data desa ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="text-center text-muted">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-3">
    <div class="text-muted small">Menampilkan {{ $desa->count() }} dari {{ $desa->total() }} desa</div>
    <div>{{ $desa->links('pagination::bootstrap-5') }}</div>
</div>
<p class="text-muted small mt-2">C1 Layanan Dasar, C2 Sosial, C3 Ekonomi, C4 Lingkungan, C5 Aksesibilitas, C6 Tata Kelola (nilai indeks dalam %).</p>
@endsection

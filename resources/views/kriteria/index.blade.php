@extends('layouts.app')
@section('title', 'Data Kriteria')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Kriteria</h4>
    <a href="{{ route('kriteria.create') }}" class="btn btn-primary">+ Tambah Kriteria</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Kriteria</th>
                    <th>Jenis</th>
                    <th class="text-end">Bobot (%)</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kriteria as $k)
                    <tr>
                        <td>{{ $k->kode }}</td>
                        <td>{{ $k->nama }}</td>
                        <td><span class="badge text-bg-secondary">{{ ucfirst($k->jenis) }}</span></td>
                        <td class="text-end">{{ rtrim(rtrim(number_format($k->bobot, 2, '.', ''), '0'), '.') }}</td>
                        <td class="text-end">
                            <a href="{{ route('kriteria.edit', $k) }}" class="btn btn-sm btn-warning">Ubah</a>
                            <form action="{{ route('kriteria.destroy', $k) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus kriteria ini beserta parameternya?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="3" class="text-end">Total bobot</td>
                    <td class="text-end {{ round($totalBobot, 2) == 100 ? 'text-success' : 'text-danger' }}">
                        {{ rtrim(rtrim(number_format($totalBobot, 2, '.', ''), '0'), '.') }}
                    </td>
                    <td class="text-end small {{ round($totalBobot, 2) == 100 ? 'text-success' : 'text-danger' }}">
                        {{ round($totalBobot, 2) == 100 ? 'OK' : 'Harus 100%' }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Data Parameter')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Parameter (Skor 1-5)</h4>
    <a href="{{ route('parameter.create') }}" class="btn btn-primary">+ Tambah Parameter</a>
</div>
<p class="text-muted small">Skor 5 = nilai indeks paling rendah = paling perlu dibina.</p>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kriteria</th>
                    <th>Skor</th>
                    <th>Rentang Nilai Indeks (%)</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($parameter as $p)
                    <tr>
                        <td>{{ $p->kriteria->kode }} - {{ $p->kriteria->nama }}</td>
                        <td>{{ $p->skor }}</td>
                        <td>{{ $p->keterangan }}</td>
                        <td class="text-end">
                            <a href="{{ route('parameter.edit', $p) }}" class="btn btn-sm btn-warning">Ubah</a>
                            <form action="{{ route('parameter.destroy', $p) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus parameter ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

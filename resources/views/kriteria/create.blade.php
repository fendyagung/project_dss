@extends('layouts.app')
@section('title', 'Tambah Kriteria')
@section('content')
<h4 class="mb-3">Tambah Kriteria</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('kriteria.store') }}" method="POST">
        @csrf
        @include('kriteria._form')
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection

@extends('layouts.app')
@section('title', 'Tambah Desa')
@section('content')
<h4 class="mb-3">Tambah Desa</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('desa.store') }}" method="POST">
        @csrf
        @include('desa._form')
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('desa.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection

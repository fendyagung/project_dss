@extends('layouts.app')
@section('title', 'Tambah Parameter')
@section('content')
<h4 class="mb-3">Tambah Parameter</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('parameter.store') }}" method="POST">
        @csrf
        @include('parameter._form')
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('parameter.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection

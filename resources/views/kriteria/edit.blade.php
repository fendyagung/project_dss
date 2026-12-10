@extends('layouts.app')
@section('title', 'Ubah Kriteria')
@section('content')
<h4 class="mb-3">Ubah Kriteria</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('kriteria.update', $kriteria) }}" method="POST">
        @csrf
        @method('PUT')
        @include('kriteria._form')
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection

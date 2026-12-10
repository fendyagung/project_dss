@extends('layouts.app')
@section('title', 'Ubah Desa')
@section('content')
<h4 class="mb-3">Ubah Desa</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('desa.update', $desa) }}" method="POST">
        @csrf
        @method('PUT')
        @include('desa._form')
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('desa.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection

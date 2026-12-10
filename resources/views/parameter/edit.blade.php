@extends('layouts.app')
@section('title', 'Ubah Parameter')
@section('content')
<h4 class="mb-3">Ubah Parameter</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('parameter.update', $parameter) }}" method="POST">
        @csrf
        @method('PUT')
        @include('parameter._form')
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('parameter.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection

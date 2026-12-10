<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'DSS Prioritas Desa') - DSS Manggarai Timur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-md navbar-dark" style="background:#5B1A2B">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">DSS Prioritas Desa</a>
        <div class="navbar-nav">
            <a class="nav-link {{ request()->routeIs('kriteria.*') ? 'active' : '' }}" href="{{ route('kriteria.index') }}">Kriteria</a>
            <a class="nav-link {{ request()->routeIs('parameter.*') ? 'active' : '' }}" href="{{ route('parameter.index') }}">Parameter</a>
            <a class="nav-link {{ request()->routeIs('desa.*') ? 'active' : '' }}" href="{{ route('desa.index') }}">Desa</a>
            <a class="nav-link {{ request()->routeIs('topsis.*') ? 'active' : '' }}" href="{{ route('topsis.index') }}">Perhitungan TOPSIS</a>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

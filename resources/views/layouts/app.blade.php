<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineManage — Sistem Manajemen Bioskop & Film</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f6f9;
        }
        .navbar-cinema {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }
        .card {
            border: none;
            border-radius: 12px;
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #edf2f7;
            border-radius: 12px 12px 0 0 !important;
        }
        .table thead th {
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background-color: #1e293b;
            color: #ffffff;
            border: none;
        }
        .table-hover tbody tr:hover {
            background-color: #f8fafc;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-cinema shadow-sm mb-4 py-3">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('film.index') }}">
                <i class="bi bi-film text-warning fs-4"></i>
                <span>Cine<span class="text-warning">Manage</span></span>
            </a>
            <div class="navbar-nav ms-auto gap-2">
                <a class="nav-link {{ request()->routeIs('bioskop.*') ? 'active fw-semibold text-warning' : '' }}" href="{{ route('bioskop.index') }}">
                    <i class="bi bi-building me-1"></i> Data Bioskop
                </a>
                <a class="nav-link {{ request()->routeIs('film.*') ? 'active fw-semibold text-warning' : '' }}" href="{{ route('film.index') }}">
                    <i class="bi bi-ticket-perforated me-1"></i> Jadwal Film
                </a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger shadow-sm rounded-3">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
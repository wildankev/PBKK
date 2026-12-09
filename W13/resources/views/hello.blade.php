<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hello Bro - Laravel PBKK C</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #fff1f2 0%, #f8fafc 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .hello-card {
            width: 100%;
            max-width: 640px;
            border: 1px solid #fecdd3;
            border-radius: 1.25rem;
            box-shadow: 0 1rem 2.5rem rgba(244, 63, 94, .1);
            background: #ffffff;
        }
        .badge-laravel {
            background-color: #ffe4e6;
            color: #e11d48;
            font-weight: 700;
            letter-spacing: .06rem;
        }
        .btn-laravel {
            background-color: #ef4444;
            color: #fff;
            border: none;
        }
        .btn-laravel:hover {
            background-color: #dc2626;
            color: #fff;
        }
    </style>
</head>
<body>
<div class="card hello-card p-4 p-md-5 m-3">
    <div class="card-body">
        <span class="badge badge-laravel rounded-pill px-3 py-2 mb-3">LARAVEL BLADE VIEW - PBKK C 2026</span>
        <h1 class="display-5 fw-bold text-dark mb-2">Hello Bro, {{ $nama }}!</h1>
        <p class="text-muted mb-4">
            Halaman ini dirender menggunakan <strong>Blade Template Engine</strong> pada kerangka kerja Laravel melalui parameter rute dinamis <code>/hello/{nama?}</code>.
        </p>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="p-3 rounded bg-light border">
                    <div class="small text-muted">Kelas</div>
                    <div class="fw-bold">PBKK C - 2026</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded bg-light border">
                    <div class="small text-muted">Laravel Version</div>
                    <div class="fw-bold">v{{ app()->version() }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded bg-light border">
                    <div class="small text-muted">PHP Version</div>
                    <div class="fw-bold">{{ PHP_VERSION }}</div>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ url('/') }}" class="btn btn-laravel px-3">
                <i class="bi bi-terminal me-1"></i> Plain Route (/)
            </a>
            <a href="{{ url('/welcome') }}" class="btn btn-outline-danger px-3">
                <i class="bi bi-stars me-1"></i> Laravel Welcome
            </a>
            <a href="{{ url('/hello/Kevin') }}" class="btn btn-outline-dark px-3">
                <i class="bi bi-person-badge me-1"></i> Dynamic Route (/hello/Kevin)
            </a>
        </div>
    </div>
</div>
</body>
</html>

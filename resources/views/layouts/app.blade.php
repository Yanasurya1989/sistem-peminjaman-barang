<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Sistem Peminjaman Labkom') }}</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    {{-- icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    {{-- Custom Style (Nuansa BRI) --}}
    <style>
        body {
            background-color: #f5f7fa;
            font-family: 'Nunito', sans-serif;
        }

        .navbar {
            background-color: #0033a0;
            /* BRI Blue */
        }

        .navbar-brand img {
            height: 35px;
            margin-right: 10px;
        }

        .navbar-brand,
        .nav-link,
        .nav-link:hover {
            color: #fff !important;
        }

        .btn-primary {
            background-color: #0033a0;
            border-color: #0033a0;
        }

        .btn-primary:hover {
            background-color: #00257a;
            border-color: #00257a;
        }

        .btn-warning {
            background-color: #f58220;
            border: none;
        }

        .btn-warning:hover {
            background-color: #d96e18;
        }

        footer {
            background-color: #0033a0;
            color: #fff;
            text-align: center;
            padding: 10px 0;
            margin-top: 40px;
        }
    </style>
</head>

<body style="background: linear-gradient(to bottom right, #ffffff, #f7fff7, #fffaf0);">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ url('/') }}">
                {{-- <img src="data:image/png;base64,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"
                alt="BRI Logo"> --}}
                Labkom
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="{{ url('/') }}" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="{{ route('loans.index') }}" class="nav-link">Daftar Peminjaman</a>
                    </li>
                    <li class="nav-item"><a href="{{ route('loans.create') }}" class="nav-link">Tambah Peminjaman</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Content --}}
    <main class="py-4">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer>
        <small>&copy; {{ date('Y') }} Sistem Peminjaman Barang Labkom</small>
    </footer>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

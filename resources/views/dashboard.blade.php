@extends('layouts.app')

@section('content')
    <style>
        /* ====== Tema QORDOVA ====== */
        body {
            background: linear-gradient(135deg, #ffffff, #f9f9f9);
            font-family: 'Poppins', sans-serif;
        }

        .dashboard-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .dashboard-header img {
            height: 90px;
            margin-bottom: 10px;
        }

        .dashboard-header h2 {
            color: #00796B;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .dashboard-header p {
            color: #333;
            font-size: 15px;
        }

        .menu-card {
            border: none;
            border-radius: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            background-color: #fff;
        }

        .menu-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
        }

        .menu-icon {
            font-size: 55px;
            transition: transform 0.3s ease;
        }

        .menu-card:hover .menu-icon {
            transform: scale(1.15);
        }

        .menu-card .btn {
            border-radius: 8px;
            font-weight: 600;
            color: #fff;
        }

        /* Warna tema */
        .menu-green {
            border-top: 6px solid #00796B;
        }

        .menu-orange {
            border-top: 6px solid #F47C20;
        }

        .menu-dark {
            border-top: 6px solid #333;
        }

        .btn-green {
            background-color: #00796B;
        }

        .btn-green:hover {
            background-color: #005f52;
        }

        .btn-orange {
            background-color: #F47C20;
        }

        .btn-orange:hover {
            background-color: #d96814;
        }

        .btn-dark {
            background-color: #333;
        }

        .btn-dark:hover {
            background-color: #111;
        }

        /* Text colors */
        h5 {
            color: #333;
        }

        p.text-muted {
            color: #666 !important;
        }
    </style>

    <div class="container py-5">

        {{-- Header --}}
        <div class="dashboard-header">
            <img src="https://hrd.sitqordova.id/themes/classic/assets/img/logo.png" alt="Logo Qordova">
            <h2>Sistem Peminjaman Barang Labkom</h2>
            <p>Kelola peminjaman, kategori, dan inventaris barang Qordova dengan efisien.</p>
        </div>

        {{-- Menu Cards --}}
        <div class="row justify-content-center g-4">

            {{-- Peminjaman Barang --}}
            <div class="col-md-4">
                <div class="card menu-card menu-green text-center">
                    <div class="card-body py-5">
                        <i class="bi bi-journal-check text-success menu-icon"></i>
                        <h5 class="fw-bold mt-3">Peminjaman Barang</h5>
                        <p class="text-muted">Kelola data peminjaman barang laboratorium.</p>
                        <a href="{{ route('loans.index') }}" class="btn btn-green px-4">Masuk</a>
                    </div>
                </div>
            </div>

            {{-- Kategori Barang --}}
            <div class="col-md-4">
                <div class="card menu-card menu-orange text-center">
                    <div class="card-body py-5">
                        <i class="bi bi-tags-fill text-warning menu-icon"></i>
                        <h5 class="fw-bold mt-3">Kategori Barang</h5>
                        <p class="text-muted">Atur kategori barang seperti Komputer, Jaringan, dll.</p>
                        <a href="{{ route('categories.index') }}" class="btn btn-orange px-4">Masuk</a>
                    </div>
                </div>
            </div>

            {{-- Data Barang --}}
            <div class="col-md-4">
                <div class="card menu-card menu-dark text-center">
                    <div class="card-body py-5">
                        <i class="bi bi-pc-display text-dark menu-icon"></i>
                        <h5 class="fw-bold mt-3">Data Barang</h5>
                        <p class="text-muted">Lihat dan kelola data inventaris laboratorium.</p>
                        <a href="{{ route('items.index') }}" class="btn btn-dark px-4">Masuk</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

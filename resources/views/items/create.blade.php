@extends('layouts.app')

@section('content')
    <style>
        .form-container {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            padding: 40px;
            max-width: 700px;
            margin: 40px auto;
        }

        .form-title {
            color: #00796B;
            font-weight: 700;
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            font-weight: 600;
            color: #333;
        }

        .btn-success {
            background-color: #00796B;
            border: none;
        }

        .btn-success:hover {
            background-color: #005f52;
        }

        .btn-secondary {
            background-color: #F47C20;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #d96814;
        }
    </style>

    <div class="container py-4">
        <div class="form-container">
            <h3 class="form-title"><i class="bi bi-pc-display"></i> Tambah Barang</h3>

            {{-- Pesan sukses / error --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan!</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('items.store') }}" method="POST">
                @csrf

                {{-- Kategori --}}
                <div class="mb-3">
                    <label for="category_id" class="form-label">Kategori Barang</label>
                    <select name="category_id" id="category_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Kode Barang --}}
                <div class="mb-3">
                    <label for="kode_barang" class="form-label">Kode Barang</label>
                    <input type="text" name="kode_barang" class="form-control" placeholder="Contoh: PC001" required>
                </div>

                {{-- Nama Barang --}}
                <div class="mb-3">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Komputer Dell"
                        required>
                </div>

                {{-- Deskripsi --}}
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Keterangan tambahan..."></textarea>
                </div>

                {{-- Tombol Aksi --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('items.index') }}" class="btn btn-secondary px-4">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

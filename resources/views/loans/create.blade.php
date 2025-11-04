@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h3 class="fw-bold text-success mb-3">Tambah Data Peminjaman</h3>

        <div class="mb-3">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>


        <form action="{{ route('loans.store') }}" method="POST">
            @csrf

            {{-- Nama Peminjam --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Nama Peminjam</label>
                <input type="text" name="nama_peminjam" class="form-control" required>
            </div>

            {{-- Tanggal Pinjam --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" class="form-control" required>
            </div>

            {{-- Kategori Barang --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Kategori Barang</label>
                <select name="category_id" id="category_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Barang (muncul setelah kategori dipilih) --}}
            <div class="mb-3" id="item-container" style="display: none;">
                <label class="form-label fw-bold">Nama Barang</label>
                <select name="item_id" id="item_id" class="form-select" required>
                    <option value="">-- Pilih Barang --</option>
                </select>
            </div>

            {{-- Tombol Simpan --}}
            <button type="submit" class="btn btn-success px-4" style="background-color:#00796b;">Simpan</button>
        </form>
    </div>

    <script>
        const categorySelect = document.getElementById('category_id');
        const itemContainer = document.getElementById('item-container');
        const itemSelect = document.getElementById('item_id');

        categorySelect.addEventListener('change', async function() {
            const categoryId = this.value;

            // reset dropdown
            itemSelect.innerHTML = '<option value="">-- Pilih Barang --</option>';

            if (!categoryId) {
                itemContainer.style.display = 'none';
                return;
            }

            // tampilkan sementara loading
            itemSelect.innerHTML = '<option value="">Memuat data...</option>';

            try {
                const response = await fetch(`/items-by-category/${categoryId}`);
                const data = await response.json();

                // tampilkan kontainer
                itemContainer.style.display = 'block';

                // isi dropdown item
                if (data.length > 0) {
                    itemSelect.innerHTML = '<option value="">-- Pilih Barang --</option>';
                    data.forEach(item => {
                        itemSelect.innerHTML +=
                            `<option value="${item.id}">${item.nama_barang}</option>`;
                    });
                } else {
                    itemSelect.innerHTML = '<option value="">(Tidak ada barang pada kategori ini)</option>';
                }
            } catch (error) {
                console.error(error);
                itemSelect.innerHTML = '<option value="">Gagal memuat data</option>';
            }
        });
    </script>
@endsection

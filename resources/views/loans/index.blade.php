@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h3>Daftar Peminjaman Barang Labkom</h3>
        <a href="{{ route('loans.create') }}" class="btn btn-success mb-3">+ Tambah Peminjaman</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-striped mt-4">
            <thead>
                <tr>
                    <th>Nama Peminjam</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($loans as $loan)
                    <tr>
                        <td>{{ $loan->nama_peminjam }}</td>
                        <td>{{ $loan->kode_barang }}</td>
                        <td>{{ $loan->nama_barang }}</td>
                        <td>{{ $loan->tanggal_pinjam }}</td>
                        <td>
                            {{ $loan->tanggal_kembali ? \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d-m-Y') : 'Belum dikembalikan' }}
                        </td>
                        <td>
                            @if ($loan->item && $loan->item->is_available)
                                <span class="badge bg-success">Sudah dikembalikan</span>
                            @else
                                <span class="badge bg-warning text-dark">Masih dipinjam</span>
                            @endif
                        </td>
                        <td>
                            @if ($isAdmin)
                                {{-- Tombol khusus admin --}}
                                @if (!$loan->tanggal_kembali)
                                    <form action="{{ route('loans.return', $loan->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-success"
                                            onclick="return confirm('Tandai barang ini sudah dikembalikan?')">
                                            <i class="bi bi-arrow-return-left"></i> Kembalikan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">Sudah dikembalikan</span>
                                @endif
                            @else
                                {{-- Tombol untuk user biasa --}}
                                @if (!$loan->tanggal_kembali)
                                    @php
                                        $adminNumber = '6289601353957';
                                        $pesan = urlencode(
                                            "Halo Admin, saya {$loan->nama_peminjam} baru saja meminjam barang berikut:\n" .
                                                "- Nama Barang: {$loan->nama_barang}\n" .
                                                "- Kode Barang: {$loan->kode_barang}\n" .
                                                "- Tanggal Pinjam: {$loan->tanggal_pinjam}\n\n" .
                                                'Mohon dicatat di sistem. Terima kasih.',
                                        );
                                        $waUrl = "https://wa.me/{$adminNumber}?text={$pesan}";
                                    @endphp
                                    <a href="{{ $waUrl }}" target="_blank" class="btn btn-sm btn-primary">
                                        <i class="bi bi-whatsapp"></i> Kirim WA Admin
                                    </a>
                                @else
                                    <span class="text-muted">Sudah dikembalikan</span>
                                @endif
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

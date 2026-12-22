
@extends('layouts.app')

@section('title', 'Data Barang')
@section('heading', 'Data Barang')

@section('content')

<div class="content-card">
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}

        <button type="button" class="btn-close"
            data-bs-dismiss="alert"></button>
    </div>
@endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Daftar Barang</h5>
            <p class="text-muted mb-0">
                Kelola seluruh data barang minimarket.
            </p>
        </div>

        <a href="{{ route('barang.create') }}" class="btn btn-primary">
    <i class="bi bi-plus-lg me-1"></i>
    Tambah Barang
</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Jenis</th>
                    <th>Satuan</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($barang as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $item->nama }}</td>
                        <td>{{ $item->jenis }}</td>
                        <td>{{ $item->nama_satuan }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>
                            @if ($item->status == 1)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('barang.edit', $item->idbarang) }}"
                               class="btn btn-sm btn-outline-primary">
                                 <i class="bi bi-pencil"></i>
                                   </a>
                            <form action="{{ route('barang.destroy', $item->idbarang) }}"
                                   method="POST"
                                   class="d-inline"
                                   onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                                    @csrf
                                    @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada data barang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="text-muted small mt-3">
        Total: {{ count($barang) }} barang
    </div>

</div>

@endsection

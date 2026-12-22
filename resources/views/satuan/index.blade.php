
@extends('layouts.app')

@section('title', 'Data Satuan')
@section('heading', 'Data Satuan')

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
            <h5 class="fw-bold mb-1">Daftar Satuan</h5>
            <p class="text-muted mb-0">Kelola satuan untuk setiap barang.</p>
        </div>

        <a href="{{ route('satuan.create') }}" class="btn btn-primary">
    <i class="bi bi-plus-lg me-1"></i> Tambah Satuan
</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Satuan</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($satuan as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $item->nama_satuan }}</td>
                        <td>
                            @if ($item->status == 1)
                                <span class="badge bg-success-subtle text-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('satuan.edit', $item->idsatuan) }}"
                               class="btn btn-sm btn-outline-primary">
                                  <i class="bi bi-pencil"></i>
                                 </a>
                           <form action="{{ route('satuan.destroy', $item->idsatuan) }}"
                                 method="POST"
                                 class="d-inline"
                                 onsubmit="return confirm('Yakin ingin menghapus satuan ini?')">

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
                        <td colspan="4" class="text-center text-muted py-4">
                            Belum ada data satuan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="text-muted small mt-3">
        Total: {{ count($satuan) }} satuan
    </div>

</div>
@endsection

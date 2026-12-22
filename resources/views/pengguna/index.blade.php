@extends('layouts.app')
@section('title', 'Data Pengguna')
@section('heading', 'Data Pengguna')
@section('content')
<div class="content-card">
    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    <div class="d-flex justify-content-between align-items-center mb-4"><div><h5 class="fw-bold mb-1">Daftar Pengguna</h5><p class="text-muted mb-0">Kelola akun dan hak akses aplikasi.</p></div><a href="{{ route('pengguna.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Pengguna</a></div>
    <div class="table-responsive"><table class="table table-hover align-middle"><thead class="table-light"><tr><th>No</th><th>Username</th><th>Role</th><th>Aksi</th></tr></thead><tbody>
    @forelse ($pengguna as $i => $item)
        <tr><td>{{ $i + 1 }}</td><td class="fw-semibold">{{ $item->username }}</td><td>{{ $item->nama_role }}</td><td>
            <a href="{{ route('pengguna.edit', $item->iduser) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
            <form action="{{ route('pengguna.destroy', $item->iduser) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
        </td></tr>
    @empty <tr><td colspan="4" class="text-center text-muted py-4">Belum ada pengguna.</td></tr> @endforelse
    </tbody></table></div><div class="small text-muted">Total: {{ count($pengguna) }} pengguna</div>
</div>
@endsection

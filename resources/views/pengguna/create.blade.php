@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('heading', 'Tambah Pengguna')
@section('content')
<div class="content-card"><h5 class="fw-bold mb-3">Form Tambah Pengguna</h5>
@if ($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
<form method="POST" action="{{ route('pengguna.store') }}">@csrf
    <div class="mb-3"><label class="form-label">Username</label><input name="username" class="form-control" value="{{ old('username') }}" maxlength="45" required></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required minlength="6"></div>
    <div class="mb-3"><label class="form-label">Role</label><select name="idrole" class="form-select" required><option value="">Pilih Role</option>@foreach ($role as $item)<option value="{{ $item->idrole }}" @selected(old('idrole') == $item->idrole)>{{ $item->nama_role }}</option>@endforeach</select></div>
    <button class="btn btn-primary">Simpan</button> <a href="{{ route('pengguna.index') }}" class="btn btn-light border">Kembali</a>
</form></div>
@endsection

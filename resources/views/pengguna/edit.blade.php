@extends('layouts.app')
@section('title', 'Edit Pengguna')
@section('heading', 'Edit Pengguna')
@section('content')
<div class="content-card"><h5 class="fw-bold mb-3">Form Edit Pengguna</h5>
@if ($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
<form method="POST" action="{{ route('pengguna.update', $pengguna->iduser) }}">@csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Username</label><input name="username" class="form-control" value="{{ old('username', $pengguna->username) }}" maxlength="45" required></div>
    <div class="mb-3"><label class="form-label">Password Baru <small class="text-muted">(kosongkan jika tidak diubah)</small></label><input type="password" name="password" class="form-control" minlength="6"></div>
    <div class="mb-3"><label class="form-label">Role</label><select name="idrole" class="form-select" required>@foreach ($role as $item)<option value="{{ $item->idrole }}" @selected(old('idrole', $pengguna->idrole) == $item->idrole)>{{ $item->nama_role }}</option>@endforeach</select></div>
    <button class="btn btn-primary">Simpan Perubahan</button> <a href="{{ route('pengguna.index') }}" class="btn btn-light border">Kembali</a>
</form></div>
@endsection

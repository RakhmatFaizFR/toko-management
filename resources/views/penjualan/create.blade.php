@extends('layouts.app')
@section('title', 'Buat Penjualan')
@section('heading', 'Buat Penjualan')
@section('content')
<div class="content-card"><h5 class="fw-bold mb-3">Form Transaksi Penjualan</h5>
@if ($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
@if (!$marginAktif) <div class="alert alert-warning">Belum ada margin penjualan aktif. Atur margin terlebih dahulu.</div>
@elseif (count($barang) === 0) <div class="alert alert-warning">Belum ada barang aktif.</div>
@else
<form method="POST" action="{{ route('penjualan.store') }}">@csrf
<div class="row">
    <div class="col-md-6 mb-3"><label class="form-label">Kasir</label><select name="iduser" class="form-select" required>@foreach ($pengguna as $u)<option value="{{ $u->iduser }}" @selected(old('iduser') == $u->iduser)>{{ $u->username }}</option>@endforeach</select></div>
    <div class="col-md-6 mb-3"><label class="form-label">Barang</label><select name="idbarang" class="form-select" required>@foreach ($barang as $b)<option value="{{ $b->idbarang }}" @selected(old('idbarang') == $b->idbarang)>{{ $b->nama }} — harga dasar Rp {{ number_format($b->harga, 0, ',', '.') }}</option>@endforeach</select></div>
    <div class="col-md-6 mb-3"><label class="form-label">Jumlah</label><input type="number" name="jumlah" class="form-control" min="1" value="{{ old('jumlah', 1) }}" required></div>
    <div class="col-md-6 mb-3"><label class="form-label">PPN (%)</label><input type="number" name="ppn_persen" class="form-control" min="0" max="100" step="0.01" value="{{ old('ppn_persen', 0) }}" required></div>
</div>
<div class="alert alert-info small">Margin aktif saat ini {{ $marginAktif->persen }}%. Harga jual akan dihitung oleh <code>fn_harga_jual</code>. Stok divalidasi dan dicatat oleh Trigger. Total transaksi dihitung oleh <code>sp_hitung_total_penjualan</code>.</div>
<button class="btn btn-primary">Simpan Penjualan</button> <a href="{{ route('penjualan.index') }}" class="btn btn-light border">Kembali</a>
</form>@endif
</div>
@endsection

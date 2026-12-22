<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = (int) (DB::selectOne(
            'SELECT COUNT(*) AS total FROM barang'
        )->total ?? 0);

        $totalVendor = (int) (DB::selectOne(
            'SELECT COUNT(*) AS total FROM vendor'
        )->total ?? 0);

        $totalPengadaan = (int) (DB::selectOne(
            'SELECT COUNT(*) AS total FROM pengadaan'
        )->total ?? 0);

        $totalPenjualan = (int) (DB::selectOne(
            'SELECT COUNT(*) AS total FROM penjualan'
        )->total ?? 0);

        $barangTerbaru = collect(DB::select(
            'SELECT idbarang, nama, jenis, harga, status
             FROM barang
             ORDER BY idbarang DESC
             LIMIT 5'
        ));

        return view('dashboard', compact(
            'totalBarang',
            'totalVendor',
            'totalPengadaan',
            'totalPenjualan',
            'barangTerbaru'
        ));
    }
}

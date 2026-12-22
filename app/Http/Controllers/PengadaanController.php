<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    public function index()
    {
        $pengadaan = collect(DB::select(
            'SELECT p.idpengadaan, p.timestamp, p.status, p.subtotal_nilai, p.ppn, p.total_nilai,
                    v.nama_vendor, u.username
             FROM pengadaan p
             INNER JOIN vendor v ON v.idvendor = p.vendor_idvendor
             INNER JOIN `user` u ON u.iduser = p.user_iduser
             ORDER BY p.idpengadaan DESC'
        ));

        return view('pengadaan.index', compact('pengadaan'));
    }

    public function create()
    {
        $vendor = collect(DB::select("SELECT idvendor, nama_vendor FROM vendor WHERE status = 'A' ORDER BY nama_vendor"));

        $pengguna = collect(DB::select('SELECT iduser, username FROM `user` ORDER BY username'));

        $barang = collect(DB::select('SELECT idbarang, nama, harga FROM barang WHERE status = 1 ORDER BY nama'));

        return view('pengadaan.create', compact('vendor', 'pengguna', 'barang'));
    }

    public function store(Request $request)
    {
        // Validasi input pengguna
        $data = $request->validate([
            'iduser' => 'required|integer|min:1',
            'idvendor' => 'required|integer|min:1',
            'idbarang' => 'required|integer|min:1',
            'harga_satuan' => 'required|integer|min:0|max:2147483647',
            'jumlah' => 'required|integer|min:1|max:2147483647',
            'ppn_persen' => 'required|numeric|min:0|max:100',
        ]);

        // Memeriksa data pengguna, vendor, dan barang
        if (
            !DB::selectOne('SELECT iduser FROM `user` WHERE iduser = ? LIMIT 1', [$data['iduser']])
            || !DB::selectOne("SELECT idvendor FROM vendor WHERE idvendor = ? AND status = 'A' LIMIT 1", [$data['idvendor']])
            || !DB::selectOne('SELECT idbarang FROM barang WHERE idbarang = ? AND status = 1 LIMIT 1', [$data['idbarang']])
        ) {
            return back()->withErrors([
                'idbarang' => 'Pengguna, vendor, atau barang tidak valid/tidak aktif.'
            ])->withInput();
        }

        // Batas maksimum tipe data INT
        $batas = 2147483647;

        // Menghitung subtotal
        $subtotal = (int) $data['harga_satuan'] * (int) $data['jumlah'];

        // Memeriksa batas subtotal
        if ($subtotal > $batas) {
            return back()->withErrors([
                'jumlah' => 'Subtotal melebihi batas kapasitas database.'
            ])->withInput();
        }

        // Menghitung PPN dan total
        $nilaiPpn = (int) round($subtotal * ((float) $data['ppn_persen'] / 100));
        $total = $subtotal + $nilaiPpn;

        // Memeriksa batas nilai transaksi
        if ($nilaiPpn > $batas || $total > $batas) {
            return back()->withErrors([
                'jumlah' => 'Nilai transaksi melebihi batas kapasitas database.'
            ])->withInput();
        }

        // Menyimpan transaksi pengadaan
        DB::transaction(function () use ($data, $subtotal, $nilaiPpn, $total) {

            DB::insert(
                'INSERT INTO pengadaan (user_iduser, status, vendor_idvendor, subtotal_nilai, ppn, total_nilai)
                 VALUES (?, ?, ?, ?, ?, ?)',
                [
                    $data['iduser'],
                    '1',
                    $data['idvendor'],
                    $subtotal,
                    $nilaiPpn,
                    $total
                ]
            );

            $idPengadaan = (int) DB::getPdo()->lastInsertId();

            DB::insert(
                'INSERT INTO detail_pengadaan (harga_satuan, jumlah, sub_total, idbarang, idpengadaan)
                 VALUES (?, ?, ?, ?, ?)',
                [
                    $data['harga_satuan'],
                    $data['jumlah'],
                    $subtotal,
                    $data['idbarang'],
                    $idPengadaan
                ]
            );
        });

        return redirect()->route('pengadaan.index')
            ->with('success', 'Pengadaan berhasil dibuat.');
    }
}

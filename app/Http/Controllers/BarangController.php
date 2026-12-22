<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index()
    {
        $barang = collect(DB::select(
            'SELECT b.idbarang, b.nama, b.jenis, b.idsatuan, b.status, b.harga,
                    s.nama_satuan
             FROM barang AS b
             LEFT JOIN satuan AS s ON s.idsatuan = b.idsatuan
             ORDER BY b.idbarang DESC'
        ));

        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        $satuan = collect(DB::select(
            'SELECT idsatuan, nama_satuan
             FROM satuan
             WHERE status = ?
             ORDER BY nama_satuan ASC',
            [1]
        ));

        return view('barang.create', compact('satuan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:45',
            'jenis' => 'required|in:Makanan,Minuman,Perlengkapan',
            'idsatuan' => 'required|integer|min:1',
            'harga' => 'required|integer|min:0',
        ]);

        $satuanAda = DB::selectOne(
            'SELECT idsatuan FROM satuan WHERE idsatuan = ? AND status = ? LIMIT 1',
            [$data['idsatuan'], 1]
        );

        if (!$satuanAda) {
            return back()
                ->withErrors(['idsatuan' => 'Satuan tidak ditemukan atau tidak aktif.'])
                ->withInput();
        }

        DB::insert(
            'INSERT INTO barang (nama, jenis, idsatuan, harga, status)
             VALUES (?, ?, ?, ?, ?)',
            [
                $data['nama'],
                $data['jenis'],
                $data['idsatuan'],
                $data['harga'],
                1,
            ]
        );

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $barang = DB::selectOne(
            'SELECT idbarang, nama, jenis, idsatuan, harga, status
             FROM barang
             WHERE idbarang = ?
             LIMIT 1',
            [$id]
        );

        if (!$barang) {
            abort(404);
        }

        $satuan = collect(DB::select(
            'SELECT idsatuan, nama_satuan
             FROM satuan
             WHERE status = ? OR idsatuan = ?
             ORDER BY nama_satuan ASC',
            [1, $barang->idsatuan]
        ));

        return view('barang.edit', compact('barang', 'satuan'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:45',
            'jenis' => 'required|in:Makanan,Minuman,Perlengkapan',
            'idsatuan' => 'required|integer|min:1',
            'harga' => 'required|integer|min:0',
        ]);

        $barangAda = DB::selectOne(
            'SELECT idbarang FROM barang WHERE idbarang = ? LIMIT 1',
            [$id]
        );

        if (!$barangAda) {
            abort(404);
        }

        $satuanAda = DB::selectOne(
            'SELECT idsatuan FROM satuan WHERE idsatuan = ? LIMIT 1',
            [$data['idsatuan']]
        );

        if (!$satuanAda) {
            return back()
                ->withErrors(['idsatuan' => 'Satuan tidak ditemukan.'])
                ->withInput();
        }

        DB::update(
            'UPDATE barang
             SET nama = ?, jenis = ?, idsatuan = ?, harga = ?
             WHERE idbarang = ?',
            [
                $data['nama'],
                $data['jenis'],
                $data['idsatuan'],
                $data['harga'],
                $id,
            ]
        );

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $barang = DB::selectOne(
            'SELECT idbarang FROM barang WHERE idbarang = ? LIMIT 1',
            [$id]
        );

        if (!$barang) {
            abort(404);
        }

        try {
            DB::delete('DELETE FROM barang WHERE idbarang = ?', [$id]);
        } catch (QueryException $exception) {
            return redirect()->route('barang.index')
                ->with('error', 'Barang tidak dapat dihapus karena sudah digunakan dalam transaksi atau riwayat stok.');
        }

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}

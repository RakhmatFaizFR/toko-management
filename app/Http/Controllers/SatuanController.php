<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    public function index()
    {
        $satuan = collect(DB::select(
            'SELECT idsatuan, nama_satuan, status
             FROM satuan
             ORDER BY idsatuan DESC'
        ));

        return view('satuan.index', compact('satuan'));
    }

    public function create()
    {
        return view('satuan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_satuan' => 'required|string|max:45',
        ]);

        $duplikat = DB::selectOne(
            'SELECT idsatuan
             FROM satuan
             WHERE nama_satuan = ?
             LIMIT 1',
            [$data['nama_satuan']]
        );

        if ($duplikat) {
            return back()
                ->withErrors(['nama_satuan' => 'Nama satuan sudah terdaftar.'])
                ->withInput();
        }

        DB::insert(
            'INSERT INTO satuan (nama_satuan, status) VALUES (?, ?)',
            [$data['nama_satuan'], 1]
        );

        return redirect()->route('satuan.index')
            ->with('success', 'Satuan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $satuan = DB::selectOne(
            'SELECT idsatuan, nama_satuan, status
             FROM satuan
             WHERE idsatuan = ?
             LIMIT 1',
            [$id]
        );

        if (!$satuan) {
            abort(404);
        }

        return view('satuan.edit', compact('satuan'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nama_satuan' => 'required|string|max:45',
        ]);

        $satuan = DB::selectOne(
            'SELECT idsatuan FROM satuan WHERE idsatuan = ? LIMIT 1',
            [$id]
        );

        if (!$satuan) {
            abort(404);
        }

        $duplikat = DB::selectOne(
            'SELECT idsatuan
             FROM satuan
             WHERE nama_satuan = ? AND idsatuan <> ?
             LIMIT 1',
            [$data['nama_satuan'], $id]
        );

        if ($duplikat) {
            return back()
                ->withErrors(['nama_satuan' => 'Nama satuan sudah digunakan data lain.'])
                ->withInput();
        }

        DB::update(
            'UPDATE satuan SET nama_satuan = ? WHERE idsatuan = ?',
            [$data['nama_satuan'], $id]
        );

        return redirect()->route('satuan.index')
            ->with('success', 'Satuan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $satuan = DB::selectOne(
            'SELECT idsatuan FROM satuan WHERE idsatuan = ? LIMIT 1',
            [$id]
        );

        if (!$satuan) {
            abort(404);
        }

        try {
            DB::delete('DELETE FROM satuan WHERE idsatuan = ?', [$id]);
        } catch (QueryException $exception) {
            return redirect()->route('satuan.index')
                ->with('error', 'Satuan tidak dapat dihapus karena masih digunakan oleh data barang.');
        }

        return redirect()->route('satuan.index')
            ->with('success', 'Satuan berhasil dihapus.');
    }
}

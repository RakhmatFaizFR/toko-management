<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = collect(DB::select(
    'SELECT idvendor, nama_vendor, badan_hukum, status
     FROM vendor ORDER BY idvendor DESC'
));

return view('vendor.index', compact('vendors'));
    }

    public function create()
    {
        return view('vendor.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:Y,N',
        ]);

        if (DB::selectOne('SELECT idvendor FROM vendor WHERE nama_vendor = ? LIMIT 1', [$data['nama_vendor']])) {
            return back()->withErrors(['nama_vendor' => 'Nama vendor sudah terdaftar.'])->withInput();
        }

        DB::insert(
            'INSERT INTO vendor (nama_vendor, badan_hukum, status) VALUES (?, ?, ?)',
            [$data['nama_vendor'], $data['badan_hukum'], 'A']
        );

        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $vendor = DB::selectOne('SELECT * FROM vendor WHERE idvendor = ? LIMIT 1', [$id]);
        if (!$vendor) abort(404);
        return view('vendor.edit', compact('vendor'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:Y,N',
        ]);

        if (!DB::selectOne('SELECT idvendor FROM vendor WHERE idvendor = ? LIMIT 1', [$id])) abort(404);

        $duplikat = DB::selectOne(
            'SELECT idvendor FROM vendor WHERE nama_vendor = ? AND idvendor <> ? LIMIT 1',
            [$data['nama_vendor'], $id]
        );
        if ($duplikat) {
            return back()->withErrors(['nama_vendor' => 'Nama vendor sudah digunakan.'])->withInput();
        }

        DB::update(
            'UPDATE vendor SET nama_vendor = ?, badan_hukum = ? WHERE idvendor = ?',
            [$data['nama_vendor'], $data['badan_hukum'], $id]
        );

        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (!DB::selectOne('SELECT idvendor FROM vendor WHERE idvendor = ? LIMIT 1', [$id])) abort(404);
        try {
            DB::delete('DELETE FROM vendor WHERE idvendor = ?', [$id]);
        } catch (QueryException $exception) {
            return redirect()->route('vendor.index')->with('error', 'Vendor tidak dapat dihapus karena sudah digunakan dalam pengadaan.');
        }
        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil dihapus.');
    }
}

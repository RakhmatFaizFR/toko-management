<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
    public function index()
    {
        $pengguna = collect(DB::select(
            'SELECT u.iduser, u.username, u.idrole, r.nama_role
             FROM `user` AS u
             INNER JOIN role AS r ON r.idrole = u.idrole
             ORDER BY u.iduser DESC'
        ));
        return view('pengguna.index', compact('pengguna'));
    }

    public function create()
    {
        $role = collect(DB::select('SELECT idrole, nama_role FROM role ORDER BY idrole'));
        return view('pengguna.create', compact('role'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:45',
            'password' => 'required|string|min:6|max:72',
            'idrole' => 'required|integer|min:1',
        ]);

        if (DB::selectOne('SELECT iduser FROM `user` WHERE username = ? LIMIT 1', [$data['username']])) {
            return back()->withErrors(['username' => 'Username sudah digunakan.'])->withInput();
        }
        if (!DB::selectOne('SELECT idrole FROM role WHERE idrole = ? LIMIT 1', [$data['idrole']])) {
            return back()->withErrors(['idrole' => 'Role tidak ditemukan.'])->withInput();
        }

        DB::insert(
            'INSERT INTO `user` (username, password, idrole) VALUES (?, ?, ?)',
            [$data['username'], Hash::make($data['password']), $data['idrole']]
        );

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pengguna = DB::selectOne('SELECT iduser, username, idrole FROM `user` WHERE iduser = ? LIMIT 1', [$id]);
        if (!$pengguna) abort(404);
        $role = collect(DB::select('SELECT idrole, nama_role FROM role ORDER BY idrole'));
        return view('pengguna.edit', compact('pengguna', 'role'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'username' => 'required|string|max:45',
            'password' => 'nullable|string|min:6|max:72',
            'idrole' => 'required|integer|min:1',
        ]);

        if (!DB::selectOne('SELECT iduser FROM `user` WHERE iduser = ? LIMIT 1', [$id])) abort(404);

        if (DB::selectOne(
            'SELECT iduser FROM `user` WHERE username = ? AND iduser <> ? LIMIT 1',
            [$data['username'], $id]
        )) {
            return back()->withErrors(['username' => 'Username sudah digunakan.'])->withInput();
        }
        if (!DB::selectOne('SELECT idrole FROM role WHERE idrole = ? LIMIT 1', [$data['idrole']])) {
            return back()->withErrors(['idrole' => 'Role tidak ditemukan.'])->withInput();
        }

        if (!empty($data['password'])) {
            DB::update(
                'UPDATE `user` SET username = ?, password = ?, idrole = ? WHERE iduser = ?',
                [$data['username'], Hash::make($data['password']), $data['idrole'], $id]
            );
        } else {
            DB::update(
                'UPDATE `user` SET username = ?, idrole = ? WHERE iduser = ?',
                [$data['username'], $data['idrole'], $id]
            );
        }

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (!DB::selectOne('SELECT iduser FROM `user` WHERE iduser = ? LIMIT 1', [$id])) abort(404);
        try {
            DB::delete('DELETE FROM `user` WHERE iduser = ?', [$id]);
        } catch (QueryException $exception) {
            return redirect()->route('pengguna.index')->with('error', 'Pengguna tidak dapat dihapus karena sudah tercatat pada transaksi.');
        }
        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ProfilNasabah;
use Illuminate\Http\Request;

class NasabahController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->to(route('dashboard') . '#data-nasabah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_nasabah' => 'required|string|max:100',
            'alamat' => 'required|string|max:255',
            'no_hp' => 'required|string|max:15',
            'status_nasabah' => 'required|in:Mahasiswa,Umum',
        ]);

        ProfilNasabah::create([
            'nama_nasabah' => $request->nama_nasabah,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'status_nasabah' => $request->status_nasabah,
            'total_saldo' => 0,
        ]);

        return redirect()->to(route('dashboard') . '#data-nasabah')->with('success', 'Nasabah berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_nasabah' => 'required|string|max:100',
            'alamat' => 'required|string|max:255',
            'no_hp' => 'required|string|max:15',
            'status_nasabah' => 'required|in:Mahasiswa,Umum',
        ]);

        $nasabah = ProfilNasabah::findOrFail($id);
        $nasabah->update($request->only([
            'nama_nasabah',
            'alamat',
            'no_hp',
            'status_nasabah',
        ]));

        return redirect()->to(route('dashboard') . '#data-nasabah')->with('success', 'Data nasabah berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $nasabah = ProfilNasabah::findOrFail($id);
        $nasabah->delete();

        return redirect()->to(route('dashboard') . '#data-nasabah')->with('success', 'Data nasabah berhasil dihapus!');
    }
}

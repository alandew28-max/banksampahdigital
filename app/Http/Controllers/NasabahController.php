<?php

namespace App\Http\Controllers;

use App\Models\ProfilNasabah;
use Illuminate\Http\Request;

class NasabahController extends Controller
{
    public function index(Request $request)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $query = ProfilNasabah::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_nasabah', 'like', '%' . $request->search . '%')
                    ->orWhere('alamat', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status_nasabah', $request->status);
        }

        $nasabah = $query->orderBy('id_nasabah', 'asc')->get();

        return view('nasabah.index', compact('nasabah'));
    }

    public function store(Request $request)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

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

        return redirect()->route('nasabah.index')->with('success', 'Nasabah berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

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

        return redirect()->route('nasabah.index')->with('success', 'Data nasabah berhasil diperbarui!');
    }

    public function destroy($id)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $nasabah = ProfilNasabah::findOrFail($id);
        $nasabah->delete();

        return redirect()->route('nasabah.index')->with('success', 'Data nasabah berhasil dihapus!');
    }
}

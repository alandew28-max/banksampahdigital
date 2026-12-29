<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use Illuminate\Http\Request;

class JenisSampahController extends Controller
{
    public function index(Request $request)
    {
        $query = JenisSampah::query();

        if ($request->filled('search')) {
            $query->where('nama_jenis', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori') && $request->kategori !== 'Semua Kategori') {
            $query->where('kategori', $request->kategori);
        }

        $jenisSampah = $query->orderBy('id', 'asc')->get();
        $kategoris = ['Kertas', 'Plastik', 'Logam', 'Kaca', 'Organik'];

        return view('jenis-sampah.index', compact('jenisSampah', 'kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jenis' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'satuan' => 'required|string|max:20',
            'harga_per_kg' => 'required|integer|min:0',
        ]);

        JenisSampah::create($validated);

        return redirect()->route('jenis-sampah.index')
            ->with('success', 'Jenis sampah berhasil ditambahkan.');
    }

    public function update(Request $request, JenisSampah $jenisSampah)
    {
        $validated = $request->validate([
            'nama_jenis' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'satuan' => 'required|string|max:20',
            'harga_per_kg' => 'required|integer|min:0',
        ]);

        $jenisSampah->update($validated);

        return redirect()->route('jenis-sampah.index')
            ->with('success', 'Jenis sampah berhasil diperbarui.');
    }

    public function destroy(JenisSampah $jenisSampah)
    {
        $jenisSampah->delete();

        return redirect()->route('jenis-sampah.index')
            ->with('success', 'Jenis sampah berhasil dihapus.');
    }
}
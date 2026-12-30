<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use App\Models\ProfilNasabah;
use App\Models\TransaksiSetoran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TransaksiSetoranController extends Controller
{
    public function index(Request $request)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $activeTab = $request->get('tab') === 'input' ? 'input' : 'riwayat';
        $nasabah = ProfilNasabah::orderBy('nama_nasabah', 'asc')->get();
        $jenisSampah = Schema::hasTable('mst_jenis_sampah')
            ? JenisSampah::orderBy('nama_jenis', 'asc')->get()
            : collect();
        $transaksi = Schema::hasTable('trs_setoran')
            ? TransaksiSetoran::with(['nasabah', 'jenisSampah'])->orderBy('id', 'desc')->get()
            : collect();
        $tabelSiap = Schema::hasTable('trs_setoran') && Schema::hasTable('mst_jenis_sampah');

        return view('transaksi-setoran.index', compact(
            'transaksi',
            'nasabah',
            'jenisSampah',
            'activeTab',
            'tabelSiap'
        ));
    }

    public function store(Request $request)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'id_nasabah' => 'required|exists:profil_nasabah,id_nasabah',
            'jenis_sampah_id' => 'required|exists:mst_jenis_sampah,id',
            'berat' => 'required|numeric|min:0.1',
            'keterangan' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated) {
            $nasabah = ProfilNasabah::lockForUpdate()->findOrFail($validated['id_nasabah']);
            $jenis = JenisSampah::findOrFail($validated['jenis_sampah_id']);

            $berat = round((float) $validated['berat'], 2);
            $harga = (int) $jenis->harga_per_kg;
            $subtotal = (int) round($berat * $harga);

            // Aturan 1 & 2: Bonus Berat
            $bonusBerat = 0;
            if ($berat >= 10) {
                $bonusBerat = (int) round($subtotal * 0.10);
            } elseif ($berat >= 5) {
                $bonusBerat = (int) round($subtotal * 0.05);
            }

            // Aturan 3: Subsidi Green Campus khusus Mahasiswa jika berat >= 5 kg
            $subsidiMahasiswa = 0;
            if ($nasabah->status_nasabah === 'Mahasiswa' && $berat >= 5) {
                $subsidiMahasiswa = 2000;
            }

            $bonus = $bonusBerat + $subsidiMahasiswa;
            $totalMasuk = $subtotal + $bonus;

            TransaksiSetoran::create([
                'tanggal' => $validated['tanggal'],
                'id_nasabah' => $nasabah->id_nasabah,
                'jenis_sampah_id' => $jenis->id,
                'berat' => $berat,
                'harga_per_kg' => $harga,
                'subtotal' => $subtotal,
                'bonus_berat' => $bonusBerat,
                'subsidi_mahasiswa' => $subsidiMahasiswa,
                'bonus' => $bonus,
                'total_masuk' => $totalMasuk,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $nasabah->increment('total_saldo', $totalMasuk);
        });

        return redirect()->route('transaksi-setoran.index')
            ->with('success', 'Transaksi setoran berhasil disimpan dan saldo nasabah otomatis diperbarui!');
    }

    public function destroy(TransaksiSetoran $transaksiSetoran)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        DB::transaction(function () use ($transaksiSetoran) {
            $nasabah = ProfilNasabah::lockForUpdate()->find($transaksiSetoran->id_nasabah);

            if ($nasabah) {
                $saldoBaru = max(0, (float) $nasabah->total_saldo - (float) $transaksiSetoran->total_masuk);
                $nasabah->update(['total_saldo' => $saldoBaru]);
            }

            $transaksiSetoran->delete();
        });

        return redirect()->route('transaksi-setoran.index')
            ->with('success', 'Transaksi setoran berhasil dihapus dan saldo nasabah disesuaikan.');
    }
}

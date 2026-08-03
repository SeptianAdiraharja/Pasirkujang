<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota = Anggota::orderBy('nama')->get();

        return view('anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'usia' => 'required|integer|min:3|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'sabuk_sekarang' => 'required|in:putih,kuning,oren,merah',
            'sabuk_diuji' => 'required|in:putih,kuning,oren,merah',
            'kategori' => 'required|in:usia_dini_1,usia_dini_2,pra_remaja,remaja,dewasa',
        ]);

        Anggota::create($validated);

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil ditambahkan.');
    }

    public function edit(Anggota $anggota)
    {
        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'usia' => 'required|integer|min:3|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'sabuk_sekarang' => 'required|in:putih,kuning,oren,merah',
            'sabuk_diuji' => 'required|in:putih,kuning,oren,merah',
            'kategori' => 'required|in:usia_dini_1,usia_dini_2,pra_remaja,remaja,dewasa',
        ]);

        $anggota->update($validated);

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota)
    {
        try {
            $anggota->delete();

            return redirect()->route('anggota.index')
                ->with('success', 'Data anggota berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()->route('anggota.index')
                ->with('error', 'Gagal menghapus! Anggota ini sudah terdaftar dalam peserta ujian.');
        }
    }
}
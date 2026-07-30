<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::orderBy('kode')->get();
        $totalBobot = $kriteria->sum('bobot');

        return view('kriteria.index', compact('kriteria', 'totalBobot'));
    }

    public function create()
    {
        return view('kriteria.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:5|unique:kriteria,kode',
            'nama_kriteria' => 'required|string|max:255',
            'bobot' => 'required|numeric|min:0|max:1',
            'jenis' => 'required|in:benefit,cost',
        ]);

        Kriteria::create($validated);

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Kriteria $kriteria)
    {
        return view('kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, $id)
    {
        // Mencari data kriteria berdasarkan ID
        $kriteria = Kriteria::findOrFail($id);

        $validated = $request->validate([
            // Gunakan Rule::unique untuk mengabaikan ID data yang sedang di-edit
            'kode' => [
                'required',
                'string',
                'max:5',
                Rule::unique('kriteria', 'kode')->ignore($kriteria->id),
            ],
            'nama_kriteria' => 'required|string|max:255',
            'bobot' => 'required|numeric|min:0|max:1',
            'jenis' => 'required|in:benefit,cost',
        ]);

        $kriteria->update($validated);

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kriteria = Kriteria::findOrFail($id);

        try {
            $kriteria->delete();
            return redirect()->route('kriteria.index')
                ->with('success', 'Kriteria berhasil dihapus.');
        } catch (QueryException $e) {
            // Menangani error jika kriteria masih terikat dengan data lain (Sub Kriteria/Penilaian)
            return redirect()->route('kriteria.index')
                ->with('error', 'Gagal menghapus! Kriteria ini masih digunakan pada data lain.');
        }
    }
}
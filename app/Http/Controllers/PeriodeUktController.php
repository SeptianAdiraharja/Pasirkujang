<?php

namespace App\Http\Controllers;

use App\Models\PeriodeUkt;
use Illuminate\Http\Request;

class PeriodeUktController extends Controller
{
    public function index()
    {
        $periode = PeriodeUkt::orderBy('tanggal_pelaksanaan', 'desc')->get();

        return view('periode-ukt.index', compact('periode'));
    }

    public function create()
    {
        return view('periode-ukt.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_periode' => 'required|string|max:255',
            'tanggal_pelaksanaan' => 'required|date',
            'status' => 'required|in:aktif,selesai',
            'ambang_batas' => 'required|numeric|min:0|max:1',
        ]);

        // Jika periode baru diset aktif, otomatis nonaktifkan periode aktif lain
        if ($validated['status'] === 'aktif') {
            PeriodeUkt::where('status', 'aktif')->update(['status' => 'selesai']);
        }

        PeriodeUkt::create($validated);

        return redirect()->route('periode-ukt.index')
            ->with('success', 'Periode UKT berhasil ditambahkan.');
    }

    public function edit(PeriodeUkt $periodeUkt)
    {
        return view('periode-ukt.edit', compact('periodeUkt'));
    }

    public function update(Request $request, PeriodeUkt $periodeUkt)
    {
        $validated = $request->validate([
            'nama_periode' => 'required|string|max:255',
            'tanggal_pelaksanaan' => 'required|date',
            'status' => 'required|in:aktif,selesai',
            'ambang_batas' => 'required|numeric|min:0|max:1',
        ]);

        if ($validated['status'] === 'aktif') {
            PeriodeUkt::where('status', 'aktif')
                ->where('id', '!=', $periodeUkt->id)
                ->update(['status' => 'selesai']);
        }

        $periodeUkt->update($validated);

        return redirect()->route('periode-ukt.index')
            ->with('success', 'Periode UKT berhasil diperbarui.');
    }

    public function destroy(PeriodeUkt $periodeUkt)
    {
        $periodeUkt->delete();

        return redirect()->route('periode-ukt.index')
            ->with('success', 'Periode UKT berhasil dihapus.');
    }
}
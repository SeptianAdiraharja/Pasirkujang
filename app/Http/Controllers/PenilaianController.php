<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\PesertaUjian;
use App\Models\Ujian;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index()
    {
        // Hanya Ujian yang sedang BERLANGSUNG yang bisa dinilai
        $ujian = Ujian::with('periodeUkt')
            ->withCount('pesertaUjian')
            ->where('status', 'berlangsung')
            ->orderBy('jenis_kategori')
            ->orderBy('kategori_usia')
            ->get();

        return view('penilaian.index', compact('ujian'));
    }

    public function peserta(Ujian $ujian)
    {
        if ($ujian->status !== 'berlangsung') {
            return redirect()->route('penilaian.index')
                ->with('error', 'Ujian ini tidak sedang berlangsung, penilaian tidak bisa dilakukan.');
        }

        $jumlahKriteria = Kriteria::count();

        $pesertaUjian = PesertaUjian::with('anggota')
            ->withCount('penilaian')
            ->where('ujian_id', $ujian->id)
            ->get();

        return view('penilaian.peserta', compact('ujian', 'pesertaUjian', 'jumlahKriteria'));
    }

    public function create(Ujian $ujian, PesertaUjian $pesertaUjian)
    {
        if ($ujian->status !== 'berlangsung') {
            return redirect()->route('penilaian.index')
                ->with('error', 'Ujian ini tidak sedang berlangsung, penilaian tidak bisa dilakukan.');
        }

        if ($pesertaUjian->ujian_id !== $ujian->id) {
            abort(404);
        }

        $kriteria = Kriteria::orderBy('kode')->get();

        $nilaiLama = Penilaian::where('peserta_ujian_id', $pesertaUjian->id)
            ->pluck('nilai', 'kriteria_id');

        return view('penilaian.create', compact('ujian', 'pesertaUjian', 'kriteria', 'nilaiLama'));
    }

    public function store(Request $request, Ujian $ujian, PesertaUjian $pesertaUjian)
    {
        if ($ujian->status !== 'berlangsung') {
            return redirect()->route('penilaian.index')
                ->with('error', 'Ujian ini tidak sedang berlangsung, penilaian tidak bisa dilakukan.');
        }

        $validated = $request->validate([
            'nilai' => 'required|array',
            'nilai.*' => 'required|integer|min:0|max:100', // Diubah min:0 agar mendukung nilai 0 untuk Cost
        ]);

        foreach ($validated['nilai'] as $kriteriaId => $nilai) {
            Penilaian::updateOrCreate(
                [
                    'peserta_ujian_id' => $pesertaUjian->id,
                    'kriteria_id' => $kriteriaId,
                ],
                [
                    'nilai' => $nilai,
                ]
            );
        }

        return redirect()->route('penilaian.peserta', $ujian->id)
            ->with('success', 'Penilaian untuk ' . $pesertaUjian->anggota->nama . ' berhasil disimpan.');
    }
}
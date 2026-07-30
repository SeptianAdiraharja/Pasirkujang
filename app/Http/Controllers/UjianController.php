<?php

namespace App\Http\Controllers;

use App\Models\Ujian;
use App\Models\PeriodeUkt;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class UjianController extends Controller
{
    public function index()
    {
        $periodeAktif = PeriodeUkt::where('status', 'aktif')->first();

        if (!$periodeAktif) {
            return redirect()->route('periode-ukt.index')
                ->with('error', 'Belum ada periode UKT yang aktif. Silakan aktifkan periode terlebih dahulu.');
        }

        $ujian = Ujian::withCount('pesertaUjian')
            ->where('periode_ukt_id', $periodeAktif->id)
            ->orderBy('jenis_kategori')
            ->orderBy('kategori_usia')
            ->get();

        return view('ujian.index', compact('ujian', 'periodeAktif'));
    }

    public function store(Request $request)
    {
        $periodeAktif = PeriodeUkt::where('status', 'aktif')->first();

        if (!$periodeAktif) {
            return redirect()->route('periode-ukt.index')
                ->with('error', 'Belum ada periode UKT yang aktif.');
        }

        $validated = $request->validate([
            'jenis_kategori' => 'required|in:jurus_tunggal,tanding',
            'kategori_usia' => 'required|in:usia_dini_1,usia_dini_2,pra_remaja,remaja,dewasa',
            'ambang_batas' => 'required|numeric|min:0|max:1',
        ]);

        $validated['periode_ukt_id'] = $periodeAktif->id;

        // Cek kombinasi sudah ada atau belum (selain unique constraint DB, kita kasih pesan yang lebih ramah)
        $sudahAda = Ujian::where('periode_ukt_id', $periodeAktif->id)
            ->where('jenis_kategori', $validated['jenis_kategori'])
            ->where('kategori_usia', $validated['kategori_usia'])
            ->exists();

        if ($sudahAda) {
            throw ValidationException::withMessages([
                'kategori_usia' => 'Kombinasi kategori ini sudah ada di periode aktif. Silakan edit yang sudah ada, jangan buat baru.',
            ]);
        }

        Ujian::create($validated);

        return redirect()->route('ujian.index')
            ->with('success', 'Sesi ujian berhasil ditambahkan.');
    }

    public function update(Request $request, Ujian $ujian)
    {
        $validated = $request->validate([
            'ambang_batas' => 'required|numeric|min:0|max:1',
        ]);

        // Jenis kategori & kategori usia sengaja TIDAK bisa diubah setelah dibuat,
        // supaya tidak merusak data peserta yang sudah terdaftar di kombinasi lama.
        $ujian->update($validated);

        return redirect()->route('ujian.index')
            ->with('success', 'Ambang batas ujian berhasil diperbarui.');
    }

    public function destroy(Ujian $ujian)
    {
        if ($ujian->status !== 'draf') {
            return redirect()->route('ujian.index')
                ->with('error', 'Ujian yang sudah berlangsung/selesai tidak bisa dihapus.');
        }

        $ujian->delete();

        return redirect()->route('ujian.index')
            ->with('success', 'Sesi ujian berhasil dihapus.');
    }

    public function mulai(Ujian $ujian)
    {
        if ($ujian->status !== 'draf') {
            return redirect()->route('ujian.index')
                ->with('error', 'Ujian ini sudah pernah dimulai.');
        }

        if ($ujian->pesertaUjian()->count() === 0) {
            return redirect()->route('ujian.index')
                ->with('error', 'Belum ada peserta terdaftar di ujian ini. Daftarkan peserta terlebih dahulu.');
        }

        $ujian->update(['status' => 'berlangsung']);

        return redirect()->route('ujian.index')
            ->with('success', 'Ujian "' . $ujian->labelJenisKategori() . ' - ' . $ujian->labelKategoriUsia() . '" telah dimulai.');
    }

    public function selesai(Ujian $ujian)
    {
        if ($ujian->status !== 'berlangsung') {
            return redirect()->route('ujian.index')
                ->with('error', 'Hanya ujian yang sedang berlangsung yang bisa diselesaikan.');
        }

        $ujian->update(['status' => 'selesai']);

        return redirect()->route('ujian.index')
            ->with('success', 'Ujian telah ditandai selesai.');
    }
}
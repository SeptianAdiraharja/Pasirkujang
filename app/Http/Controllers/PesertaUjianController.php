<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\PesertaUjian;
use App\Models\Ujian;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PesertaUjianController extends Controller
{
    public function index(Ujian $ujian)
    {
        $peserta = PesertaUjian::with('anggota')
            ->where('ujian_id', $ujian->id)
            ->get();

        // Anggota yang sudah terdaftar di UJIAN LAIN pada periode yang sama (tidak boleh dipilih lagi)
        $anggotaTerpakaiIds = PesertaUjian::whereHas('ujian', function ($q) use ($ujian) {
            $q->where('periode_ukt_id', $ujian->periode_ukt_id);
        })->pluck('anggota_id');

        // Anggota yang tersedia untuk didaftarkan (belum ikut kategori apapun di periode ini)
        // dan sesuai kategori usia yang sama dengan ujian ini
        $anggotaTersedia = Anggota::where('kategori', $ujian->kategori_usia)
            ->whereNotIn('id', $anggotaTerpakaiIds)
            ->orderBy('nama')
            ->get();

        return view('peserta-ujian.index', compact('ujian', 'peserta', 'anggotaTersedia'));
    }

    public function store(Request $request, Ujian $ujian)
    {
        if ($ujian->status !== 'draf') {
            return redirect()->route('peserta-ujian.index', $ujian->id)
                ->with('error', 'Peserta hanya bisa didaftarkan selama ujian masih berstatus Draf.');
        }

        $validated = $request->validate([
            'anggota_id' => 'required|array|min:1',
            'anggota_id.*' => 'required|exists:anggota,id',
        ]);

        foreach ($validated['anggota_id'] as $anggotaId) {
            // Validasi ulang di level aplikasi: pastikan anggota belum terdaftar
            // di ujian LAIN manapun pada periode yang sama
            $sudahIkutKategoriLain = PesertaUjian::where('anggota_id', $anggotaId)
                ->whereHas('ujian', function ($q) use ($ujian) {
                    $q->where('periode_ukt_id', $ujian->periode_ukt_id);
                })
                ->exists();

            if ($sudahIkutKategoriLain) {
                $anggota = Anggota::find($anggotaId);
                throw ValidationException::withMessages([
                    'anggota_id' => $anggota->nama . ' sudah terdaftar di kategori lain pada periode ini.',
                ]);
            }

            PesertaUjian::firstOrCreate([
                'ujian_id' => $ujian->id,
                'anggota_id' => $anggotaId,
            ]);
        }

        return redirect()->route('peserta-ujian.index', $ujian->id)
            ->with('success', 'Peserta berhasil didaftarkan.');
    }

    public function destroy(Ujian $ujian, PesertaUjian $pesertaUjian)
    {
        if ($ujian->status !== 'draf') {
            return redirect()->route('peserta-ujian.index', $ujian->id)
                ->with('error', 'Peserta hanya bisa dihapus selama ujian masih berstatus Draf.');
        }

        $pesertaUjian->delete();

        return redirect()->route('peserta-ujian.index', $ujian->id)
            ->with('success', 'Peserta berhasil dikeluarkan dari ujian.');
    }
}
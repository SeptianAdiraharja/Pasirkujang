<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\PesertaUjian;
use App\Models\Ujian;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class ImportPesertaController extends Controller
{
    public function create(Ujian $ujian)
    {
        return view('import-peserta.create', compact('ujian'));
    }

    public function store(Request $request, Ujian $ujian)
    {
        if ($ujian->status !== 'draf') {
            return redirect()->route('peserta-ujian.index', $ujian->id)
                ->with('error', 'Import hanya bisa dilakukan selama ujian berstatus Draf.');
        }

        $validated = $request->validate([
            'file' => 'required|mimes:xlsx,xls',
            'sabuk_diuji' => 'required|in:putih,kuning,oren,merah',
        ]);

        $rows = Excel::toCollection(null, $request->file('file'))->first();
        $header = $rows->first();
        $dataRows = $rows->skip(1);

        // Petakan header kolom kriteria (misal "C1 (Mental Spiritual)") ke kode kriteria (C1)
        $kriteriaList = Kriteria::all();
        $kolomKriteria = []; // [index_kolom => kriteria_id]

        foreach ($header as $index => $judul) {
            if (preg_match('/^(C\d+)/i', trim((string) $judul), $m)) {
                $kode = strtoupper($m[1]);
                $kriteria = $kriteriaList->firstWhere('kode', $kode);
                if ($kriteria) {
                    $kolomKriteria[$index] = $kriteria->id;
                }
            }
        }

        $mapSabuk = ['putih' => 'putih', 'kuning' => 'kuning', 'oren' => 'oren', 'merah' => 'merah'];

        $jumlahImport = 0;
        $errors = [];

        foreach ($dataRows as $baris => $row) {
            $kodeAnggota = trim((string) $row[1] ?? '');
            $nama = trim((string) $row[2] ?? '');
            $sabukSekarang = strtolower(trim((string) $row[3] ?? 'putih'));

            if ($kodeAnggota === '' || $nama === '') {
                continue; // baris kosong, lewati
            }

            // Cari anggota berdasarkan kode; kalau belum ada, buat baru
            $anggota = Anggota::firstOrNew(['kode_anggota' => $kodeAnggota]);
            $anggota->nama = $nama;
            $anggota->sabuk_sekarang = $mapSabuk[$sabukSekarang] ?? 'putih';
            $anggota->sabuk_diuji = $validated['sabuk_diuji'];
            $anggota->kategori = $ujian->kategori_usia;
            $anggota->save();

            // Cek anggota belum terdaftar di ujian lain pada periode yang sama
            $sudahIkutKategoriLain = PesertaUjian::where('anggota_id', $anggota->id)
                ->whereHas('ujian', fn($q) => $q->where('periode_ukt_id', $ujian->periode_ukt_id)
                    ->where('id', '!=', $ujian->id))
                ->exists();

            if ($sudahIkutKategoriLain) {
                $errors[] = "{$nama} ({$kodeAnggota}) sudah terdaftar di kategori lain pada periode ini, dilewati.";
                continue;
            }

            $pesertaUjian = PesertaUjian::firstOrCreate([
                'ujian_id' => $ujian->id,
                'anggota_id' => $anggota->id,
            ]);

            // Isi nilai tiap kriteria sesuai kolom yang terdeteksi
            foreach ($kolomKriteria as $indexKolom => $kriteriaId) {
                $nilai = $row[$indexKolom] ?? null;
                if ($nilai !== null && $nilai !== '') {
                    Penilaian::updateOrCreate(
                        ['peserta_ujian_id' => $pesertaUjian->id, 'kriteria_id' => $kriteriaId],
                        ['nilai' => (int) $nilai]
                    );
                }
            }

            $jumlahImport++;
        }

        $pesan = "{$jumlahImport} peserta berhasil diimport.";
        if (!empty($errors)) {
            $pesan .= ' Catatan: ' . implode(' ', $errors);
        }

        return redirect()->route('peserta-ujian.index', $ujian->id)->with('success', $pesan);
    }
}
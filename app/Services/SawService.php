<?php

namespace App\Services;

use App\Models\HasilSaw;
use App\Models\Kriteria;
use App\Models\PesertaUjian;
use App\Models\Ujian;
use Illuminate\Support\Facades\DB;

class SawService
{
    public function hitung(Ujian $ujian)
    {
        $kriteria = Kriteria::all();

        // Load peserta beserta nilai-nilainya sekaligus
        $pesertaList = PesertaUjian::with('penilaians')
            ->where('ujian_id', $ujian->id)
            ->get();

        if ($pesertaList->isEmpty()) {
            return false;
        }

        // 1. Susun matriks nilai mentah: [peserta_ujian_id][kriteria_id] = nilai
        $matriks = [];
        foreach ($pesertaList as $peserta) {
            $penilaianMap = $peserta->penilaians->pluck('nilai', 'kriteria_id')->toArray();

            foreach ($kriteria as $k) {
                $matriks[$peserta->id][$k->id] = (float) ($penilaianMap[$k->id] ?? 0);
            }
        }

        // 2. Cari Nilai MAX dan MIN untuk setiap kriteria
        $maxPerKriteria = [];
        $minPerKriteria = [];

        foreach ($kriteria as $k) {
            $kolom = array_column($matriks, $k->id);

            $maxVal = !empty($kolom) ? max($kolom) : 0;
            $minVal = !empty($kolom) ? min($kolom) : 0;

            // Jika maxVal = 0, default ke 1 agar tidak membagi dengan 0 pada Benefit
            $maxPerKriteria[$k->id] = $maxVal > 0 ? $maxVal : 1;
            $minPerKriteria[$k->id] = $minVal;
        }

        // 3. Normalisasi SAW
        // Benefit : R_ij = x_ij / Max (Contoh: 81 / 90 = 0.90)
        // Cost    : R_ij = Min / x_ij (Contoh: Min pelanggaran / pelanggaran peserta A)
        $normalisasi = [];
        foreach ($matriks as $pesertaId => $nilaiPerKriteria) {
            foreach ($kriteria as $k) {
                $xij = $nilaiPerKriteria[$k->id];
                $jenis = strtolower($k->jenis ?? $k->tipe ?? 'benefit');

                if ($jenis === 'cost') {
                    if ($xij == 0) {
                        // Jika nilai cost = 0 (misal: 0 kali pelanggaran), beri skor sempurna 1
                        $normalisasi[$pesertaId][$k->id] = 1.0;
                    } else {
                        // Jika Min = 0 (karena ada peserta lain yang 0 pelanggaran),
                        // kita ambil nilai terkecil yang > 0 untuk pembanding, atau gunakan acuan minimum.
                        $minVal = $minPerKriteria[$k->id];
                        if ($minVal == 0) {
                            // Mencari nilai terkecil > 0 sebagai penyebut minimum
                            $kolom = array_column($matriks, $k->id);
                            $filteredKolom = array_filter($kolom, function($v) { return $v > 0; });
                            $minVal = !empty($filteredKolom) ? min($filteredKolom) : 1;
                        }

                        $normalisasi[$pesertaId][$k->id] = $minVal / $xij;
                    }
                } else {
                    // Benefit: x_ij / Max
                    $normalisasi[$pesertaId][$k->id] = $xij / $maxPerKriteria[$k->id];
                }
            }
        }

        // 4. Hitung nilai preferensi Vi = Σ (wj x rij)
        $hasilVi = [];
        foreach ($normalisasi as $pesertaId => $rij) {
            $vi = 0;
            foreach ($kriteria as $k) {
                $vi += $k->bobot * ($rij[$k->id] ?? 0);
            }
            $hasilVi[$pesertaId] = $vi;
        }

        // 5. Urutkan dari nilai tertinggi ke terendah
        arsort($hasilVi);

        // 6. Simpan hasil ke Database
        DB::transaction(function () use ($hasilVi, $ujian) {
            $ranking = 1;
            foreach ($hasilVi as $pesertaId => $vi) {
                $keterangan = $vi >= $ujian->ambang_batas ? 'lulus' : 'tidak_lulus';

                HasilSaw::updateOrCreate(
                    ['peserta_ujian_id' => $pesertaId],
                    [
                        'nilai_preferensi' => round($vi, 4),
                        'ranking' => $ranking,
                        'keterangan' => $keterangan,
                    ]
                );
                $ranking++;
            }
        });

        return true;
    }

    public function detailPerhitungan(Ujian $ujian)
    {
        $kriteria = Kriteria::orderBy('kode')->get();

        $pesertaList = PesertaUjian::with(['anggota', 'penilaians'])
            ->where('ujian_id', $ujian->id)
            ->get();

        $matriks = [];
        foreach ($pesertaList as $p) {
            $penilaianMap = $p->penilaians->pluck('nilai', 'kriteria_id')->toArray();
            foreach ($kriteria as $k) {
                $matriks[$p->id][$k->id] = (float) ($penilaianMap[$k->id] ?? 0);
            }
        }

        $maxPerKriteria = [];
        $minPerKriteria = [];
        foreach ($kriteria as $k) {
            $kolom = array_column($matriks, $k->id);
            $maxVal = !empty($kolom) ? max($kolom) : 0;
            $minVal = !empty($kolom) ? min($kolom) : 0;

            $maxPerKriteria[$k->id] = $maxVal > 0 ? $maxVal : 1;
            $minPerKriteria[$k->id] = $minVal;
        }

        $normalisasi = [];
        foreach ($matriks as $pesertaId => $nilaiPerKriteria) {
            foreach ($kriteria as $k) {
                $xij = $nilaiPerKriteria[$k->id];
                $jenis = strtolower($k->jenis ?? $k->tipe ?? 'benefit');

                if ($jenis === 'cost') {
                    if ($xij == 0) {
                        $val = 1.0;
                    } else {
                        $minVal = $minPerKriteria[$k->id];
                        if ($minVal == 0) {
                            $kolom = array_column($matriks, $k->id);
                            $filteredKolom = array_filter($kolom, function($v) { return $v > 0; });
                            $minVal = !empty($filteredKolom) ? min($filteredKolom) : 1;
                        }
                        $val = $minVal / $xij;
                    }
                } else {
                    $val = $xij / $maxPerKriteria[$k->id];
                }

                $normalisasi[$pesertaId][$k->id] = round($val, 4);
            }
        }

        return compact('kriteria', 'pesertaList', 'matriks', 'maxPerKriteria', 'minPerKriteria', 'normalisasi');
    }
}
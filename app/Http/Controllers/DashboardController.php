<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\HasilSaw;
use App\Models\Kriteria;
use App\Models\PeriodeUkt;
use App\Models\PesertaUjian;
use App\Models\Ujian;

class DashboardController extends Controller
{
    public function index()
    {
        $periodeAktif = PeriodeUkt::where('status', 'aktif')->first();

        $totalAnggota = Anggota::count();
        $totalKriteria = Kriteria::count();
        $totalPeriode = PeriodeUkt::count();

        $ujianList = collect();
        $totalUjian = 0;
        $totalPesertaPeriode = 0;
        $totalLulus = 0;
        $totalTidakLulus = 0;
        $jumlahKriteria = $totalKriteria;

        // Data untuk chart
        $chartLabels = [];
        $chartLulus = [];
        $chartTidakLulus = [];

        if ($periodeAktif) {
            $jenjangUjian = Ujian::where('periode_ukt_id', $periodeAktif->id)
                ->withCount('pesertaUjian')
                ->orderBy('jenis_kategori')
                ->orderBy('kategori_usia')
                ->get();

            $totalUjian = $jenjangUjian->count();

            foreach ($jenjangUjian as $ujian) {
                $pesertaIds = PesertaUjian::where('ujian_id', $ujian->id)->pluck('id');

                $sudahDinilai = PesertaUjian::withCount('penilaian')
                    ->whereIn('id', $pesertaIds)
                    ->get()
                    ->filter(fn($p) => $p->penilaian_count >= $jumlahKriteria)
                    ->count();

                $lulus = HasilSaw::whereIn('peserta_ujian_id', $pesertaIds)
                    ->where('keterangan', 'lulus')->count();
                $tidakLulus = HasilSaw::whereIn('peserta_ujian_id', $pesertaIds)
                    ->where('keterangan', 'tidak_lulus')->count();

                $ujian->jumlah_peserta = $pesertaIds->count();
                $ujian->sudah_dinilai = $sudahDinilai;
                $ujian->total_lulus = $lulus;
                $ujian->total_tidak_lulus = $tidakLulus;

                $totalPesertaPeriode += $pesertaIds->count();
                $totalLulus += $lulus;
                $totalTidakLulus += $tidakLulus;

                // Siapkan data chart per sesi ujian
                $chartLabels[] = $ujian->labelJenisKategori() . ' - ' . $ujian->labelKategoriUsia();
                $chartLulus[] = $lulus;
                $chartTidakLulus[] = $tidakLulus;
            }

            $ujianList = $jenjangUjian;
        }

        return view('dashboard', compact(
            'periodeAktif',
            'totalAnggota',
            'totalKriteria',
            'totalPeriode',
            'totalUjian',
            'totalPesertaPeriode',
            'totalLulus',
            'totalTidakLulus',
            'ujianList',
            'jumlahKriteria',
            'chartLabels',
            'chartLulus',
            'chartTidakLulus'
        ));
    }
}
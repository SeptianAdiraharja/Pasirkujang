<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\PeriodeUkt;
use App\Models\PesertaUjian;
use App\Models\Ujian;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SawTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Matikan Foreign Key Check untuk Reset Data Bersih
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Penilaian::truncate();
        PesertaUjian::truncate();
        Ujian::truncate();
        PeriodeUkt::truncate();
        Kriteria::truncate();
        Anggota::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Seed Master Kriteria (5 Benefit, 1 Cost)
        // Total Bobot = 0.20 + 0.20 + 0.15 + 0.15 + 0.15 + 0.15 = 1.00 (100%)
        $kriteriaData = [
            ['kode' => 'C1', 'nama_kriteria' => 'Kerapihan Jurus', 'bobot' => 0.20, 'jenis' => 'benefit'],
            ['kode' => 'C2', 'nama_kriteria' => 'Kekuatan Teknik', 'bobot' => 0.20, 'jenis' => 'benefit'],
            ['kode' => 'C3', 'nama_kriteria' => 'Kecepatan Gerak', 'bobot' => 0.15, 'jenis' => 'benefit'],
            ['kode' => 'C4', 'nama_kriteria' => 'Stamina / Fisik',  'bobot' => 0.15, 'jenis' => 'benefit'],
            ['kode' => 'C5', 'nama_kriteria' => 'Kedisiplinan',    'bobot' => 0.15, 'jenis' => 'benefit'],
            ['kode' => 'C6', 'nama_kriteria' => 'Pelanggaran',     'bobot' => 0.15, 'jenis' => 'cost'],
        ];

        foreach ($kriteriaData as $k) {
            Kriteria::create($k);
        }

        // 3. Seed Data Anggota Pesilat
        $anggotaList = [
            ['nama' => 'Faisal Ahmad Mubaroq', 'usia' => 20, 'jenis_kelamin' => 'L', 'sabuk_sekarang' => 'kuning', 'sabuk_diuji' => 'oren', 'kategori' => 'dewasa'],
            ['nama' => 'Budi Santoso',          'usia' => 21, 'jenis_kelamin' => 'L', 'sabuk_sekarang' => 'kuning', 'sabuk_diuji' => 'oren', 'kategori' => 'dewasa'],
            ['nama' => 'Siti Nurhaliza',       'usia' => 19, 'jenis_kelamin' => 'P', 'sabuk_sekarang' => 'kuning', 'sabuk_diuji' => 'oren', 'kategori' => 'dewasa'],
            ['nama' => 'Eko Prasetyo',         'usia' => 22, 'jenis_kelamin' => 'L', 'sabuk_sekarang' => 'kuning', 'sabuk_diuji' => 'oren', 'kategori' => 'dewasa'],
        ];

        $createdAnggota = [];
        foreach ($anggotaList as $a) {
            $createdAnggota[] = Anggota::create($a);
        }

        // 4. Seed Periode UKT & Ujian
        $periode = PeriodeUkt::create([
            'nama_periode' => 'UKT Gelombang I 2026',
            'tanggal_pelaksanaan' => '2026-08-10',
            'status' => 'aktif',
        ]);

        $ujian1 = Ujian::create([
            'periode_ukt_id' => $periode->id,
            'jenis_kategori' => 'jurus_tunggal',
            'kategori_usia'  => 'dewasa',
            'ambang_batas'   => 0.75, // Ambang lulus SAW (75%)
            'status'         => 'berlangsung',
        ]);

        // 5. Daftarkan Peserta ke Ujian 1
        $pesertaUjian = [];
        foreach ($createdAnggota as $anggota) {
            $pesertaUjian[] = PesertaUjian::create([
                'ujian_id'   => $ujian1->id,
                'anggota_id' => $anggota->id,
            ]);
        }

        // 6. Seed Penilaian Mentah (Data Skenario Pengujian SAW)
        // Format Nilai: [C1, C2, C3, C4, C5, C6(Cost)]
        $kriteriaModels = Kriteria::orderBy('kode')->get();

        $skenarioPenilaian = [
            // Peserta 0 (Faisal): Teknik sedang, Pelanggaran = 0 (Harus dapat nilai Cost ideal/1.0)
            $pesertaUjian[0]->id => [80, 85, 75, 80, 90, 0],

            // Peserta 1 (Budi): Teknik sangat bagus, tapi Pelanggaran banyak = 4
            $pesertaUjian[1]->id => [95, 90, 90, 85, 80, 4],

            // Peserta 2 (Siti): Teknik biasa, Pelanggaran sedikit = 1
            $pesertaUjian[2]->id => [70, 75, 80, 75, 85, 1],

            // Peserta 3 (Eko): Teknik kurang, Pelanggaran lumayan = 2
            $pesertaUjian[3]->id => [60, 65, 70, 60, 70, 2],
        ];

        foreach ($skenarioPenilaian as $pesertaId => $nilaiKriteria) {
            foreach ($kriteriaModels as $index => $kriteria) {
                Penilaian::create([
                    'peserta_ujian_id' => $pesertaId,
                    'kriteria_id'      => $kriteria->id,
                    'nilai'            => $nilaiKriteria[$index],
                ]);
            }
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kriteria;

class KriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kode' => 'C1',
                'nama_kriteria' => 'Mental Spiritual',
                'bobot' => 0.20,
                'jenis' => 'benefit',
            ],
            [
                'kode' => 'C2',
                'nama_kriteria' => 'Teknik Dasar (Jurus)',
                'bobot' => 0.20,
                'jenis' => 'benefit',
            ],
            [
                'kode' => 'C3',
                'nama_kriteria' => 'Taktik dan Strategi',
                'bobot' => 0.15,
                'jenis' => 'benefit',
            ],
            [
                'kode' => 'C4',
                'nama_kriteria' => 'Seni dan Keindahan',
                'bobot' => 0.15,
                'jenis' => 'benefit',
            ],
            [
                'kode' => 'C5',
                'nama_kriteria' => 'Pengendalian Emosi',
                'bobot' => 0.15,
                'jenis' => 'benefit',
            ],
            [
                'kode' => 'C6',
                'nama_kriteria' => 'Sikap Kesatria (Karakter)',
                'bobot' => 0.15,
                'jenis' => 'benefit',
            ],
        ];

        foreach ($data as $item) {
            Kriteria::create($item);
        }
    }
}
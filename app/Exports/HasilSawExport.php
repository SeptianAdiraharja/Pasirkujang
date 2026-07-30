<?php

namespace App\Exports;

use App\Models\HasilSaw;
use App\Models\Ujian;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class HasilSawExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $ujian;

    public function __construct(Ujian $ujian)
    {
        $this->ujian = $ujian;
    }

    public function collection()
    {
        return HasilSaw::with('pesertaUjian.anggota')
            ->whereHas('pesertaUjian', fn($q) => $q->where('ujian_id', $this->ujian->id))
            ->orderBy('ranking')
            ->get();
    }

    public function headings(): array
    {
        return ['Ranking', 'Nama Anggota', 'Sabuk Diuji', 'Nilai Preferensi (V)', 'Status Kelulusan'];
    }

    public function map($item): array
    {
        return [
            $item->ranking,
            $item->pesertaUjian->anggota->nama,
            ucfirst($item->pesertaUjian->anggota->sabuk_diuji),
            round($item->nilai_preferensi, 4),
            $item->keterangan == 'lulus' ? 'LULUS' : 'TIDAK LULUS',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true]]];
    }

    public function title(): string
    {
        return 'Hasil UKT';
    }
}
<?php

namespace App\Http\Controllers;

use App\Exports\HasilSawExport;
use App\Models\HasilSaw;
use App\Models\Ujian;
use App\Services\SawService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class HasilSawController extends Controller
{
    protected $sawService;

    public function __construct(SawService $sawService)
    {
        $this->sawService = $sawService;
    }

    public function index()
    {
        // Tampilkan semua ujian yang statusnya Berlangsung atau Selesai (sudah bisa dihitung/dilihat hasilnya)
        $ujian = Ujian::with('periodeUkt')
            ->withCount('pesertaUjian')
            ->whereIn('status', ['berlangsung', 'selesai'])
            ->orderBy('jenis_kategori')
            ->orderBy('kategori_usia')
            ->get();

        return view('hasil-saw.index', compact('ujian'));
    }

    public function show(Ujian $ujian)
    {
        $hasil = HasilSaw::with('pesertaUjian.anggota')
            ->whereHas('pesertaUjian', fn($q) => $q->where('ujian_id', $ujian->id))
            ->orderBy('ranking')
            ->get();

        return view('hasil-saw.show', compact('ujian', 'hasil'));
    }

    public function hitung(Ujian $ujian)
    {
        $sukses = $this->sawService->hitung($ujian);

        if (!$sukses) {
            return redirect()->route('hasil-saw.show', $ujian->id)
                ->with('error', 'Belum ada data penilaian pada ujian ini.');
        }

        return redirect()->route('hasil-saw.show', $ujian->id)
            ->with('success', 'Perhitungan SAW berhasil dijalankan.');
    }

    public function detail(Ujian $ujian)
    {
        $data = $this->sawService->detailPerhitungan($ujian);

        return view('hasil-saw.detail', array_merge($data, ['ujian' => $ujian]));
    }

    public function updateKeterangan(Request $request, Ujian $ujian, HasilSaw $hasilSaw)
    {
        $request->validate([
            'keterangan' => 'required|in:lulus,tidak_lulus',
        ]);

        $hasilSaw->update(['keterangan' => $request->keterangan]);

        return redirect()->route('hasil-saw.show', $ujian->id)
            ->with('success', 'Status kelulusan berhasil diperbarui secara manual.');
    }

    public function exportPdf(Ujian $ujian)
    {
        $hasil = HasilSaw::with('pesertaUjian.anggota')
            ->whereHas('pesertaUjian', fn($q) => $q->where('ujian_id', $ujian->id))
            ->orderBy('ranking')
            ->get();

        // Encode logo jadi base64 supaya Dompdf pasti bisa render-nya
        $logoPath = public_path('images/pasirkujang.png');
        $logoBase64 = null;

        if (file_exists($logoPath)) {
            $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
        }

        $pdf = Pdf::loadView('hasil-saw.pdf', compact('hasil', 'ujian', 'logoBase64'))
            ->setPaper('a4', 'portrait');

        $namaFile = 'Hasil-UKT-' . $ujian->labelJenisKategori() . '-' . $ujian->labelKategoriUsia() . '.pdf';

        return $pdf->download(str_replace(' ', '-', $namaFile));
    }

    public function exportExcel(Ujian $ujian)
    {
        $namaFile = 'Hasil-UKT-' . $ujian->labelJenisKategori() . '-' . $ujian->labelKategoriUsia() . '.xlsx';

        return Excel::download(new HasilSawExport($ujian), str_replace(' ', '-', $namaFile));
    }
}
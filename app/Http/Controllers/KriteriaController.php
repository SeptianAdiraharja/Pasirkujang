<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::orderBy('kode')->get();
        $totalBobot = $kriteria->sum('bobot');

        return view('kriteria.index', compact('kriteria', 'totalBobot'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:5|unique:kriteria,kode',
            'nama_kriteria' => 'required|string|max:255',
            'bobot' => 'required|numeric|min:0|max:1',
            'jenis' => 'required|in:benefit,cost',
        ]);

        $kriteria = Kriteria::create($validated);

        // Redistribusi otomatis: bobot kriteria baru dikunci sesuai input,
        // sisa kriteria lain disesuaikan proporsional agar total tetap 100%
        $this->normalisasiBobot($kriteria->id);

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil ditambahkan. Bobot kriteria lain otomatis disesuaikan agar total tetap 100%.');
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:5|unique:kriteria,kode,' . $kriteria->id,
            'nama_kriteria' => 'required|string|max:255',
            'bobot' => 'required|numeric|min:0|max:1',
            'jenis' => 'required|in:benefit,cost',
        ]);

        $kriteria->update($validated);

        // Redistribusi otomatis: bobot kriteria yang diedit dikunci sesuai input baru,
        // sisa kriteria lain disesuaikan proporsional agar total tetap 100%
        $this->normalisasiBobot($kriteria->id);

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil diperbarui. Bobot kriteria lain otomatis disesuaikan agar total tetap 100%.');
    }

    public function destroy(Kriteria $kriteria)
    {
        $kriteria->delete();

        // Redistribusi otomatis: bobot yang "kosong" akibat penghapusan
        // dibagikan proporsional ke kriteria yang tersisa
        $this->normalisasiBobot();

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil dihapus. Bobot kriteria lain otomatis disesuaikan agar total tetap 100%.');
    }

    /**
     * Menyesuaikan ulang bobot seluruh kriteria supaya totalnya selalu tepat 1.0000 (100%).
     *
     * @param int|null $kriteriaTetapId  ID kriteria yang bobotnya TIDAK BOLEH diubah
     *                                   (baru saja diinput manual oleh admin). Kalau null,
     *                                   berarti tidak ada yang dikunci (misal setelah hapus).
     */
    private function normalisasiBobot(?int $kriteriaTetapId = null): void
    {
        $kriteriaTetap = $kriteriaTetapId ? Kriteria::find($kriteriaTetapId) : null;
        $bobotTetap = $kriteriaTetap ? (float) $kriteriaTetap->bobot : 0;

        $lainnya = Kriteria::when($kriteriaTetapId, fn($q) => $q->where('id', '!=', $kriteriaTetapId))->get();

        if ($lainnya->isEmpty()) {
            // Cuma ada 1 kriteria tersisa (atau baru pertama kali dibuat) -> paksa jadi 100%
            if ($kriteriaTetap) {
                $kriteriaTetap->update(['bobot' => 1.0000]);
            }
            return;
        }

        $sisaBudget = round(1 - $bobotTetap, 4);
        $totalBobotLainnya = (float) $lainnya->sum('bobot');

        if ($totalBobotLainnya > 0) {
            // Bagi proporsional sesuai perbandingan bobot mereka saat ini
            foreach ($lainnya as $k) {
                $proporsi = (float) $k->bobot / $totalBobotLainnya;
                $k->update(['bobot' => round($proporsi * $sisaBudget, 4)]);
            }
        } else {
            // Kalau semua bobot lain kebetulan 0, bagi rata saja
            $bobotRata = round($sisaBudget / $lainnya->count(), 4);
            foreach ($lainnya as $k) {
                $k->update(['bobot' => $bobotRata]);
            }
        }

        // Koreksi pembulatan: pastikan total PERSIS 1.0000, selisih kecil
        // (akibat pembulatan 4 desimal) dibebankan ke kriteria dengan bobot terbesar
        $semua = Kriteria::all();
        $selisih = round(1 - $semua->sum('bobot'), 4);

        if ($selisih != 0 && $semua->isNotEmpty()) {
            $terbesar = $semua->sortByDesc('bobot')->first();
            $terbesar->update(['bobot' => round($terbesar->bobot + $selisih, 4)]);
        }
    }
}
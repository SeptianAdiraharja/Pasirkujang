@extends('layouts.app')

@section('content')
<h4 class="mb-1">Detail Perhitungan SAW</h4>
<p class="text-muted">{{ $ujian->labelJenisKategori() }} — {{ $ujian->labelKategoriUsia() }}</p>

<a href="{{ route('hasil-saw.show', $ujian->id) }}" class="btn btn-sm btn-secondary mb-3">Kembali ke Hasil Ranking</a>

<div class="card mb-4">
    <div class="card-header">1. Matriks Keputusan (Nilai Mentah)</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered text-center">
            <thead class="table-light">
                <tr>
                    <th>Peserta</th>
                    @foreach($kriteria as $k)<th>{{ $k->kode }}</th>@endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($pesertaList as $p)
                <tr>
                    <td class="text-start">{{ $p->anggota->nama }}</td>
                    @foreach($kriteria as $k)<td>{{ $matriks[$p->id][$k->id] }}</td>@endforeach
                </tr>
                @endforeach
                <tr class="table-secondary fw-bold">
                    <td>Max</td>
                    @foreach($kriteria as $k)
                        <td>{{ $maxPerKriteria[$k->id] }}</td>
                    @endforeach
                </tr>
                <tr class="table-secondary fw-bold">
                    <td>Min</td>
                    @foreach($kriteria as $k)
                        <td>{{ $minPerKriteria[$k->id] }}</td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">2. Matriks Normalisasi (rij = xij / max xij)</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered text-center">
            <thead class="table-light">
                <tr>
                    <th>Peserta</th>
                    @foreach($kriteria as $k)<th>{{ $k->kode }}</th>@endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($pesertaList as $p)
                <tr>
                    <td class="text-start">{{ $p->anggota->nama }}</td>
                    @foreach($kriteria as $k)<td>{{ number_format($normalisasi[$p->id][$k->id], 4) }}</td>@endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">3. Bobot Kriteria yang Digunakan</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered text-center">
            <thead class="table-light">
                <tr>@foreach($kriteria as $k)<th>{{ $k->kode }}</th>@endforeach</tr>
            </thead>
            <tbody>
                <tr>@foreach($kriteria as $k)<td>{{ number_format($k->bobot, 2) }}</td>@endforeach</tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
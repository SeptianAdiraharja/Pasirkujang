@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-1">Hasil Perankingan SAW</h4>
        <p class="text-muted mb-0">
            {{ $ujian->labelJenisKategori() }} — {{ $ujian->labelKategoriUsia() }} |
            Ambang Batas: <strong>{{ number_format($ujian->ambang_batas, 4) }}</strong>
        </p>
    </div>
    <div>
        <a href="{{ route('hasil-saw.index') }}" class="btn btn-outline-secondary">Kembali</a>
        <a href="{{ route('hasil-saw.detail', $ujian->id) }}" class="btn btn-outline-secondary">Detail Perhitungan</a>
        <a href="{{ route('hasil-saw.export-pdf', $ujian->id) }}" class="btn btn-outline-danger">Export PDF</a>
        <a href="{{ route('hasil-saw.export-excel', $ujian->id) }}" class="btn btn-outline-success">Export Excel</a>
        @if(auth()->user()->isAdmin())
        <form action="{{ route('hasil-saw.hitung', $ujian->id) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-primary">Hitung / Update Ranking</button>
        </form>
        @endif
    </div>
</div>

@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="80">Ranking</th>
                    <th>Nama Peserta</th>
                    <th>Sabuk Diuji</th>
                    <th width="150">Nilai Preferensi (V)</th>
                    <th width="150">Status Otomatis</th>
                    @if(auth()->user()->isAdmin())
                    <th width="200">Override Manual</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($hasil as $item)
                <tr class="{{ $item->ranking == 1 ? 'table-success' : '' }}">
                    <td><strong>#{{ $item->ranking }}</strong></td>
                    <td>{{ $item->pesertaUjian->anggota->nama }}</td>
                    <td><span class="badge bg-primary">{{ ucfirst($item->pesertaUjian->anggota->sabuk_diuji) }}</span></td>
                    <td>{{ number_format($item->nilai_preferensi, 4) }}</td>
                    <td>
                        @if($item->keterangan == 'lulus')
                            <span class="badge bg-success">Lulus</span>
                        @else
                            <span class="badge bg-danger">Tidak Lulus</span>
                        @endif
                    </td>
                    @if(auth()->user()->isAdmin())
                    <td>
                        <form action="{{ route('hasil-saw.keterangan', [$ujian->id, $item->id]) }}" method="POST" class="d-flex gap-2">
                            @csrf
                            @method('PUT')
                            <select name="keterangan" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="lulus" {{ $item->keterangan == 'lulus' ? 'selected' : '' }}>Lulus</option>
                                <option value="tidak_lulus" {{ $item->keterangan == 'tidak_lulus' ? 'selected' : '' }}>Tidak Lulus</option>
                            </select>
                        </form>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        Belum ada hasil perhitungan. Klik "Hitung / Update Ranking" di atas.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
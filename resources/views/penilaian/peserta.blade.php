@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-1">Input Nilai Peserta</h4>
        <p class="text-muted mb-0">
            {{ $ujian->labelJenisKategori() }} — {{ $ujian->labelKategoriUsia() }}
            ({{ $ujian->periodeUkt->nama_periode }})
        </p>
    </div>
    <a href="{{ route('penilaian.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama Peserta</th>
                    <th>Sabuk Diuji</th>
                    <th width="200">Status Penilaian</th>
                    <th width="150" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesertaUjian as $item)
                <tr>
                    <td>{{ $item->anggota->nama }}</td>
                    <td><span class="badge bg-primary">{{ ucfirst($item->anggota->sabuk_diuji) }}</span></td>
                    <td>
                        @if($item->penilaian_count == 0)
                            <span class="badge bg-danger">Belum Dinilai</span>
                        @elseif($item->penilaian_count < $jumlahKriteria)
                            <span class="badge bg-warning text-dark">Sebagian ({{ $item->penilaian_count }}/{{ $jumlahKriteria }})</span>
                        @else
                            <span class="badge bg-success">Lengkap ({{ $item->penilaian_count }}/{{ $jumlahKriteria }})</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('penilaian.create', [$ujian->id, $item->id]) }}" class="btn btn-sm btn-primary">
                            {{ $item->penilaian_count == 0 ? 'Input Nilai' : 'Edit Nilai' }}
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Belum ada peserta di ujian ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
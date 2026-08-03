@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-1">Kelola Peserta Ujian</h4>
        <p class="text-muted mb-0">
            {{ $ujian->labelJenisKategori() }} — {{ $ujian->labelKategoriUsia() }}
            <span class="badge {{ $ujian->status == 'draf' ? 'bg-secondary' : ($ujian->status == 'berlangsung' ? 'bg-warning text-dark' : 'bg-success') }}">
                {{ ucfirst($ujian->status) }}
            </span>
        </p>
    </div>
    <a href="{{ route('ujian.index') }}" class="btn btn-outline-secondary">Kembali ke Daftar Ujian</a>
</div>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row g-3">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">Peserta Terdaftar ({{ $peserta->count() }} orang)</div>
            <div class="card-body">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Sabuk Diuji</th>
                            @if($ujian->status == 'draf')
                            <th width="100" class="text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peserta as $item)
                        <tr>
                            <td>{{ $item->anggota->nama }}</td>
                            <td><span class="badge bg-primary">{{ ucfirst($item->anggota->sabuk_diuji) }}</span></td>
                            @if($ujian->status == 'draf')
                            <td class="text-center">
                                <form action="{{ route('peserta-ujian.destroy', [$ujian->id, $item->id]) }}" method="POST"
                                    onsubmit="return confirm('Keluarkan peserta ini dari ujian?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Keluarkan</button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Belum ada peserta terdaftar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card">
             <div class="card-header d-flex justify-content-between align-items-center">
                <span>Daftarkan Peserta Baru</span>
                @if($ujian->status == 'draf')
                <a href="{{ route('import-peserta.create', $ujian->id) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-upload"></i> Import Excel
                </a>
                @endif
            </div>
            <div class="card-body">
                @if($ujian->status !== 'draf')
                    <p class="text-muted mb-0">Pendaftaran peserta ditutup karena ujian sudah tidak berstatus Draf.</p>
                @elseif($anggotaTersedia->isEmpty())
                    <p class="text-muted mb-0">
                        Tidak ada anggota yang tersedia. Pastikan ada anggota dengan kategori usia
                        <strong>{{ $ujian->labelKategoriUsia() }}</strong> yang belum terdaftar di kategori lain pada periode ini.
                    </p>
                @else
                    <form action="{{ route('peserta-ujian.store', $ujian->id) }}" method="POST">
                        @csrf
                        <div class="mb-3" style="max-height: 300px; overflow-y: auto;">
                            @foreach($anggotaTersedia as $a)
                            <div class="form-check">
                                <input type="checkbox" name="anggota_id[]" value="{{ $a->id }}"
                                    class="form-check-input" id="anggota{{ $a->id }}">
                                <label class="form-check-label" for="anggota{{ $a->id }}">
                                    {{ $a->nama }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Daftarkan Peserta Terpilih</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<h4 class="mb-1">Input Nilai — {{ $pesertaUjian->anggota->nama }}</h4>
<p class="text-muted">
    {{ $ujian->labelJenisKategori() }} — {{ $ujian->labelKategoriUsia() }} |
    Sabuk yang diuji: <span class="badge bg-primary">{{ ucfirst($pesertaUjian->anggota->sabuk_diuji) }}</span>
</p>

<div class="card">
    <div class="card-body">
        <form action="{{ route('penilaian.store', [$ujian->id, $pesertaUjian->id]) }}" method="POST">
            @csrf

            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">Kode</th>
                        <th>Kriteria</th>
                        <th width="100">Jenis</th>
                        <th width="180">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kriteria as $item)
                    @php
                        $jenis = strtolower($item->jenis ?? $item->tipe ?? 'benefit');
                    @endphp
                    <tr>
                        <td>{{ $item->kode }}</td>
                        <td>{{ $item->nama_kriteria }}</td>
                        <td>
                            <span class="badge {{ $jenis === 'cost' ? 'bg-warning text-dark' : 'bg-info' }}">
                                {{ strtoupper($jenis) }}
                            </span>
                        </td>
                        <td>
                            <input type="number" name="nilai[{{ $item->id }}]" class="form-control"
                                min="0" max="100" step="1"
                                value="{{ $nilaiLama[$item->id] ?? 0 }}" required>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('penilaian.peserta', $ujian->id) }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Nilai</button>
            </div>
        </form>
    </div>
</div>
@endsection
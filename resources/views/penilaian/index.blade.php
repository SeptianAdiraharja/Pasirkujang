@extends('layouts.app')

@section('content')
<h4 class="mb-1">Input Penilaian</h4>
<p class="text-muted">Pilih sesi ujian yang sedang berlangsung untuk mulai menilai peserta.</p>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Periode</th>
                    <th>Jenis Kategori</th>
                    <th>Kategori Usia</th>
                    <th width="100">Peserta</th>
                    <th width="130" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ujian as $item)
                <tr>
                    <td>{{ $item->periodeUkt->nama_periode }}</td>
                    <td>{{ $item->labelJenisKategori() }}</td>
                    <td>{{ $item->labelKategoriUsia() }}</td>
                    <td>{{ $item->peserta_ujian_count }} orang</td>
                    <td class="text-center">
                        <a href="{{ route('penilaian.peserta', $item->id) }}" class="btn btn-sm btn-primary">
                            Nilai Peserta
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        Tidak ada ujian yang sedang berlangsung. Mulai sesi ujian dulu di menu Ujian.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
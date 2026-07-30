@extends('layouts.app')

@section('content')
<h4 class="mb-1">Hasil SAW per Kategori</h4>
<p class="text-muted">Pilih sesi ujian untuk melihat perankingan dan status kelulusan.</p>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Periode</th>
                    <th>Jenis Kategori</th>
                    <th>Kategori Usia</th>
                    <th width="100">Peserta</th>
                    <th width="130">Status Ujian</th>
                    <th width="150" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ujian as $item)
                <tr>
                    <td>{{ $item->periodeUkt->nama_periode }}</td>
                    <td>{{ $item->labelJenisKategori() }}</td>
                    <td>{{ $item->labelKategoriUsia() }}</td>
                    <td>{{ $item->peserta_ujian_count }} orang</td>
                    <td>
                        <span class="badge {{ $item->status == 'berlangsung' ? 'bg-warning text-dark' : 'bg-success' }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('hasil-saw.show', $item->id) }}" class="btn btn-sm btn-primary">Lihat Hasil</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada ujian yang berlangsung/selesai.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
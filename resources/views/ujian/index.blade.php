@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-1">Sesi Ujian</h4>
        <p class="text-muted mb-0">Periode: <strong>{{ $periodeAktif->nama_periode }}</strong></p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate">
        + Tambah Sesi Ujian
    </button>
</div>

<div class="card">
    
    <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Jenis Kategori</th>
                    <th>Kategori Usia</th>
                    <th width="120">Ambang Batas</th>
                    <th width="100">Peserta</th>
                    <th width="130">Status</th>
                    <th width="280" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ujian as $item)
                <tr>
                    <td>{{ $item->labelJenisKategori() }}</td>
                    <td>{{ $item->labelKategoriUsia() }}</td>
                    <td>{{ number_format($item->ambang_batas, 4) }}</td>
                    <td>{{ $item->peserta_ujian_count }} orang</td>
                    <td>
                        @if($item->status == 'draf')
                            <span class="badge bg-secondary">Draf</span>
                        @elseif($item->status == 'berlangsung')
                            <span class="badge bg-warning text-dark">Berlangsung</span>
                        @else
                            <span class="badge bg-success">Selesai</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('peserta-ujian.index', $item->id) }}" class="btn btn-sm btn-outline-primary">
                            Kelola Peserta
                        </a>

                        @if($item->status == 'draf')
                            <button type="button" class="btn btn-sm btn-warning"
                                data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id }}">
                                Edit
                            </button>
                            <form action="{{ route('ujian.mulai', $item->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Mulai ujian ini? Setelah dimulai, kategori tidak bisa diubah lagi.')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Mulai Ujian</button>
                            </form>
                            <form action="{{ route('ujian.destroy', $item->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus sesi ujian ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        @elseif($item->status == 'berlangsung')
                            <form action="{{ route('ujian.selesai', $item->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Tandai ujian ini selesai?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success">Tandai Selesai</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        Belum ada sesi ujian. Klik "Tambah Sesi Ujian" untuk membuat.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modalCreate" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('ujian.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Sesi Ujian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @include('ujian.form')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit (hanya ambang batas) --}}
@foreach($ujian as $item)
<div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('ujian.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit: {{ $item->labelJenisKategori() }} - {{ $item->labelKategoriUsia() }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Ambang Batas Kelulusan (V minimal)</label>
                        <input type="number" step="0.0001" min="0" max="1" name="ambang_batas" class="form-control"
                            value="{{ $item->ambang_batas }}" required>
                    </div>
                    <p class="text-muted small mb-0">
                        Jenis kategori dan kategori usia tidak bisa diubah setelah sesi ujian dibuat.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@endsection
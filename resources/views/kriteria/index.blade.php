@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    {{-- Page Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Data Kriteria Penilaian UKT</h4>
            <p class="text-muted mb-0">Atur kriteria, bobot, dan jenis atribut untuk perhitungan sistem keputusan.</p>
        </div>
        <div>
            <button type="button" class="btn btn-primary rounded-2 px-3 fw-medium shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCreate">
                <i class="bi bi-plus-lg me-1"></i> Tambah Kriteria
            </button>
        </div>
    </div>

    {{-- Total Bobot Status Banner --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4 overflow-hidden">
        <div class="card-body p-3 {{ $totalBobot == 1 ? 'bg-success bg-opacity-10' : 'bg-warning bg-opacity-10' }}">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-md rounded-circle d-flex align-items-center justify-content-center fs-4 {{ $totalBobot == 1 ? 'bg-success text-white' : 'bg-warning text-dark' }}" style="width: 44px; height: 44px;">
                        <i class="bi {{ $totalBobot == 1 ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' }}"></i>
                    </div>
                    <div>
                        <span class="d-block small text-muted lh-1">Akumulasi Total Bobot</span>
                        <strong class="fs-5 {{ $totalBobot == 1 ? 'text-success' : 'text-warning-emphasis' }}">
                            {{ number_format($totalBobot * 100, 1) }}% <span class="fs-6 fw-normal text-muted">({{ number_format($totalBobot, 2) }})</span>
                        </strong>
                    </div>
                </div>
                <div>
                    @if($totalBobot == 1)
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2 fw-medium">
                            <i class="bi bi-shield-check me-1"></i>Sudah Sesuai (100%)
                        </span>
                    @else
                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3 py-2 fw-medium">
                            <i class="bi bi-info-circle me-1"></i>Belum 100%, Mohon Disesuaikan
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Data Table Card --}}
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase text-secondary fw-semibold small">
                    <tr>
                        <th class="ps-4 py-3" style="width: 12%;">Kode</th>
                        <th class="py-3" style="width: 40%;">Nama Kriteria</th>
                        <th class="py-3" style="width: 18%;">Bobot</th>
                        <th class="py-3" style="width: 15%;">Jenis Atribut</th>
                        <th class="pe-4 py-3 text-end" style="width: 15%;">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($kriteria as $item)
                    <tr>
                        <td class="ps-4">
                            <span class="badge bg-light text-dark border fw-mono fs-6 px-2 py-1">
                                {{ $item->kode }}
                            </span>
                        </td>
                        <td class="fw-semibold text-dark">
                            {{ $item->nama_kriteria }}
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-semibold text-dark">{{ number_format($item->bobot, 2) }}</span>
                                <small class="text-muted">({{ number_format($item->bobot * 100, 0) }}%)</small>
                            </div>
                        </td>
                        <td>
                            @if(strtolower($item->jenis) == 'benefit')
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-2 px-2 py-1 fw-medium">
                                    <i class="bi bi-graph-up-arrow me-1"></i>Benefit
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-2 px-2 py-1 fw-medium">
                                    <i class="bi bi-graph-down-arrow me-1"></i>Cost
                                </span>
                            @endif
                        </td>
                        <td class="pe-4 text-end">
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-warning rounded-start-2 px-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEdit{{ $item->id }}"
                                    title="Edit Kriteria">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </button>
                                <form action="{{ route('kriteria.destroy', $item->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus kriteria {{ $item->kode }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger rounded-end-2 px-2" title="Hapus Kriteria">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="py-3">
                                <i class="bi bi-list-task text-muted display-4 d-block mb-2"></i>
                                <p class="text-muted fw-medium mb-0">Belum ada data kriteria penilaian.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-3">
            <form action="{{ route('kriteria.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="bi bi-plus-circle text-primary me-2"></i>Tambah Kriteria
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    @include('kriteria.form', ['item' => null])
                </div>
                <div class="modal-footer border-top-0 pt-0 p-4">
                    <button type="button" class="btn btn-outline-secondary rounded-2 px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-2 px-4 fw-medium">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit --}}
@foreach($kriteria as $item)
<div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-3">
            <form action="{{ route('kriteria.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="bi bi-pencil-square text-warning me-2"></i>Edit Kriteria: <span class="text-primary">{{ $item->kode }}</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    @include('kriteria.form', ['item' => $item])
                </div>
                <div class="modal-footer border-top-0 pt-0 p-4">
                    <button type="button" class="btn btn-outline-secondary rounded-2 px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning rounded-2 px-4 fw-medium text-dark">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@endsection
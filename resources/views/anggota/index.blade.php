@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    {{-- Page Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Data Anggota Peserta UKT</h4>
            <p class="text-muted mb-0">Kelola informasi seluruh anggota yang terdaftar dalam Ujian Kenaikan Tingkat.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-primary rounded-2 px-3 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCreate">
                <i class="bi bi-person-plus-fill me-1"></i> Tambah Anggota
            </button>
        </div>
    </div>

    {{-- Alert Notification --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Main Table Card --}}
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-uppercase text-secondary fw-semibold small">
                        <tr>
                            <th class="ps-4 py-3" style="width: 25%;">Nama Anggota</th>
                            <th class="py-3" style="width: 10%;">Usia</th>
                            <th class="py-3" style="width: 10%;">JK</th>
                            <th class="py-3" style="width: 15%;">Sabuk Sekarang</th>
                            <th class="py-3" style="width: 15%;">Sabuk Diuji</th>
                            <th class="py-3" style="width: 15%;">Kategori</th>
                            <th class="pe-4 py-3 text-center" style="width: 10%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($anggota as $item)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold fs-6" style="width: 38px; height: 38px;">
                                        {{ strtoupper(substr($item->nama, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="fw-semibold text-dark d-block">{{ $item->nama }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="fw-medium text-secondary">{{ $item->usia }} Thn</span>
                            </td>
                            <td>
                                @if(in_array(strtolower($item->jenis_kelamin), ['l', 'laki-laki', 'pria']))
                                    <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-2.5 py-1">
                                        <i class="bi bi-gender-male me-1"></i>L
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-2.5 py-1">
                                        <i class="bi bi-gender-female me-1"></i>P
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-2 px-2.5 py-1.5 fw-medium">
                                    <i class="bi bi-shield me-1"></i>{{ ucfirst($item->sabuk_sekarang) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-2 px-2.5 py-1.5 fw-medium">
                                    <i class="bi bi-shield-check me-1"></i>{{ ucfirst($item->sabuk_diuji) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border rounded-2 px-2.5 py-1.5 fw-normal">
                                    {{ str_replace('_', ' ', ucfirst($item->kategori)) }}
                                </span>
                            </td>
                            <td class="pe-4 text-center">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-warning rounded-2 px-2 py-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEdit{{ $item->id }}"
                                        title="Edit Data">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('anggota.destroy', $item->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus data anggota {{ $item->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-2 px-2 py-1" title="Hapus Data">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="py-3">
                                    <i class="bi bi-people text-muted display-5 d-block mb-2"></i>
                                    <p class="text-muted fw-medium mb-2">Belum ada data anggota yang terdaftar.</p>
                                    <button type="button" class="btn btn-sm btn-primary rounded-2 px-3" data-bs-toggle="modal" data-bs-target="#modalCreate">
                                        <i class="bi bi-plus-lg me-1"></i> Tambah Anggota Pertama
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-3">
            <form action="{{ route('anggota.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-light py-3 border-bottom-0">
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i class="bi bi-person-plus"></i>
                        </div>
                        <h5 class="modal-title fw-bold text-dark fs-6">Tambah Anggota Peserta</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    @include('anggota.form', ['item' => null])
                </div>
                <div class="modal-footer bg-light py-2 border-top-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-2 px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary rounded-2 px-3 fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit --}}
@foreach($anggota as $item)
    <div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-3">
                <form action="{{ route('anggota.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header bg-light py-3 border-bottom-0">
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-sm bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                <i class="bi bi-pencil-square"></i>
                            </div>
                            <h5 class="modal-title fw-bold text-dark fs-6">Edit Anggota: {{ $item->nama }}</h5>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        @include('anggota.form', ['item' => $item])
                    </div>
                    <div class="modal-footer bg-light py-2 border-top-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-2 px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-warning rounded-2 px-3 fw-semibold">
                            <i class="bi bi-check-circle me-1"></i> Perbarui
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

@endsection
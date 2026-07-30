@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Dashboard Overview</h4>
            <p class="text-muted mb-0 small">Sistem Pendukung Keputusan UKT — Perguruan Silat Pasir Kujang</p>
        </div>
        @if($periodeAktif)
            <div class="d-flex align-items-center gap-2 bg-white px-3 py-2 rounded-3 shadow-sm border">
                <i class="bi bi-calendar2-check-fill text-success fs-5"></i>
                <div>
                    <div class="text-muted small lh-1" style="font-size: 11px;">PERIODE AKTIF</div>
                    <span class="fw-bold text-dark fs-6">{{ $periodeAktif->nama_periode }}</span>
                </div>
            </div>
        @endif
    </div>

    @if(!$periodeAktif)
        <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center justify-content-between p-3 mb-4 rounded-3" role="alert">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-exclamation-triangle-fill fs-3 text-warning"></i>
                <div>
                    <h6 class="fw-bold mb-1 text-dark">Belum ada Periode UKT yang Aktif</h6>
                    <p class="mb-0 text-muted small">Aktifkan atau buat periode baru untuk memproses penilaian dan statistik UKT.</p>
                </div>
            </div>
            <a href="{{ route('periode-ukt.index') }}" class="btn btn-warning btn-sm text-dark fw-semibold px-3">
                <i class="bi bi-gear-fill me-1"></i> Kelola Periode
            </a>
        </div>
    @endif

    {{-- Kartu Statistik Utama --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 rounded-3">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Total Anggota</div>
                        <h3 class="fw-bold mb-0 text-dark">{{ number_format($totalAnggota) }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 rounded-3">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="bg-info bg-opacity-10 text-info p-3 rounded-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-sliders fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Kriteria Penilaian</div>
                        <h3 class="fw-bold mb-0 text-dark">{{ number_format($totalKriteria) }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 rounded-3">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="bg-secondary bg-opacity-10 text-secondary p-3 rounded-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-calendar-range-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Total Periode</div>
                        <h3 class="fw-bold mb-0 text-dark">{{ number_format($totalPeriode) }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 rounded-3">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="bg-dark bg-opacity-10 text-dark p-3 rounded-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-award-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Sesi Ujian (Aktif)</div>
                        <h3 class="fw-bold mb-0 text-dark">{{ number_format($totalUjian) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($periodeAktif)

    {{-- Ringkasan Kelulusan Gabungan --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 rounded-3 bg-white border-start border-4 border-primary">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small fw-medium">Peserta Terdaftar</span>
                            <h2 class="fw-bold mb-0 text-primary mt-1">{{ number_format($totalPesertaPeriode) }}</h2>
                        </div>
                        <i class="bi bi-person-lines-fill fs-1 text-primary opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 rounded-3 bg-white border-start border-4 border-success">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small fw-medium">Total Lulus</span>
                            <h2 class="fw-bold mb-0 text-success mt-1">{{ number_format($totalLulus) }}</h2>
                        </div>
                        <i class="bi bi-check-circle-fill fs-1 text-success opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 rounded-3 bg-white border-start border-4 border-danger">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small fw-medium">Total Tidak Lulus</span>
                            <h2 class="fw-bold mb-0 text-danger mt-1">{{ number_format($totalTidakLulus) }}</h2>
                        </div>
                        <i class="bi bi-x-circle-fill fs-1 text-danger opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart Section --}}
    @if($totalPesertaPeriode > 0)
    <div class="row g-3 mb-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100 rounded-3">
                <div class="card-header bg-transparent border-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-pie-chart-fill me-2 text-primary"></i>Proporsi Kelulusan</h6>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center p-3">
                    <div style="position: relative; height: 240px; width: 100%;">
                        <canvas id="chartKelulusan"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100 rounded-3">
                <div class="card-header bg-transparent border-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-bar-chart-fill me-2 text-primary"></i>Lulus vs Tidak Lulus per Sesi</h6>
                </div>
                <div class="card-body p-3">
                    <div style="position: relative; height: 240px; width: 100%;">
                        <canvas id="chartPerUjian"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Rincian Per Sesi Ujian --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-transparent border-0 pt-3 pb-2 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-journal-text me-2 text-primary"></i>Rincian Sesi Ujian Periode Ini</h6>
            <span class="badge bg-light text-dark fw-normal border">{{ $ujianList->count() }} Sesi</span>
        </div>
        <div class="card-body p-3">
            @forelse($ujianList as $ujian)
            <div class="p-3 mb-3 bg-light rounded-3 border">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-bold text-dark fs-6">{{ $ujian->labelJenisKategori() }}</span>
                        <span class="text-muted">•</span>
                        <span class="text-secondary fw-medium">{{ $ujian->labelKategoriUsia() }}</span>

                        @php
                            $badgeClass = match($ujian->status) {
                                'draf' => 'bg-secondary bg-opacity-10 text-secondary border border-secondary',
                                'berlangsung' => 'bg-warning bg-opacity-10 text-warning-emphasis border border-warning',
                                'selesai' => 'bg-success bg-opacity-10 text-success border border-success',
                                default => 'bg-secondary'
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }} ms-1 text-capitalize px-2 py-1">
                            {{ $ujian->status }}
                        </span>
                    </div>

                    <div>
                        @if(auth()->user()->isAdmin())
                            @if($ujian->status == 'draf')
                                <a href="{{ route('peserta-ujian.index', $ujian->id) }}" class="btn btn-sm btn-outline-primary rounded-2 px-3">
                                    <i class="bi bi-person-plus-fill me-1"></i> Kelola Peserta
                                </a>
                            @else
                                <a href="{{ route('hasil-saw.show', $ujian->id) }}" class="btn btn-sm btn-primary rounded-2 px-3">
                                    <i class="bi bi-eye-fill me-1"></i> Lihat Hasil
                                </a>
                            @endif
                        @endif
                    </div>
                </div>

                {{-- Metric Mini Cards --}}
                <div class="row text-center g-2 mb-3">
                    <div class="col-3">
                        <div class="p-2 bg-white rounded border">
                            <div class="text-muted small" style="font-size: 11px;">PESERTA</div>
                            <div class="fw-bold text-dark fs-6">{{ $ujian->jumlah_peserta }}</div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-white rounded border">
                            <div class="text-muted small" style="font-size: 11px;">SUDAH DINILAI</div>
                            <div class="fw-bold text-dark fs-6">{{ $ujian->sudah_dinilai }} <span class="text-muted fs-7">/ {{ $ujian->jumlah_peserta }}</span></div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-white rounded border">
                            <div class="text-muted small" style="font-size: 11px;">LULUS</div>
                            <div class="fw-bold text-success fs-6">{{ $ujian->total_lulus }}</div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-white rounded border">
                            <div class="text-muted small" style="font-size: 11px;">TIDAK LULUS</div>
                            <div class="fw-bold text-danger fs-6">{{ $ujian->total_tidak_lulus }}</div>
                        </div>
                    </div>
                </div>

                {{-- Progress Bar Penilaian --}}
                @php
                    $persen = $ujian->jumlah_peserta > 0 ? round(($ujian->sudah_dinilai / $ujian->jumlah_peserta) * 100) : 0;
                @endphp
                <div class="d-flex justify-content-between align-items-center small text-muted mb-1" style="font-size: 12px;">
                    <span>Progress Penilaian</span>
                    <span class="fw-bold text-dark">{{ $persen }}%</span>
                </div>
                <div class="progress rounded-pill" style="height: 6px;">
                    <div class="progress-bar bg-success rounded-pill" role="progressbar" style="width: {{ $persen }}%" aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
            @empty
            <div class="text-center py-4">
                <i class="bi bi-inbox fs-1 text-muted opacity-50"></i>
                <p class="text-muted mt-2 mb-2">Belum ada sesi ujian di periode aktif ini.</p>
                <a href="{{ route('ujian.index') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Sesi Ujian
                </a>
            </div>
            @endforelse
        </div>
    </div>

    @endif
</div>
@endsection

@if($periodeAktif && $totalPesertaPeriode > 0)
@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Chart Config Default
        Chart.defaults.font.family = "'Inter', 'Segoe UI', sans-serif";
        Chart.defaults.color = '#64748b';

        // Donut chart: proporsi kelulusan gabungan
        const ctxKelulusan = document.getElementById('chartKelulusan');
        if (ctxKelulusan) {
            new Chart(ctxKelulusan, {
                type: 'doughnut',
                data: {
                    labels: ['Lulus', 'Tidak Lulus'],
                    datasets: [{
                        data: [{{ $totalLulus }}, {{ $totalTidakLulus }}],
                        backgroundColor: ['#10b981', '#ef4444'],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' }
                    },
                    cutout: '70%'
                }
            });
        }

        // Bar chart: lulus vs tidak lulus per sesi ujian
        const ctxPerUjian = document.getElementById('chartPerUjian');
        if (ctxPerUjian) {
            new Chart(ctxPerUjian, {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [
                        {
                            label: 'Lulus',
                            data: @json($chartLulus),
                            backgroundColor: '#10b981',
                            borderRadius: 4
                        },
                        {
                            label: 'Tidak Lulus',
                            data: @json($chartTidakLulus),
                            backgroundColor: '#ef4444',
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            stacked: true,
                            grid: { display: false }
                        },
                        y: {
                            stacked: true,
                            beginAtZero: true,
                            ticks: { stepSize: 1 }
                        }
                    },
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });
        }
    });
</script>
@endpush
@endif
@extends('layouts.app')

@section('content')
<h4 class="mb-1">Import Peserta & Nilai dari Excel</h4>
<p class="text-muted">{{ $ujian->labelJenisKategori() }} — {{ $ujian->labelKategoriUsia() }}</p>

<div class="card">
    <div class="card-body">
        <form action="{{ route('import-peserta.store', $ujian->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">File Excel (.xlsx)</label>
                <input type="file" name="file" class="form-control" accept=".xlsx,.xls" required>
                <div class="form-text">
                    Kolom wajib: No, ID Anggota, Nama Peserta, Sabuk Saat Ini, lalu kolom nilai kriteria
                    diawali kode (contoh: "C1 (Mental Spiritual)").
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Sabuk yang Diuji (berlaku untuk semua peserta di file ini)</label>
                <select name="sabuk_diuji" class="form-select" required>
                    <option value="putih">Putih</option>
                    <option value="kuning">Kuning</option>
                    <option value="oren">Oren</option>
                    <option value="merah">Merah</option>
                </select>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('peserta-ujian.index', $ujian->id) }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Import Sekarang</button>
            </div>
        </form>
    </div>
</div>
@endsection
{{-- Kode Kriteria --}}
<div class="mb-3">
    <label class="form-label fw-semibold">Kode Kriteria <span class="text-danger">*</span></label>
    <div class="input-group">
        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-tag"></i></span>
        <input type="text" name="kode"
            class="form-control border-start-0 ps-0 @error('kode') is-invalid @enderror"
            value="{{ old('kode', $item->kode ?? '') }}"
            placeholder="Contoh: C1" required>
    </div>
    @error('kode')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

{{-- Nama Kriteria --}}
<div class="mb-3">
    <label class="form-label fw-semibold">Nama Kriteria <span class="text-danger">*</span></label>
    <div class="input-group">
        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-file-earmark-text"></i></span>
        <input type="text" name="nama_kriteria"
            class="form-control border-start-0 ps-0 @error('nama_kriteria') is-invalid @enderror"
            value="{{ old('nama_kriteria', $item->nama_kriteria ?? '') }}"
            placeholder="Contoh: Penghasilan Orang Tua" required>
    </div>
    @error('nama_kriteria')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

{{-- Bobot --}}
<div class="mb-3">
    <label class="form-label fw-semibold">Bobot Kriteria (0 - 1) <span class="text-danger">*</span></label>
    <div class="input-group mb-1">
        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-percent"></i></span>
        <input type="number" step="0.01" min="0" max="1" name="bobot"
            class="form-control border-start-0 ps-0 @error('bobot') is-invalid @enderror"
            value="{{ old('bobot', $item->bobot ?? '') }}"
            placeholder="Contoh: 0.25" required>
    </div>
    <div class="form-text text-muted small">
        Gunakan desimal (misal: 0.25 untuk 25%). Bobot kriteria lain akan otomatis menyesuaikan (proporsional) agar total tetap 100%.
    </div>
    @error('bobot')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

{{-- Jenis --}}
<div class="mb-3">
    <label class="form-label fw-semibold">Jenis Kriteria <span class="text-danger">*</span></label>
    <div class="input-group">
        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-diagram-3"></i></span>
        <select name="jenis" class="form-select border-start-0 ps-0 @error('jenis') is-invalid @enderror" required>
            <option value="" disabled {{ !isset($item) ? 'selected' : '' }}>-- Pilih Jenis --</option>
            <option value="benefit" {{ (old('jenis', $item->jenis ?? '') == 'benefit') ? 'selected' : '' }}>Benefit (Semakin tinggi semakin baik)</option>
            <option value="cost" {{ (old('jenis', $item->jenis ?? '') == 'cost') ? 'selected' : '' }}>Cost (Semakin rendah semakin baik)</option>
        </select>
    </div>
    @error('jenis')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
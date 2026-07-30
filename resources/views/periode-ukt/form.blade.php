<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 border-0">
        <h5 class="card-title fw-bold m-0 text-primary">
            <i class="bi bi-calendar-event me-2"></i>Pengaturan Periode UKT
        </h5>
    </div>
    <div class="card-body p-4">
        {{-- Nama Periode --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">Nama Periode <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-pen"></i></span>
                <input type="text" name="nama_periode"
                    class="form-control border-start-0 ps-0 @error('nama_periode') is-invalid @enderror"
                    value="{{ old('nama_periode', $periodeUkt->nama_periode ?? '') }}"
                    placeholder="Contoh: UKT Semester Ganjil 2026" required>
            </div>
            @error('nama_periode')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tanggal Pelaksanaan --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">Tanggal Pelaksanaan <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-calendar3"></i></span>
                <input type="date" name="tanggal_pelaksanaan"
                    class="form-control border-start-0 ps-0 @error('tanggal_pelaksanaan') is-invalid @enderror"
                    value="{{ old('tanggal_pelaksanaan', isset($periodeUkt) ? \Carbon\Carbon::parse($periodeUkt->tanggal_pelaksanaan)->format('Y-m-d') : '') }}" required>
            </div>
            @error('tanggal_pelaksanaan')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Status --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
            <div class="input-group mb-2">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-toggle-on"></i></span>
                <select name="status" class="form-select border-start-0 ps-0 @error('status') is-invalid @enderror" required>
                    <option value="aktif" {{ (old('status', $periodeUkt->status ?? '') == 'aktif') ? 'selected' : '' }}>Aktif</option>
                    <option value="selesai" {{ (old('status', $periodeUkt->status ?? '') == 'selesai') ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div class="form-text text-muted d-flex align-items-center gap-1">
                <i class="bi bi-exclamation-circle text-warning fs-6"></i>
                <span>Jika diset <strong>"Aktif"</strong>, periode aktif lainnya otomatis akan berubah menjadi <strong>"Selesai"</strong>.</span>
            </div>
            @error('status')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Nilai Ambang Batas --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">Nilai Ambang Batas Kelulusan ($V_{minimal}$) <span class="text-danger">*</span></label>
            <div class="input-group mb-2">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-sliders"></i></span>
                <input type="number" step="0.0001" min="0" max="1" name="ambang_batas"
                    class="form-control border-start-0 ps-0 @error('ambang_batas') is-invalid @enderror"
                    value="{{ old('ambang_batas', $periodeUkt->ambang_batas ?? 0.75) }}" placeholder="0.75" required>
            </div>

            <div class="alert alert-info border-0 bg-info-subtle text-info-emphasis p-3 rounded-3 mb-0 small">
                <div class="d-flex align-items-top gap-2">
                    <i class="bi bi-info-circle-fill fs-6 mt-1"></i>
                    <div>
                        Peserta dengan nilai preferensi ($V_i$) $\ge$ nilai ini otomatis dinyatakan <strong>Lulus</strong>.<br>
                        <em>Contoh: 0.75 berarti minimal 75% dari nilai maksimal.</em>
                    </div>
                </div>
            </div>
            @error('ambang_batas')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
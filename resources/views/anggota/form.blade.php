<div class="row g-3">
    {{-- Nama Lengkap --}}
    <div class="col-md-8">
        <label class="form-label fw-semibold text-dark small">
            <i class="bi bi-person me-1 text-primary"></i> Nama Lengkap
        </label>
        <input type="text"
               name="nama"
               class="form-control form-control-sm rounded-2 @error('nama') is-invalid @enderror"
               placeholder="Masukkan nama lengkap"
               value="{{ old('nama', $item->nama ?? '') }}"
               required>
        @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Usia --}}
    <div class="col-md-4">
        <label class="form-label fw-semibold text-dark small">
            <i class="bi bi-calendar-event me-1 text-primary"></i> Usia (Tahun)
        </label>
        <input type="number"
               name="usia"
               class="form-control form-control-sm rounded-2 @error('usia') is-invalid @enderror"
               placeholder="Contoh: 17"
               value="{{ old('usia', $item->usia ?? '') }}"
               min="3"
               max="100"
               required>
        @error('usia')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Jenis Kelamin --}}
    <div class="col-12">
        <label class="form-label fw-semibold text-dark small d-block">
            <i class="bi bi-gender-ambiguous me-1 text-primary"></i> Jenis Kelamin
        </label>
        <div class="d-flex gap-4 pt-1">
            <div class="form-check">
                <input class="form-check-input"
                       type="radio"
                       name="jenis_kelamin"
                       id="jkL"
                       value="L"
                       {{ old('jenis_kelamin', $item->jenis_kelamin ?? '') == 'L' ? 'checked' : '' }}
                       required>
                <label class="form-check-label small" for="jkL">
                    <i class="bi bi-gender-male text-info me-1"></i> Laki-laki
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input"
                       type="radio"
                       name="jenis_kelamin"
                       id="jkP"
                       value="P"
                       {{ old('jenis_kelamin', $item->jenis_kelamin ?? '') == 'P' ? 'checked' : '' }}
                       required>
                <label class="form-check-label small" for="jkP">
                    <i class="bi bi-gender-female text-danger me-1"></i> Perempuan
                </label>
            </div>
        </div>
        @error('jenis_kelamin')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Sabuk Sekarang --}}
    <div class="col-md-6">
        <label class="form-label fw-semibold text-dark small">
            <i class="bi bi-shield me-1 text-primary"></i> Sabuk Sekarang
        </label>
        <select name="sabuk_sekarang" class="form-select form-select-sm rounded-2 @error('sabuk_sekarang') is-invalid @enderror" required>
            <option value="" disabled {{ old('sabuk_sekarang', $item->sabuk_sekarang ?? '') == '' ? 'selected' : '' }}>-- Pilih Sabuk --</option>
            @foreach(['putih' => 'Putih', 'kuning' => 'Kuning', 'oren' => 'Oren', 'merah' => 'Merah'] as $val => $label)
                <option value="{{ $val }}" {{ old('sabuk_sekarang', $item->sabuk_sekarang ?? '') == $val ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('sabuk_sekarang')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Sabuk Diuji --}}
    <div class="col-md-6">
        <label class="form-label fw-semibold text-dark small">
            <i class="bi bi-shield-check me-1 text-primary"></i> Sabuk yang Diuji
        </label>
        <select name="sabuk_diuji" class="form-select form-select-sm rounded-2 @error('sabuk_diuji') is-invalid @enderror" required>
            <option value="" disabled {{ old('sabuk_diuji', $item->sabuk_diuji ?? '') == '' ? 'selected' : '' }}>-- Pilih Tingkatan --</option>
            @foreach(['putih' => 'Putih (Anggota Disahkan)', 'kuning' => 'Kuning (Asisten Pelatih)', 'oren' => 'Oren (Pelatih/Official)', 'merah' => 'Merah (Guru Besar)'] as $val => $label)
                <option value="{{ $val }}" {{ old('sabuk_diuji', $item->sabuk_diuji ?? '') == $val ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('sabuk_diuji')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Kategori --}}
    <div class="col-12">
        <label class="form-label fw-semibold text-dark small">
            <i class="bi bi-trophy me-1 text-primary"></i> Kategori Pertandingan
        </label>
        <select name="kategori" class="form-select form-select-sm rounded-2 @error('kategori') is-invalid @enderror" required>
            <option value="" disabled {{ old('kategori', $item->kategori ?? '') == '' ? 'selected' : '' }}>-- Pilih Kategori --</option>
            @foreach(['usia_dini_1' => 'Usia Dini 1', 'usia_dini_2' => 'Usia Dini 2', 'pra_remaja' => 'Pra Remaja', 'remaja' => 'Remaja', 'dewasa' => 'Dewasa'] as $val => $label)
                <option value="{{ $val }}" {{ old('kategori', $item->kategori ?? '') == $val ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('kategori')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
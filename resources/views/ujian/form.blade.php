<div class="mb-3">
    <label class="form-label">Jenis Kategori</label>
    <select name="jenis_kategori" class="form-select" required>
        <option value="">-- Pilih --</option>
        <option value="jurus_tunggal">Jurus Tunggal</option>
        <option value="tanding">Tanding</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Kategori Usia</label>
    <select name="kategori_usia" class="form-select" required>
        <option value="">-- Pilih --</option>
        <option value="usia_dini_1">Usia Dini 1</option>
        <option value="usia_dini_2">Usia Dini 2</option>
        <option value="pra_remaja">Pra Remaja</option>
        <option value="remaja">Remaja</option>
        <option value="dewasa">Dewasa</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Ambang Batas Kelulusan (V minimal)</label>
    <input type="number" step="0.0001" min="0" max="1" name="ambang_batas" class="form-control" value="0.75" required>
    <div class="form-text">Contoh: 0.75 berarti minimal 75% dari nilai maksimal untuk dinyatakan lulus.</div>
</div>
<div class="mb-3">
    <label class="form-label">Kode</label>
    <input type="text" name="kode" class="form-control" value="{{ old('kode', $kriteria->kode ?? '') }}" placeholder="C1" required>
</div>
<div class="mb-3">
    <label class="form-label">Nama Kriteria</label>
    <input type="text" name="nama" class="form-control" value="{{ old('nama', $kriteria->nama ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Jenis</label>
    <select name="jenis" class="form-select" required>
        @foreach (['cost' => 'Cost', 'benefit' => 'Benefit'] as $val => $label)
            <option value="{{ $val }}" @selected(old('jenis', $kriteria->jenis ?? '') === $val)>{{ $label }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label">Bobot (%)</label>
    <input type="number" step="0.01" min="0" max="100" name="bobot" class="form-control"
           value="{{ old('bobot', isset($kriteria) ? (float) $kriteria->bobot : '') }}" required>
</div>

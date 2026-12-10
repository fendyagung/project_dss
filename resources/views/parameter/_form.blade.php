<div class="mb-3">
    <label class="form-label">Kriteria</label>
    <select name="kriteria_id" class="form-select" required>
        <option value="">-- Pilih kriteria --</option>
        @foreach ($kriteria as $k)
            <option value="{{ $k->id }}" @selected((int) old('kriteria_id', $parameter->kriteria_id ?? 0) === $k->id)>
                {{ $k->kode }} - {{ $k->nama }}
            </option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label">Skor (1-5)</label>
    <input type="number" min="1" max="5" name="skor" class="form-control" value="{{ old('skor', $parameter->skor ?? '') }}" required>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Batas bawah (%) <span class="text-muted small">(boleh kosong)</span></label>
        <input type="number" step="0.01" name="batas_min" class="form-control"
               value="{{ old('batas_min', isset($parameter->batas_min) ? (float) $parameter->batas_min : '') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Batas atas (%) <span class="text-muted small">(boleh kosong)</span></label>
        <input type="number" step="0.01" name="batas_maks" class="form-control"
               value="{{ old('batas_maks', isset($parameter->batas_maks) ? (float) $parameter->batas_maks : '') }}">
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Keterangan rentang</label>
    <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan', $parameter->keterangan ?? '') }}"
           placeholder="mis. > 20,9 atau 19,7 – 20,9" required>
</div>

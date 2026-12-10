<div class="row">
    <div class="col-md-3 mb-3">
        <label class="form-label">Kode</label>
        <input type="text" name="kode" class="form-control" value="{{ old('kode', $desa->kode ?? '') }}" placeholder="A160" required>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Kecamatan</label>
        <input type="text" name="kecamatan" class="form-control" value="{{ old('kecamatan', $desa->kecamatan ?? '') }}" required>
    </div>
    <div class="col-md-5 mb-3">
        <label class="form-label">Nama Desa</label>
        <input type="text" name="nama" class="form-control" value="{{ old('nama', $desa->nama ?? '') }}" required>
    </div>
</div>
<div class="row">
    @foreach (['c1' => 'C1 Layanan Dasar (%)', 'c2' => 'C2 Sosial (%)', 'c3' => 'C3 Ekonomi (%)', 'c4' => 'C4 Lingkungan (%)', 'c5' => 'C5 Aksesibilitas (%)', 'c6' => 'C6 Tata Kelola (%)'] as $f => $label)
        <div class="col-md-4 mb-3">
            <label class="form-label">{{ $label }}</label>
            <input type="number" step="0.01" min="0" max="100" name="{{ $f }}" class="form-control"
                   value="{{ old($f, isset($desa) ? (float) $desa->$f : '') }}" required>
        </div>
    @endforeach
</div>

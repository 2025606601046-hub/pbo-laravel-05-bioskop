<div class="row g-3">
    <div class="col-md-7">
        <label class="form-label small">Nama Studio / Panggung</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $studio->name ?? '') }}" required>
    </div>
    <div class="col-md-5">
        <label class="form-label small">Tipe Ruang Teater</label>
        <select name="theater_type" class="form-select" required>
            @foreach(['Micro Cinema', 'Blackbox Stage', 'Art House Hall'] as $t)
                <option value="{{ $t }}" {{ old('theater_type', $studio->theater_type ?? '') === $t ? 'selected' : '' }}>{{ $t }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label small">Jumlah Baris (3-15)</label>
        <input type="number" name="rows_count" class="form-control" min="3" max="15" value="{{ old('rows_count', $studio->rows_count ?? 6) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label small">Jumlah Kolom (4-20)</label>
        <input type="number" name="cols_count" class="form-control" min="4" max="20" value="{{ old('cols_count', $studio->cols_count ?? 8) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label small">Baris Premiere (Pisahkan Koma)</label>
        <input type="text" name="premiere_rows" class="form-control" value="{{ old('premiere_rows', $studio->premiere_rows ?? 'A,B') }}" placeholder="A,B" required>
    </div>
    <div class="col-12">
        <label class="form-label small">Sistem Tata Suara</label>
        <input type="text" name="sound_system" class="form-control" value="{{ old('sound_system', $studio->sound_system ?? 'Dolby Surround 7.1') }}" required>
    </div>
</div>

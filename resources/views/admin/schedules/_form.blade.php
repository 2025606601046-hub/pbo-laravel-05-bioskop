<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label small">Pilih Film / Teater</label>
        <select name="film_id" class="form-select" required>
            @foreach($films as $f)
                <option value="{{ $f->id }}" {{ old('film_id', $schedule->film_id ?? '') == $f->id ? 'selected' : '' }}>{{ $f->title }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label small">Pilih Studio / Panggung</label>
        <select name="studio_id" class="form-select" required>
            @foreach($studios as $s)
                <option value="{{ $s->id }}" {{ old('studio_id', $schedule->studio_id ?? '') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label small">Tanggal Tayang</label>
        <input type="date" name="show_date" class="form-control" value="{{ old('show_date', $schedule->show_date ?? now()->addDay()->toDateString()) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label small">Jam Mulai</label>
        <input type="time" name="start_time" class="form-control" value="{{ old('start_time', isset($schedule) ? substr($schedule->start_time, 0, 5) : '19:00') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label small">Harga Dasar Kursi (Rp)</label>
        <input type="number" name="base_price" class="form-control" min="15000" step="1000" value="{{ old('base_price', $schedule->base_price ?? 45000) }}" required>
    </div>
    <div class="col-12">
        <label class="form-label small">Catatan Kurator / Sesi Diskusi (Opsional)</label>
        <input type="text" name="curator_note" class="form-control" value="{{ old('curator_note', $schedule->curator_note ?? '') }}" placeholder="Contoh: Disertai sesi diskusi bersama sutradara">
    </div>
</div>

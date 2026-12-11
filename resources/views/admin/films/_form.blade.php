<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label small">Judul Film / Lakon Teater</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $film->title ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label small">Kategori</label>
        <select name="category" class="form-select" required>
            @foreach(['Film Indie', 'Teater Panggung', 'Dokumenter', 'Animasi Eksperimental'] as $cat)
                <option value="{{ $cat }}" {{ old('category', $film->category ?? '') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label small">Sutradara / Komunitas Teater</label>
        <input type="text" name="director" class="form-control" value="{{ old('director', $film->director ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label small">Genre</label>
        <input type="text" name="genre" class="form-control" value="{{ old('genre', $film->genre ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label small">Durasi (Menit)</label>
        <input type="number" name="duration_minutes" class="form-control" value="{{ old('duration_minutes', $film->duration_minutes ?? 90) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label small">Rating Usia</label>
        <select name="age_rating" class="form-select" required>
            @foreach(['SU', '13+', '17+', '21+'] as $r)
                <option value="{{ $r }}" {{ old('age_rating', $film->age_rating ?? '13+') === $r ? 'selected' : '' }}>{{ $r }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label small">Status Tayang</label>
        <select name="status" class="form-select" required>
            <option value="now_showing" {{ old('status', $film->status ?? '') === 'now_showing' ? 'selected' : '' }}>Sedang Tayang</option>
            <option value="coming_soon" {{ old('status', $film->status ?? '') === 'coming_soon' ? 'selected' : '' }}>Segera Tayang</option>
            <option value="archived" {{ old('status', $film->status ?? '') === 'archived' ? 'selected' : '' }}>Arsip</option>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label small">URL Poster (Opsional)</label>
        <input type="url" name="poster_url" class="form-control" value="{{ old('poster_url', $film->poster_url ?? '') }}" placeholder="https://...">
    </div>
    <div class="col-12">
        <label class="form-label small">Sinopsis</label>
        <textarea name="synopsis" rows="3" class="form-control" required>{{ old('synopsis', $film->synopsis ?? '') }}</textarea>
    </div>
</div>

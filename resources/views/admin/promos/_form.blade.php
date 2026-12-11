<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label small">Kode Voucher</label>
        <input type="text" name="code" class="form-control text-uppercase" value="{{ old('code', $promo->code ?? '') }}" required>
    </div>
    <div class="col-md-8">
        <label class="form-label small">Judul Program Promo</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $promo->title ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label small">Diskon (%)</label>
        <input type="number" name="discount_percent" class="form-control" min="5" max="90" value="{{ old('discount_percent', $promo->discount_percent ?? 15) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label small">Maks. Potongan (Rp)</label>
        <input type="number" name="max_discount" class="form-control" min="0" value="{{ old('max_discount', $promo->max_discount ?? 25000) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label small">Min. Transaksi (Rp)</label>
        <input type="number" name="min_purchase" class="form-control" min="0" value="{{ old('min_purchase', $promo->min_purchase ?? 40000) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label small">Kuota Pemakaian</label>
        <input type="number" name="quota" class="form-control" min="0" value="{{ old('quota', $promo->quota ?? 50) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label small">Berlaku Hingga</label>
        <input type="date" name="valid_until" class="form-control" value="{{ old('valid_until', $promo->valid_until ?? now()->addMonth()->toDateString()) }}" required>
    </div>
    <div class="col-12">
        <div class="form-check">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" {{ old('is_active', $promo->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label small" for="isActive">Aktifkan Kode Promo</label>
        </div>
    </div>
</div>

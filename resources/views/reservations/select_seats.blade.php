@extends('layouts.app')

@section('title', 'Pilih Kursi Teater â€” ' . $schedule->film->title)

@push('styles')
<style>
    .screen-curve {
        height: 18px;
        background: linear-gradient(90deg, transparent, #e5a93c, transparent);
        border-radius: 50% / 100% 100% 0 0;
        box-shadow: 0 10px 25px rgba(229, 169, 60, 0.35);
    }
    .seat-checkbox {
        display: none;
    }
    .seat-box {
        width: 44px;
        height: 40px;
        border-radius: 8px 8px 4px 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        font-weight: 700;
        cursor: pointer;
        user-select: none;
        transition: all 0.15s ease;
        border: 1px solid #3c445c;
        background-color: #1f2536;
        color: #dce3f2;
    }
    .seat-box.premiere {
        border-color: #e5a93c;
        background-color: #2c2416;
        color: #f5c469;
    }
    .seat-box:hover:not(.booked) {
        transform: translateY(-2px);
        border-color: #fff;
    }
    .seat-checkbox:checked + .seat-box {
        background-color: #28a745 !important;
        border-color: #5cd678 !important;
        color: #fff !important;
        box-shadow: 0 0 10px rgba(40, 167, 69, 0.6);
    }
    .seat-box.booked {
        background-color: #3a1d24;
        border-color: #6b2937;
        color: #8f5663;
        cursor: not-allowed;
        text-decoration: line-through;
    }
</style>
@endpush

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-cine p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <span class="badge bg-warning text-dark mb-1">{{ $schedule->film->category }}</span>
                    <h4 class="fw-bold mb-1">{{ $schedule->film->title }}</h4>
                    <div class="small text-secondary">
                        {{ $schedule->studio->name }} ({{ $schedule->studio->theater_type }}) &bull;
                        {{ \Carbon\Carbon::parse($schedule->show_date)->format('d M Y') }} Pukul {{ substr($schedule->start_time, 0, 5) }} WIB
                    </div>
                </div>
                @if($isWeekend)
                    <span class="badge bg-danger">Tarif Akhir Pekan (Weekend)</span>
                @else
                    <span class="badge bg-info text-dark">Tarif Hari Kerja (Weekday)</span>
                @endif
            </div>

            @if($schedule->curator_note)
                <div class="alert alert-dark border-warning small py-2 mb-4">
                    <i class="bi bi-info-circle text-warning me-1"></i> <strong>Catatan Kurator:</strong> {{ $schedule->curator_note }}
                </div>
            @endif

            <!-- Layar / Panggung -->
            <div class="text-center mb-4 px-4">
                <div class="screen-curve mb-2"></div>
                <small class="text-secondary text-uppercase tracking-wider">AREA LAYAR / PANGGUNG TEATER</small>
            </div>

            <form id="bookingForm" method="POST" action="{{ route('reservations.store', $schedule->id) }}">
                @csrf
                @php
                    $premiereRows = array_map('trim', explode(',', strtoupper($schedule->studio->premiere_rows)));
                    $rows = range('A', chr(ord('A') + $schedule->studio->rows_count - 1));
                @endphp

                <div class="d-flex flex-column align-items-center gap-2 overflow-auto py-2">
                    @foreach($rows as $rowLetter)
                        @php $isPremiereRow = in_array($rowLetter, $premiereRows, true); @endphp
                        <div class="d-flex align-items-center gap-2">
                            <span class="small fw-bold text-secondary me-1" style="width: 18px;">{{ $rowLetter }}</span>
                            @for($col = 1; $col <= $schedule->studio->cols_count; $col++)
                                @php
                                    $seatCode = $rowLetter . $col;
                                    $isBooked = in_array($seatCode, $bookedSeats, true);
                                    $price = $isPremiereRow
                                        ? $samplePremiere->calculateFinalSeatPrice()
                                        : $sampleRegular->calculateFinalSeatPrice();
                                @endphp
                                <label class="mb-0">
                                    <input type="checkbox"
                                           name="seats[]"
                                           value="{{ $seatCode }}"
                                           class="seat-checkbox"
                                           data-seat="{{ $seatCode }}"
                                           data-type="{{ $isPremiereRow ? 'Premiere Suite' : 'Regular Seat' }}"
                                           data-price="{{ $price }}"
                                           {{ $isBooked ? 'disabled' : '' }}>
                                    <span class="seat-box {{ $isPremiereRow ? 'premiere' : '' }} {{ $isBooked ? 'booked' : '' }}"
                                          title="{{ $seatCode }} - {{ $isPremiereRow ? 'Premiere Suite' : 'Regular Seat' }} (Rp {{ number_format($price, 0, ',', '.') }})">
                                        {{ $seatCode }}
                                    </span>
                                </label>
                                @if($col == floor($schedule->studio->cols_count / 2))
                                    <span style="width: 18px;"></span>
                                @endif
                            @endfor
                        </div>
                    @endforeach
                </div>

                <!-- Legenda -->
                <div class="d-flex flex-wrap justify-content-center gap-4 mt-4 pt-3 border-top border-secondary small">
                    <div class="d-flex align-items-center gap-2">
                        <span class="seat-box" style="width:24px;height:24px;"></span>
                        <span>Regular (Rp {{ number_format($sampleRegular->calculateFinalSeatPrice(), 0, ',', '.') }})</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="seat-box premiere" style="width:24px;height:24px;"></span>
                        <span>Premiere Suite (Rp {{ number_format($samplePremiere->calculateFinalSeatPrice(), 0, ',', '.') }})</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="seat-box" style="width:24px;height:24px;background:#28a745;border-color:#5cd678;"></span>
                        <span>Dipilih</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="seat-box booked" style="width:24px;height:24px;"></span>
                        <span>Terisi</span>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Ringkasan Kalkulasi PBO Real-time -->
    <div class="col-lg-4">
        <div class="card-cine p-4">
            <h5 class="fw-bold mb-3">Ringkasan Reservasi</h5>

            <div class="mb-3 p-3 rounded bg-dark border border-secondary small">
                <div class="fw-bold text-warning mb-1">Fasilitas Kelas Kursi (Polymorphism):</div>
                <div class="mb-1"><strong>Regular:</strong> {{ implode(', ', $sampleRegular->getFacilities()) }}</div>
                <div><strong>Premiere:</strong> {{ implode(', ', $samplePremiere->getFacilities()) }}</div>
            </div>

            <div class="mb-3">
                <div class="small text-secondary mb-1">Kursi Dipilih (Maks. 6 kursi):</div>
                <div id="selectedSeatsList" class="fw-bold text-warning">Belum ada kursi dipilih</div>
            </div>

            <div class="mb-3">
                <label class="form-label small text-secondary">Kode Promo Komunitas (Opsional)</label>
                <input type="text" form="bookingForm" name="promo_code" id="promoCodeInput" class="form-control text-uppercase" placeholder="Contoh: INDIE20">
                @if($promos->count())
                    <div class="small text-secondary mt-1">
                        Tersedia:
                        @foreach($promos as $p)
                            <span class="badge bg-dark border border-secondary text-warning" style="cursor:pointer;" onclick="document.getElementById('promoCodeInput').value='{{ $p->code }}'">{{ $p->code }}</span>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="border-top border-secondary pt-3 small">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-secondary">Subtotal Tiket</span>
                    <span id="subtotalText">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-secondary">Biaya Layanan (Rp 3.500/kursi)</span>
                    <span id="serviceFeeText">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Estimasi Pajak Hiburan (10%)</span>
                    <span id="taxText">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between fw-bold fs-6 text-warning border-top border-secondary pt-2">
                    <span>Estimasi Total</span>
                    <span id="grandTotalText">Rp 0</span>
                </div>
                <div class="text-secondary mt-1" style="font-size: 0.72rem;">*Diskon promo dihitung otomatis saat konfirmasi.</div>
            </div>

            <button type="submit" form="bookingForm" class="btn btn-gold w-100 mt-4 py-2">
                <i class="bi bi-check2-circle me-1"></i>Konfirmasi & Terbitkan E-Ticket
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const checkboxes = document.querySelectorAll('.seat-checkbox');
    const selectedList = document.getElementById('selectedSeatsList');
    const subtotalText = document.getElementById('subtotalText');
    const serviceFeeText = document.getElementById('serviceFeeText');
    const taxText = document.getElementById('taxText');
    const grandTotalText = document.getElementById('grandTotalText');

    function formatRp(num) {
        return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    function updateSummary() {
        let selected = [];
        let subtotal = 0;

        checkboxes.forEach(cb => {
            if (cb.checked) {
                selected.push(`${cb.dataset.seat} (${cb.dataset.type})`);
                subtotal += parseFloat(cb.dataset.price);
            }
        });

        if (selected.length === 0) {
            selectedList.textContent = 'Belum ada kursi dipilih';
        } else {
            selectedList.textContent = selected.join(', ');
        }

        const serviceFee = selected.length * 3500;
        const tax = subtotal * 0.10;
        const total = subtotal + serviceFee + tax;

        subtotalText.textContent = formatRp(subtotal);
        serviceFeeText.textContent = formatRp(serviceFee);
        taxText.textContent = formatRp(tax);
        grandTotalText.textContent = formatRp(total);
    }

    checkboxes.forEach(cb => cb.addEventListener('change', updateSummary));
</script>
@endpush

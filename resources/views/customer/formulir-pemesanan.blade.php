@extends('customer.layouts.app')

@section('title', 'Formulir Pemesanan - Taman Indah Fotography')

@push('styles')
<style>
    .hero-title {
        font-size: 2.05rem;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 24px;
        letter-spacing: -0.02em;
    }

    .form-card,
    .calendar-card {
        background-color: #FFFFFF;
        border: 1px solid #EBECE8;
        border-radius: 14px;
        padding: 28px 30px;
    }

    .form-label-custom {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 6px;
        display: block;
    }

    .form-control-custom {
        height: 44px;
        border-radius: 9px;
        border: 1px solid #DCDFE2;
        font-size: 0.88rem;
        color: var(--text-dark);
        padding: 0 14px;
        background-color: #FFFFFF;
    }

    .form-control-custom:focus {
        border-color: var(--btn-green);
        box-shadow: 0 0 0 3px rgba(43, 91, 63, 0.1);
        outline: none;
    }

    .form-control-custom[readonly] {
        background-color: #FFFFFF;
        color: var(--text-dark);
    }

    textarea.form-control-custom {
        height: 92px;
        padding: 12px 14px;
        resize: none;
    }

    .btn-kirim-pesanan {
        width: 100%;
        height: 44px;
        background-color: var(--btn-green);
        border: none;
        border-radius: 9px;
        color: #FFFFFF;
        font-weight: 700;
        font-size: 0.88rem;
        transition: background-color 0.2s;
        margin-top: 8px;
    }

    .btn-kirim-pesanan:hover {
        background-color: var(--btn-green-hover);
    }

    /* Kalender Ketersediaan */
    .calendar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }

    .calendar-title {
        font-size: 1rem;
        font-weight: 800;
        color: var(--text-dark);
        margin: 0;
    }

    .calendar-month {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--text-dark);
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 8px;
        text-align: center;
    }

    .calendar-day-name {
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--text-muted);
        padding-bottom: 4px;
    }

    .calendar-cell {
        height: 42px;
        border-radius: 8px;
        border: 1px solid #DCDFE2;
        background-color: #FFFFFF;
        color: var(--text-dark);
        font-size: 0.82rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        user-select: none;
        transition: all 0.15s ease;
    }

    .calendar-cell.empty {
        border: none;
        background: transparent;
        cursor: default;
    }

    /* Putih: tersedia */
    .calendar-cell.available:hover {
        border-color: var(--btn-green);
        background-color: #F2F6F3;
    }

    /* Hijau muda: tanggal yang dipilih */
    .calendar-cell.selected {
        background-color: #E7F0E7;
        border-color: #E7F0E7;
        color: var(--primary-dark);
    }

    /* Hijau tua: tanggal yang sudah dibooking */
    .calendar-cell.booked {
        background-color: var(--btn-green);
        border-color: var(--btn-green);
        color: #FFFFFF;
        cursor: not-allowed;
    }

    /* Garis tebal: Libur */
    .calendar-cell.holiday {
        background-color: #FFFFFF;
        border: 2px solid var(--btn-green);
        color: var(--text-dark);
        cursor: not-allowed;
    }

    .calendar-cell.disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    .calendar-legend {
        margin-top: 20px;
        font-size: 0.74rem;
        color: var(--text-dark);
        font-weight: 600;
        line-height: 1.5;
    }
</style>
@endpush

@section('content')
    <h1 class="hero-title">Formulir Pemesanan</h1>

    <div class="row g-4 align-items-start">
        <!-- Kolom Kiri: Form Pemesanan -->
        <div class="col-12 col-lg-7">
            <div class="form-card">
                <form action="{{ route('pemesanan.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="ID_Paket" value="{{ $paket->ID_Paket ?? '' }}">

                    <div class="mb-3">
                        <label class="form-label-custom" for="paket_terpilih">Paket terpilih</label>
                        <input type="text"
                               id="paket_terpilih"
                               class="form-control form-control-custom"
                               value="{{ $paket->Nama_Paket ?? 'Paket Wedding' }}"
                               readonly>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label-custom" for="tanggal_pemotretan">Tanggal pemotretan</label>
                            <input type="date"
                                   name="Tanggal_Pemotretan"
                                   id="tanggal_pemotretan"
                                   class="form-control form-control-custom"
                                   value="{{ old('Tanggal_Pemotretan', now()->addDays(7)->format('Y-m-d')) }}"
                                   min="{{ now()->addDays(7)->format('Y-m-d') }}"
                                   required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label-custom" for="jam_pemotretan">Jam pemotretan</label>
                            <input type="time"
                                   name="Jam_Pemotretan"
                                   id="jam_pemotretan"
                                   class="form-control form-control-custom"
                                   value="{{ old('Jam_Pemotretan', '09:00') }}"
                                   required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label-custom" for="lokasi_pemotretan">Lokasi pemotretan</label>
                        <input type="text"
                               name="Lokasi_Pemotretan"
                               id="lokasi_pemotretan"
                               class="form-control form-control-custom"
                               placeholder="Alamat atau nama lokasi"
                               value="{{ old('Lokasi_Pemotretan') }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label-custom" for="catatan">Catatan</label>
                        <textarea name="Catatan"
                                  id="catatan"
                                  class="form-control form-control-custom"
                                  placeholder="Permintaan khusus">{{ old('Catatan') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label-custom" for="voucher">Voucher membership (opsional)</label>
                        <select name="ID_Voucher" id="voucher" class="form-select form-control-custom">
                            <option value="">Pilih voucher</option>
                            @if(isset($daftarVoucher))
                                @foreach($daftarVoucher as $voucher)
                                    <option value="{{ $voucher->ID_Voucher ?? $voucher->id }}">
                                        {{ $voucher->Nama_Voucher ?? $voucher->kode }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <button type="submit" class="btn-kirim-pesanan">Kirim Pesanan</button>
                </form>
            </div>
        </div>

        <!-- Kolom Kanan: Kalender Ketersediaan -->
        <div class="col-12 col-lg-5">
            <div class="calendar-card">
                <div class="calendar-header">
                    <h2 class="calendar-title">Kalender Ketersediaan</h2>
                    <span class="calendar-month" id="calendarMonthLabel">[Bulan Tahun]</span>
                </div>

                <div class="calendar-grid mb-2">
                    <div class="calendar-day-name">Sen</div>
                    <div class="calendar-day-name">Sel</div>
                    <div class="calendar-day-name">Rab</div>
                    <div class="calendar-day-name">Kam</div>
                    <div class="calendar-day-name">Jum</div>
                    <div class="calendar-day-name">Sab</div>
                    <div class="calendar-day-name">Min</div>
                </div>

                <div class="calendar-grid" id="calendarDays"></div>

                <div class="calendar-legend">
                    Garis tebal: Libur. Putih: tersedia. hijau muda: tanggal yang dipilih. hijau tua:
                    tanggal yang sudah dibooking. Pemesanan minimal H-7.
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Data dari Controller (fallback array contoh jika belum dikirim dari backend)
    const bookedDates  = @json($tanggalBooked ?? []);
    const holidayDates = @json($tanggalLibur ?? []);

    const dateInput   = document.getElementById('tanggal_pemotretan');
    const monthLabel  = document.getElementById('calendarMonthLabel');
    const daysWrapper = document.getElementById('calendarDays');

    const monthNames = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    function pad(num) {
        return String(num).padStart(2, '0');
    }

    function renderCalendar(selectedDateStr) {
        const refDate = selectedDateStr ? new Date(selectedDateStr + 'T00:00:00') : new Date();
        const year    = refDate.getFullYear();
        const month   = refDate.getMonth();

        monthLabel.textContent = `${monthNames[month]} ${year}`;
        daysWrapper.innerHTML  = '';

        const firstDay    = new Date(year, month, 1);
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        // Konversi Minggu(0)..Sabtu(6) -> Senin(0)..Minggu(6)
        const startOffset = (firstDay.getDay() + 6) % 7;

        const minDate = new Date();
        minDate.setHours(0, 0, 0, 0);
        minDate.setDate(minDate.getDate() + 7);

        for (let i = 0; i < startOffset; i++) {
            const empty = document.createElement('div');
            empty.className = 'calendar-cell empty';
            daysWrapper.appendChild(empty);
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const dateStr = `${year}-${pad(month + 1)}-${pad(day)}`;
            const cellDate = new Date(year, month, day);
            const cell = document.createElement('div');
            cell.textContent = day;
            cell.className = 'calendar-cell';

            if (bookedDates.includes(dateStr)) {
                cell.classList.add('booked');
            } else if (holidayDates.includes(dateStr)) {
                cell.classList.add('holiday');
            } else if (cellDate < minDate) {
                cell.classList.add('disabled');
            } else {
                cell.classList.add('available');
                if (dateStr === selectedDateStr) {
                    cell.classList.add('selected');
                }
                cell.addEventListener('click', () => {
                    dateInput.value = dateStr;
                    renderCalendar(dateStr);
                });
            }

            daysWrapper.appendChild(cell);
        }
    }

    dateInput.addEventListener('change', () => {
        renderCalendar(dateInput.value);
    });

    renderCalendar(dateInput.value);
</script>
@endpush
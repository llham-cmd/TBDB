@extends('admin.layouts.app')

@section('title', 'Kalender Jadwal - Admin Taman Indah Fotografi')

@push('styles')
<style>
    .calendar-panel {
        background-color: #FFFFFF;
        border: 1px solid #C8D1C6;
        border-radius: 14px;
        padding: 24px;
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
    }

    .calendar-day-name {
        text-align: center;
        font-size: 0.82rem;
        font-weight: 700;
        color: #4A544E;
        padding-bottom: 6px;
    }

    .calendar-cell {
        height: 62px;
        border-radius: 12px;
        border: 1px solid #DCE3DA;
        background-color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.92rem;
        color: var(--text-dark);
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .calendar-cell:hover {
        border-color: var(--btn-green);
    }

    .calendar-cell.empty {
        border: none;
        background: transparent;
        cursor: default;
    }

    .calendar-cell.booked {
        background-color: #2B5B3F;
        border-color: #2B5B3F;
        color: #FFFFFF;
    }

    .calendar-cell.libur {
        border: 2.5px solid #2B5B3F;
        background-color: #FFFFFF;
        color: #183A2A;
        font-weight: 700;
    }

    .calendar-cell.active-selected {
        box-shadow: 0 0 0 3px rgba(43, 91, 63, 0.25);
    }

    .status-option {
        display: flex;
        align-items: center;
        gap: 10px;
        border: 1px solid #C8D1C6;
        border-radius: 10px;
        padding: 12px 14px;
        margin-bottom: 10px;
        cursor: pointer;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .status-option input[type="radio"] {
        accent-color: #1D6DF2;
        width: 16px;
        height: 16px;
    }

    .warning-box {
        background-color: #D8E4D6;
        color: #183A2A;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 0.84rem;
        font-weight: 500;
        margin-bottom: 14px;
    }

    .btn-simpan-jadwal {
        width: 100%;
        background-color: #FFFFFF;
        border: 1px solid #C8D1C6;
        color: var(--text-dark);
        font-weight: 700;
        font-size: 0.9rem;
        padding: 11px 16px;
        border-radius: 10px;
        transition: all 0.2s;
    }

    .btn-simpan-jadwal:hover {
        background-color: var(--btn-green);
        border-color: var(--btn-green);
        color: #FFFFFF;
    }
</style>
@endpush

@section('content')
    <div class="page-header mb-4">
        <h1>Kalender Jadwal</h1>
    </div>

    <div class="row g-4 align-items-start">
        <!-- Kolom Kiri: Kalender Bulanan -->
        <div class="col-12 col-xl-8">
            <div class="calendar-panel">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('admin.jadwal.index', ['bulan' => $prevMonth->month, 'tahun' => $prevMonth->year]) }}"
                           class="btn btn-sm btn-outline-secondary rounded-3">&lsaquo;</a>
                        <h5 class="fw-bold mb-0">{{ $tanggalAwal->translatedFormat('F Y') }}</h5>
                        <a href="{{ route('admin.jadwal.index', ['bulan' => $nextMonth->month, 'tahun' => $nextMonth->year]) }}"
                           class="btn btn-sm btn-outline-secondary rounded-3">&rsaquo;</a>
                    </div>
                    <div class="text-muted small" style="max-width: 300px; text-align: right;">
                        Warna tebal: ada pesanan aktif. Garis tebal: diblokir. Warna putih: tersedia.
                    </div>
                </div>

                <div class="calendar-grid mb-2">
                    @foreach(['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $hari)
                        <div class="calendar-day-name">{{ $hari }}</div>
                    @endforeach
                </div>

                <div class="calendar-grid">
                    @php
                        $offsetHari = $tanggalAwal->dayOfWeekIso - 1;
                    @endphp

                    @for($i = 0; $i < $offsetHari; $i++)
                        <div class="calendar-cell empty"></div>
                    @endfor

                    @for($day = 1; $day <= $tanggalAkhir->day; $day++)
                        @php
                            $tglObj  = $tanggalAwal->copy()->day($day);
                            $tglStr  = $tglObj->toDateString();
                            $isBooked = $pesananBulan->has($tglStr);
                            $isLibur  = array_key_exists($tglStr, $tanggalLibur);

                            $kelas = '';
                            if ($isBooked) {
                                $kelas .= ' booked';
                            } elseif ($isLibur) {
                                $kelas .= ' libur';
                            }

                            $agendaList = $isBooked ? $pesananBulan->get($tglStr)->map(function ($p) {
                                return $p->Kode_Booking . ' - ' . $p->Nama_Customer . ' (' . $p->Nama_Paket . ', ' . substr($p->Jam_Pemotretan, 0, 5) . ')';
                            })->values()->all() : [];
                        @endphp

                        <button type="button"
                                class="calendar-cell {{ $kelas }}"
                                data-tanggal="{{ $tglStr }}"
                                data-label="Tanggal {{ $day }} {{ $tanggalAwal->translatedFormat('F') }}"
                                data-status="{{ $isLibur ? 'libur' : 'tersedia' }}"
                                data-booked="{{ $isBooked ? '1' : '0' }}"
                                data-agenda='@json($agendaList)'
                                onclick="pilihTanggal(this)">
                            {{ $day }}
                        </button>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Panel Pengaturan Tanggal -->
        <div class="col-12 col-xl-4">
            <div class="calendar-panel">
                <h5 class="fw-bold mb-2" id="panelLabelTanggal">Pilih Tanggal</h5>

                <div class="d-flex justify-content-between small mb-3 pb-2 border-bottom">
                    <span class="text-muted fw-semibold">Agenda</span>
                    <span class="fw-bold text-end" id="panelAgenda">Tidak ada pesanan</span>
                </div>

                <form action="{{ route('admin.jadwal.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="tanggal" id="inputTanggal" value="{{ now()->toDateString() }}">

                    <label class="status-option">
                        <input type="radio" name="status" id="radioTersedia" value="tersedia" checked>
                        <span>Tersedia</span>
                    </label>

                    <label class="status-option">
                        <input type="radio" name="status" id="radioLibur" value="libur">
                        <span>Blokir Tanggal (Libur)</span>
                    </label>

                    <div class="warning-box d-none" id="boxPeringatan">
                        Tanggal ini sudah memiliki pesanan aktif. Lanjutkan memblokir?
                    </div>

                    <button type="submit" class="btn-simpan-jadwal mt-1">Simpan Jadwal</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function pilihTanggal(btn) {
        document.querySelectorAll('.calendar-cell').forEach(el => el.classList.remove('active-selected'));
        btn.classList.add('active-selected');

        const d = btn.dataset;
        document.getElementById('panelLabelTanggal').textContent = d.label;
        document.getElementById('inputTanggal').value = d.tanggal;

        const agenda = JSON.parse(d.agenda || '[]');
        document.getElementById('panelAgenda').innerHTML = agenda.length
            ? agenda.join('<br>')
            : 'Tidak ada pesanan';

        document.getElementById('radioTersedia').checked = (d.status !== 'libur');
        document.getElementById('radioLibur').checked = (d.status === 'libur');

        const warning = document.getElementById('boxPeringatan');
        if (d.booked === '1') {
            warning.classList.remove('d-none');
        } else {
            warning.classList.add('d-none');
        }
    }

    // Otomatis pilih tanggal hari ini atau tanggal 1 saat halaman dibuka
    document.addEventListener('DOMContentLoaded', () => {
        const firstBtn = document.querySelector('.calendar-cell[data-tanggal]');
        if (firstBtn) pilihTanggal(firstBtn);
    });
</script>
@endpush
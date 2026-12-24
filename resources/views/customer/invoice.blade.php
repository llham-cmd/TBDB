<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $noInvoice }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body {
            background-color: #465446;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 32px 20px;
            color: #1f2937;
        }
        .action-bar {
            width: 100%;
            max-width: 650px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .btn:hover { opacity: 0.9; }
        .btn-back { background-color: rgba(255, 255, 255, 0.15); color: #fff; }
        .btn-print { background-color: #fff; color: #183A2A; box-shadow: 0 4px 10px rgba(0,0,0,0.12); }

        .invoice-card {
            background-color: #fff;
            width: 100%;
            max-width: 650px;
            border-radius: 16px;
            padding: 45px 50px;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        }
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 24px;
        }
        .invoice-header h1 { font-size: 42px; font-weight: 800; color: #111827; margin-bottom: 4px; }
        .invoice-number { font-size: 13px; color: #6b7280; }
        .status-badge {
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .status-lunas { background-color: #d1fae5; color: #065f46; }
        .status-pending { background-color: #fef3c7; color: #92400e; }

        .meta-row { display: flex; justify-content: space-between; margin-bottom: 24px; }
        .meta-group label, .info-item label { display: block; font-size: 12px; color: #6b7280; margin-bottom: 4px; }
        .meta-group .value, .info-item .value { font-size: 14px; font-weight: 700; color: #111827; }
        .text-right { text-align: right; }
        .divider { border: none; border-top: 1px solid #e5e7eb; margin: 24px 0; }
        .section-title { font-size: 11px; font-weight: 700; letter-spacing: 0.08em; color: #4b5563; text-transform: uppercase; margin-bottom: 16px; }
        .info-grid, .payment-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px 40px; margin-bottom: 32px; }
        .cost-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .cost-table thead th { background-color: #edf3ed; color: #374151; font-size: 13px; font-weight: 600; padding: 12px 16px; text-align: left; }
        .cost-table thead th:last-child { text-align: right; }
        .cost-table tbody td { padding: 16px; font-size: 14px; border-bottom: 1px solid #e5e7eb; }
        .cost-table tbody td:last-child { text-align: right; font-weight: 500; }
        .total-row { display: flex; justify-content: space-between; align-items: center; padding: 20px 16px 24px; border-bottom: 1px solid #e5e7eb; margin-bottom: 24px; }
        .total-label { font-size: 14px; font-weight: 700; }
        .total-amount { font-size: 28px; font-weight: 800; color: #183A2A; }

        @media print {
            body { background-color: #fff; padding: 0; }
            .no-print { display: none !important; }
            .invoice-card { box-shadow: none; padding: 20px; max-width: 100%; border-radius: 0; }
        }
    </style>
</head>
<body>

    <div class="action-bar no-print">
        <a href="{{ route('pemesanan.show', $pesanan->ID_Pemesanan) }}" class="btn btn-back">
            &larr; Kembali ke Rincian
        </a>
        <button onclick="window.print()" class="btn btn-print">
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="invoice-card">
        <div class="invoice-header">
            <div>
                <h1>Invoice</h1>
                <p class="invoice-number">No. invoice: {{ $noInvoice }}</p>
            </div>
            <span class="status-badge {{ $pesanan->Status_Pembayaran === 'Lunas' ? 'status-lunas' : 'status-pending' }}">
                {{ $pesanan->Status_Pembayaran }}
            </span>
        </div>

        <div class="meta-row">
            <div class="meta-group">
                <label>Kode booking</label>
                <div class="value">{{ $pesanan->Kode_Booking }}</div>
            </div>
            <div class="meta-group text-right">
                <label>Tanggal terbit</label>
                <div class="value">{{ date('d M Y', strtotime($pesanan->created_at)) }}</div>
            </div>
        </div>

        <hr class="divider">

        <div class="section-title">Rincian Pemesanan</div>
        <div class="info-grid">
            <div class="info-item">
                <label>Nama pelanggan</label>
                <div class="value">{{ $pesanan->Nama_Pelanggan ?? 'Pelanggan Tamu' }}</div>
            </div>
            <div class="info-item">
                <label>Paket</label>
                <div class="value">{{ $pesanan->Nama_Paket }}</div>
            </div>
            <div class="info-item">
                <label>Tanggal pemotretan</label>
                <div class="value">{{ date('d M Y', strtotime($pesanan->Tanggal_Pemotretan)) }}</div>
            </div>
            <div class="info-item">
                <label>Jam</label>
                <div class="value">{{ $pesanan->Jam_Pemotretan }}</div>
            </div>
            <div class="info-item">
                <label>Lokasi</label>
                <div class="value">{{ $pesanan->Lokasi }}</div>
            </div>
        </div>

        <div class="section-title">Rincian Biaya</div>
        <table class="cost-table">
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Harga paket ({{ $pesanan->Nama_Paket }})</td>
                    <td>Rp {{ number_format($pesanan->Harga_Paket, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Diskon voucher{{ $pesanan->Nama_Voucher ? ' (' . $pesanan->Nama_Voucher . ')' : '' }}</td>
                    <td>- Rp {{ number_format($diskon, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="total-row">
            <div class="total-label">Total pembayaran</div>
            <div class="total-amount">Rp {{ number_format($pesanan->Total_Harga, 0, ',', '.') }}</div>
        </div>

        <div class="section-title">Pembayaran</div>
        <div class="payment-grid" style="margin-bottom: 0;">
            <div class="info-item">
                <label>Metode pembayaran</label>
                <div class="value">{{ $pesanan->Metode_Pembayaran ?? '-' }}</div>
            </div>
            <div class="info-item">
                <label>Tanggal pembayaran</label>
                <div class="value">
                    {{ $pesanan->Waktu_Bayar ? date('d M Y', strtotime($pesanan->Waktu_Bayar)) : ($pesanan->Status_Pembayaran === 'Lunas' ? date('d M Y', strtotime($pesanan->updated_at)) : '-') }}
                </div>
            </div>
        </div>
    </div>

</body>
</html>
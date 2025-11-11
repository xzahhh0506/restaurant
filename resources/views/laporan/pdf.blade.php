<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Keseluruhan</title>
    <style>
        /* Menggunakan font yang lebih umum tersedia */
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #333333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #2c3a47;
        }
        .header h3 {
            margin: 5px 0;
            font-weight: normal;
            font-size: 14px;
            color: #7f8c8d;
        }
        .summary-box {
            margin-bottom: 25px;
            border: 1px solid #bdc3c7;
            border-radius: 5px;
            padding: 15px;
            background-color: #f8f9fa;
        }
        .summary-box h4 {
            margin: 0 0 10px 0;
            font-size: 14px;
            border-bottom: 1px solid #ecf0f1;
            padding-bottom: 8px;
        }
        .summary-box table {
            width: 100%;
        }
        .summary-box td {
            padding: 4px;
            font-size: 12px;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
        }
        .report-table th, .report-table td {
            border: 1px solid #bdc3c7;
            padding: 10px;
            text-align: left;
        }
        .report-table th {
            background-color: #2c3a47;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 0.5px;
        }
        .report-table tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .currency {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Penjualan Keseluruhan</h1>
        <h3>Gourmet Place</h3>
    </div>

    <div class="summary-box">
        <h4>Ringkasan Laporan</h4>
        <table>
            <tr>
                <td width="150px"><strong>Total Transaksi</strong></td>
                <td>: {{ $jumlahTransaksi }}</td>
            </tr>
            <tr>
                <td><strong>Total Pendapatan</strong></td>
                <td>: <strong>Rp {{ number_format($totalPendapatan) }}</strong></td>
            </tr>
        </table>
    </div>

    <table class="report-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Pelanggan</th>
                <th class="currency">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksis as $transaksi)
                <tr>
                    <td>#{{ $transaksi->idtransaksi }}</td>
                    <td>{{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $transaksi->user->name ?? 'N/A' }}</td>
                    <td>{{ $transaksi->pelanggan->namapelanggan ?? '-' }}</td>
                    <td class="currency">Rp {{ number_format($transaksi->total_harga) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data transaksi yang tercatat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d F Y, H:i:s') }}
    </div>
</body>
</html>       
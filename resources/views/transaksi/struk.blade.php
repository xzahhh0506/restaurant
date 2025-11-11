<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi #{{ $transaksi->idtransaksi }}</title>
    <style>
        /* Menggunakan font yang bersih dan umum */
        body {
            font-family: 'Helvetica Neue', 'Arial', sans-serif;
            color: #333;
            font-size: 12px;
            line-height: 1.6;
        }
        .container {
            width: 300px; /* Sedikit lebih lebar untuk desain yang lebih baik */
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1); /* Efek bayangan halus */
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #f2f2f2;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 26px;
            font-weight: bold;
            color: #e67e22; /* Warna aksen Anda */
        }
        .header p {
            margin: 2px 0;
            font-size: 11px;
            color: #7f8c8d;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
            font-size: 11px;
        }
        .info-table td {
            padding: 2px 0;
        }
        .info-table .label {
            color: #7f8c8d;
        }
        .info-table .value {
            text-align: right;
            font-weight: bold;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
        }
        .items-table thead th {
            padding: 8px 5px;
            border-bottom: 2px solid #333;
            text-align: left;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            color: #333;
        }
        .items-table tbody td {
            padding: 10px 5px;
            border-bottom: 1px solid #ecf0f1;
        }
        .items-table .item-name {
            font-weight: bold;
        }
        .items-table .item-details {
            font-size: 10px;
            color: #7f8c8d;
        }
        .items-table .col-qty, .items-table .col-price, .items-table .col-subtotal {
            text-align: right;
            vertical-align: top;
        }
        .totals-table {
            width: 100%;
            margin-top: 20px;
            border-top: 2px solid #333;
            padding-top: 10px;
        }
        .totals-table td {
            padding: 3px 5px;
        }
        .totals-table .label {
            text-align: right;
            color: #7f8c8d;
            padding-right: 15px;
        }
        .totals-table .value {
            text-align: right;
            font-weight: bold;
            font-size: 14px;
        }
        .totals-table .total-row .value {
            font-size: 16px;
            color: #e67e22;
        }
        .footer {
            text-align: center;
            margin-top: 25px;
            font-size: 11px;
            color: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Gourmet Place</h1>
            <p>Jl. Restoran No. 123, Kota Kuliner, 12345</p>
            <p>Telp: (021) 123-4567 | www.gourmetplace.com</p>
        </div>

        <table class="info-table">
            <tr>
                <td class="label">No. Transaksi</td>
                <td class="value">#{{ $transaksi->idtransaksi }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal</td>
                <td class="value">{{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td class="label">Kasir</td>
                <td class="value">{{ $transaksi->user->name ?? 'N/A' }}</td>
            </tr>
            @if($transaksi->pelanggan)
            <tr>
                <td class="label">Pelanggan</td>
                <td class="value">{{ $transaksi->pelanggan->namapelanggan }}</td>
            </tr>
            @endif
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="col-price">Harga</th>
                    <th class="col-subtotal">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksi->pesanan as $item)
                    <tr>
                        <td>
                            <div class="item-name">{{ $item->menu->namamenu }}</div>
                            <div class="item-details">{{ $item->jumlah }} x {{ number_format($item->harga_saat_pesan) }}</div>
                        </td>
                        <td class="col-price">{{ number_format($item->harga_saat_pesan) }}</td>
                        <td class="col-subtotal">{{ number_format($item->subtotal) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="totals-table">
            <tr class="total-row">
                <td class="label">Total</td>
                <td class="value">Rp {{ number_format($transaksi->total_harga) }}</td>
            </tr>
            <tr>
                <td class="label">Bayar</td>
                <td class="value">Rp {{ number_format($transaksi->total_bayar) }}</td>
            </tr>
            <tr>
                <td class="label">Kembalian</td>
                <td class="value">Rp {{ number_format($transaksi->kembalian) }}</td>
            </tr>
        </table>

        <div class="footer">
            <p><strong>Terima Kasih Atas Kunjungan Anda!</strong></p>
            <p>Simpan struk ini sebagai bukti pembayaran yang sah.</p>
        </div>
    </div>
</body>
</html>
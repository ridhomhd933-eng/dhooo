<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi Laundry</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #444;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #666;
        }
        th {
            background-color: #f2f2f2;
            padding: 10px;
            text-align: center;
            text-transform: uppercase;
        }
        td {
            padding: 8px;
            vertical-align: middle;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h2 style="margin: 0;">LAPORAN TRANSAKSI LAUNDRY</h2>
        <p style="margin: 5px 0;">Jl. Raya Laundry No. 123, Kota Anda</p>
        <p style="margin: 0; font-size: 10px;">Dicetak pada: {{ date('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Service</th>
                <th style="width: 10%">Berat</th>
                <th>Total Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php $totalPendapatan = 0; @endphp
            @foreach($transaksis as $index => $transaksi)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center font-bold">{{ $transaksi->kode_transaksi }}</td>
                <td>{{ $transaksi->pelanggan->nama_pelanggan ?? 'Umum' }}</td>
                <td>{{ $transaksi->service->layanan ?? '-' }}</td>
                <td class="text-center">{{ $transaksi->berat }} Kg</td>
                <td class="text-right">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
                <td class="text-center">{{ $transaksi->status_laundry }}</td>
            </tr>
            @php $totalPendapatan += $transaksi->total_bayar; @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #eee;">
                <td colspan="5" class="text-right font-bold">Total Pendapatan:</td>
                <td class="text-right font-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

</body>
</html>
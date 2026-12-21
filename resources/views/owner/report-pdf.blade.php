<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pendapatan — {{ setting('brand', 'Telaga Futsal 1') }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            font-size: 10pt;
            line-height: 1.3;
            margin: 0;
            background: #fff;
        }
        .header {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .company {
            font-size: 15pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .5px;
        }
        .title {
            font-size: 12pt;
            font-weight: bold;
            margin-top: 4px;
            text-transform: uppercase;
        }
        .subtitle {
            font-size: 10pt;
            margin-top: 2px;
        }
        .section-title {
            font-weight: bold;
            font-size: 10.5pt;
            margin-top: 14px;
            margin-bottom: 5px;
            text-transform: uppercase;
            border-bottom: 1px solid #000;
            padding-bottom: 2px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            font-size: 9.5pt;
        }
        th, td {
            border: 1px solid #000;
            padding: 4px 6px;
            text-align: left;
            color: #000;
        }
        th {
            background: #fff;
            font-weight: bold;
            text-align: center;
        }
        .right { text-align: right; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .no-print {
            margin-bottom: 15px;
            text-align: right;
        }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" style="padding: 8px 16px; background: #000; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; font-family: sans-serif;">Cetak / Simpan PDF</button>
        <a href="{{ url()->previous() }}" style="margin-left: 10px; padding: 8px 16px; background: #ddd; color: #000; text-decoration: none; border-radius: 4px; font-family: sans-serif;">Kembali</a>
    </div>

    <div class="header">
        <div class="company">{{ setting('brand', 'TELAGA FUTSAL 1') }}</div>
        <div class="title">Laporan Keuangan &amp; Operasional</div>
        <div class="subtitle">Periode: {{ tanggal_id($from) }} s/d {{ tanggal_id($to) }}</div>
    </div>

    <div class="section-title">I. Ringkasan Kinerja Keuangan</div>
    <table>
        <tr>
            <th style="width: 65%; text-align: left;">Keterangan</th>
            <th style="width: 35%; text-align: right;">Jumlah (IDR / Transaksi)</th>
        </tr>
        <tr>
            <td class="bold">Total Pendapatan Lunas (Lapangan + Layanan)</td>
            <td class="right bold">{{ rupiah($summary['revenue']) }}</td>
        </tr>
        <tr>
            <td>&nbsp;&nbsp;&bull; Pendapatan Sewa Lapangan</td>
            <td class="right">{{ rupiah($summary['field_revenue']) }}</td>
        </tr>
        <tr>
            <td>&nbsp;&nbsp;&bull; Pendapatan Layanan Tambahan (Add-ons)</td>
            <td class="right">{{ rupiah($summary['addons_revenue']) }}</td>
        </tr>
        <tr>
            <td>&nbsp;&nbsp;&bull; Pendapatan QRIS (Digital)</td>
            <td class="right">{{ rupiah($method['qris']['revenue']) }} ({{ $method['qris']['count'] }} trx)</td>
        </tr>
        <tr>
            <td>&nbsp;&nbsp;&bull; Pendapatan Tunai (Cash)</td>
            <td class="right">{{ rupiah($method['cash']['revenue']) }} ({{ $method['cash']['count'] }} trx)</td>
        </tr>
        <tr>
            <td>Total Diskon Voucher</td>
            <td class="right">-{{ rupiah($summary['discount']) }}</td>
        </tr>
        <tr>
            <td>Total Pesanan Lunas</td>
            <td class="right">{{ $summary['count'] }} transaksi</td>
        </tr>
        <tr>
            <td>Total Jam Disewa</td>
            <td class="right">{{ $summary['hours'] }} jam</td>
        </tr>
        <tr>
            <td>Rata-rata Pendapatan per Pesanan</td>
            <td class="right">{{ rupiah($summary['avg']) }}</td>
        </tr>
    </table>

    <div class="section-title">II. Rekonsiliasi Keuangan Harian (QRIS &amp; Tunai)</div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th class="right">QRIS</th>
                <th class="right">Tunai (Cash)</th>
                <th class="right">Total Harian</th>
                <th class="right">Pesanan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($daily as $row)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($row->booking_date)->translatedFormat('d/m/Y') }}</td>
                    <td class="right">{{ rupiah($row->qris_revenue) }}</td>
                    <td class="right">{{ rupiah($row->cash_revenue) }}</td>
                    <td class="right bold">{{ rupiah($row->revenue) }}</td>
                    <td class="right">{{ $row->total }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">III. Performa Lapangan</div>
    <table>
        <thead>
            <tr>
                <th style="text-align: left;">Nama Lapangan</th>
                <th class="right">Total Pesanan</th>
                <th class="right">Pendapatan Sewa</th>
                <th class="right">Kontribusi (%)</th>
            </tr>
        </thead>
        <tbody>
            @php $totalRevField = $byField->sum('revenue') ?: 1; @endphp
            @foreach ($byField as $row)
                <tr>
                    <td class="bold">{{ $row->field?->name ?? '—' }}</td>
                    <td class="right">{{ $row->total }}</td>
                    <td class="right">{{ rupiah($row->revenue) }}</td>
                    <td class="right">{{ round($row->revenue / $totalRevField * 100) }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">III. Rincian Daftar Transaksi Lunas</div>
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">Kode</th>
                <th style="width: 13%;">Tanggal</th>
                <th style="width: 20%;">Lapangan</th>
                <th style="width: 18%;">Pemain</th>
                <th style="width: 15%;">Jam</th>
                <th style="width: 17%;" class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bookings as $index => $booking)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td class="center bold">{{ $booking->code }}</td>
                    <td class="center">{{ $booking->booking_date->format('d/m/Y') }}</td>
                    <td>{{ $booking->field?->name }}</td>
                    <td>{{ $booking->customer_name }}</td>
                    <td class="center">{{ $booking->timeRange() }}</td>
                    <td class="right bold">{{ rupiah($booking->total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br><br>
    <table style="border: none; width: 100%;">
        <tr>
            <td style="border: none; width: 60%;"></td>
            <td style="border: none; text-align: center;">
                Yogyakarta, {{ now()->translatedFormat('d F Y') }}<br>
                <strong>Pemilik / Owner</strong>
                <br><br><br><br>
                <strong>( ______________________ )</strong>
            </td>
        </tr>
    </table>
</body>
</html>

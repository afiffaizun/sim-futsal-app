<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    body { font-family: 'Calibri', 'Arial', sans-serif; color: #000; font-size: 11pt; margin: 20px; }
    .header { text-align: center; margin-bottom: 25px; border-bottom: 2px solid #000; padding-bottom: 10px; }
    .company { font-size: 16pt; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; }
    .title { font-size: 13pt; font-weight: bold; margin-top: 6px; text-transform: uppercase; }
    .subtitle { font-size: 10pt; margin-top: 4px; color: #333; }
    
    .section-title { font-weight: bold; font-size: 11pt; margin-top: 20px; margin-bottom: 6px; text-transform: uppercase; background: #f2f2f2; padding: 6px 8px; border: 1px solid #000; }
    
    table { border-collapse: collapse; width: 100%; margin-bottom: 15px; }
    th, td { border: 1px solid #000; padding: 6px 8px; vertical-align: middle; }
    th { background: #e6e6e6; font-weight: bold; text-align: center; font-size: 10pt; text-transform: uppercase; }
    
    .right { text-align: right; }
    .center { text-align: center; }
    .bold { font-weight: bold; }
    
    .sig-table { border: none; margin-top: 40px; width: 100%; }
    .sig-table td { border: none; text-align: center; }
</style>
</head>
<body>
    <div class="header">
        <div class="company">{{ setting('brand', 'TELAGA FUTSAL 1') }}</div>
        <div class="title">Laporan Keuangan &amp; Operasional</div>
        <div class="subtitle">Periode: {{ tanggal_id($from) }} s/d {{ tanggal_id($to) }}</div>
    </div>

    <div class="section-title">I. Ringkasan Kinerja Keuangan</div>
    <table>
        <thead>
            <tr>
                <th style="width: 65%; text-align: left;">Keterangan</th>
                <th style="width: 35%; text-align: right;">Jumlah (IDR / Transaksi)</th>
            </tr>
        </thead>
        <tbody>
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
        </tbody>
    </table>

    <div class="section-title">II. Performa Lapangan</div>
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
                <th style="width: 4%;">No</th>
                <th style="width: 10%;">Kode</th>
                <th style="width: 11%;">Tanggal</th>
                <th style="width: 15%;">Lapangan</th>
                <th style="width: 16%;">Pemain</th>
                <th style="width: 11%;">Jam</th>
                <th style="width: 11%;">Metode</th>
                <th style="width: 11%;" class="right">Subtotal</th>
                <th style="width: 11%;" class="right">Total</th>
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
                    <td class="center">{{ $booking->paymentLabel() }}</td>
                    <td class="right">{{ rupiah($booking->subtotal_field) }}</td>
                    <td class="right bold">{{ rupiah($booking->total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="sig-table">
        <tr>
            <td style="width: 60%;"></td>
            <td>
                Yogyakarta, {{ now()->translatedFormat('d F Y') }}<br>
                <strong>Pemilik / Owner</strong>
                <br><br><br><br>
                <strong>( ______________________ )</strong>
            </td>
        </tr>
    </table>
</body>
</html>

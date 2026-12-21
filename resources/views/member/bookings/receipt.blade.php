@extends('layouts.public')

@section('title', ($booking->status === 'paid' ? 'Kuitansi ' : 'Bukti Pesanan ') . $booking->code)

@section('content')
    <div class="container" style="padding: 16px 0 48px">
    <div class="page-head no-print">
        <div>
            <h1>{{ $booking->status === 'paid' ? 'Kuitansi Pembayaran' : 'Bukti Pesanan Tunai' }}</h1>
        </div>
        <div class="row">
            <button type="button" class="btn btn-outline btn-sm" onclick="window.print()"><x-icon name="clipboard" :size="16" /> Print Kuitansi</button>
            <a href="{{ route('member.bookings.index') }}" class="btn btn-soft btn-sm">Riwayat</a>
        </div>
    </div>

    <div class="receipt" style="max-width: 680px; width: 100%; margin: 0 auto; background: #fff; color: #000; border: 2px solid #000; padding: 18px 24px; font-family: 'Courier New', Courier, monospace, sans-serif; box-sizing: border-box;">
        <!-- Kop Surat / Header -->
        <div style="border-bottom: 2px solid #000; padding-bottom: 12px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <h2 style="margin: 0 0 2px; font-size: 1.25rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">{{ setting('brand', 'Telaga Futsal 1') }}</h2>
                <div style="font-size: 0.82rem; line-height: 1.3;">{{ setting('address', 'Alamat Lapangan Futsal') }}</div>
                <div style="font-size: 0.82rem; line-height: 1.3;">Telp: {{ setting('phone', '—') }}</div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 0.85rem; font-weight: 700; text-transform: uppercase; border: 2px solid #000; padding: 3px 10px; display: inline-block; margin-bottom: 4px; white-space: nowrap;">
                    {{ $booking->status === 'paid' ? 'LUNAS' : 'MENUNGGU PEMBAYARAN' }}
                </div>
                <div style="font-size: 0.82rem;">No: <strong>{{ $booking->code }}</strong></div>
                <div style="font-size: 0.78rem;">{{ $booking->created_at->translatedFormat('d/m/Y H:i') }}</div>
            </div>
        </div>

        <h3 style="text-align: center; text-transform: uppercase; font-size: 1.1rem; font-weight: 800; letter-spacing: 0.08em; margin: 8px 0 12px; border-bottom: 1px dashed #000; padding-bottom: 6px;">
            {{ $booking->status === 'paid' ? 'Kuitansi Pembayaran' : 'Bukti Pemesanan' }}
        </h3>

        <!-- Informasi Transaksi -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; font-size: 0.85rem; margin-bottom: 12px;">
            <div>
                <div style="margin-bottom: 4px;"><strong>Telah diterima dari:</strong> {{ $booking->customer_name }}</div>
                <div style="margin-bottom: 4px;"><strong>Nomor Telepon:</strong> {{ $booking->customer_phone ?: '—' }}</div>
                <div style="margin-bottom: 4px;"><strong>Lapangan:</strong> {{ $booking->field->name }}</div>
            </div>
            <div>
                <div style="margin-bottom: 4px;"><strong>Jadwal & Jam:</strong></div>
                @php
                    $groupedSlots = $booking->slots->groupBy(fn($s) => $s->date->toDateString());
                @endphp
                @foreach ($groupedSlots as $dateStr => $slots)
                    <div style="margin-bottom: 2px; font-size: 0.8rem;">• {{ tanggal_id(\Carbon\Carbon::parse($dateStr), true) }}: {{ collect($slots)->sortBy('hour')->map(fn($s) => sprintf('%02d.00–%02d.00', $s->hour, $s->hour + 1))->implode(', ') }}</div>
                @endforeach
                <div style="margin-top: 4px;"><strong>Metode Pembayaran:</strong> {{ strtoupper($booking->paymentLabel()) }}</div>
            </div>
        </div>

        <!-- Rincian Biaya -->
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 12px; font-size: 0.85rem;">
            <thead>
                <tr style="border-top: 1px solid #000; border-bottom: 1px solid #000;">
                    <th style="text-align: left; padding: 6px;">Keterangan / Item Transaksi</th>
                    <th style="text-align: right; padding: 6px; width: 140px;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: 6px; border-bottom: 1px dashed #ccc;">Sewa Lapangan ({{ $booking->duration() }} jam)</td>
                    <td style="text-align: right; padding: 6px; border-bottom: 1px dashed #ccc;">{{ rupiah($booking->subtotal_field) }}</td>
                </tr>
                @foreach ($booking->addons as $addon)
                    <tr>
                        <td style="padding: 6px; border-bottom: 1px dashed #ccc;">{{ $addon->name }} × {{ $addon->qty }}</td>
                        <td style="text-align: right; padding: 6px; border-bottom: 1px dashed #ccc;">{{ rupiah($addon->lineTotal()) }}</td>
                    </tr>
                @endforeach
                @if ($booking->discount > 0)
                    <tr>
                        <td style="padding: 6px; border-bottom: 1px dashed #ccc;">Potongan Voucher ({{ $booking->voucher?->code ?? 'Eksklusif' }})</td>
                        <td style="text-align: right; padding: 6px; border-bottom: 1px dashed #ccc;">-{{ rupiah($booking->discount) }}</td>
                    </tr>
                @endif
            </tbody>
            <tfoot>
                <tr style="border-top: 2px solid #000; font-weight: 800; font-size: 0.98rem;">
                    <td style="padding: 8px 6px;">TOTAL {{ $booking->status === 'paid' ? 'DIBAYAR' : 'TAGIHAN' }}:</td>
                    <td style="text-align: right; padding: 8px 6px;">{{ rupiah($booking->total) }}</td>
                </tr>
            </tfoot>
        </table>

        @if ($booking->status === 'paid' && $booking->points_earned > 0)
            <div style="border: 1px solid #000; padding: 6px 12px; margin-bottom: 12px; font-size: 0.85rem; display: flex; justify-content: space-between; align-items: center;">
                <span>⭐ Poin: <strong>+{{ $booking->points_earned }}</strong></span>
                @if($booking->user)
                    <span>Total Poin: <strong>{{ $booking->user->points }}</strong></span>
                @endif
            </div>
        @endif

        <div style="margin-top: 12px; border-top: 1px dashed #000; padding-top: 8px; font-size: 0.78rem; text-align: center;">
            Terima kasih atas kunjungan Anda.
        </div>
    </div>

    <div class="text-center mt-3 no-print">
        <a href="{{ route('member.bookings.create') }}" class="btn btn-primary">Pesan lapangan lagi</a>
        <a href="{{ route('member.bookings.index') }}" class="btn btn-outline">Riwayat pesanan</a>
    </div>
    </div>

    @push('styles')
        <style>
            @media print {
                body { background: #fff !important; color: #000 !important; }
                .no-print, header, footer, nav { display: none !important; }
                .container { padding: 0 !important; margin: 0 !important; max-width: 100% !important; }
                .receipt { border: none !important; padding: 10px !important; box-shadow: none !important; width: 100% !important; max-width: 100% !important; }
            }
        </style>
    @endpush
@endsection

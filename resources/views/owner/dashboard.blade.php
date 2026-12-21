@extends('layouts.app')

@section('title', 'Dashboard Pemilik')
@section('heading', 'Dashboard Pemilik')
@section('subheading', 'Ringkasan bisnis bulan ini')

@section('content')
    @php
        $totalMethod = $methodSplit->sum('revenue') ?: 1;
        $maxField = $fieldRevenue->max('revenue') ?: 1;
    @endphp

    <div class="page-head">
        <div>
            <h1>Ringkasan bisnis</h1>
            <p>{{ tanggal_id(today(), true) }} · performa {{ today()->translatedFormat('F') }}.</p>
        </div>
        <a href="{{ route('owner.report') }}" class="btn btn-primary btn-sm"><x-icon name="chart" :size="16" /> Laporan lengkap</a>
    </div>

    <div class="stat-grid mb-3">
        <div class="stat">
            <div class="top"><span>Pendapatan hari ini</span><span class="ic"><x-icon name="wallet" :size="17" /></span></div>
            <div class="value" style="font-size:1.25rem">{{ rupiah($stats['today_revenue']) }}</div>
        </div>
        <div class="stat accent">
            <div class="top"><span>Pendapatan bulan ini</span><span class="ic"><x-icon name="chart" :size="17" /></span></div>
            <div class="value" style="font-size:1.25rem">{{ rupiah($stats['month_revenue']) }}</div>
            <div class="sub">{{ $stats['month_bookings'] }} pesanan lunas</div>
        </div>
        <div class="stat">
            <div class="top"><span>Rata-rata transaksi</span><span class="ic"><x-icon name="ticket" :size="17" /></span></div>
            <div class="value" style="font-size:1.25rem">{{ rupiah($stats['avg_order']) }}</div>
        </div>
        <div class="stat">
            <div class="top"><span>Metode terpopuler</span><span class="ic"><x-icon name="qr" :size="17" /></span></div>
            <div class="value" style="font-size:1.15rem">
                {{ ($methodSplit->sortByDesc('revenue')->first()?->payment_method === 'qris') ? 'QRIS' : 'Tunai' }}
            </div>
            <div class="sub">Berdasarkan pendapatan</div>
        </div>
    </div>

    <div class="layout-split">
        <div class="stack">
            <div class="card">
                <div class="card-head"><h3 style="margin:0">Pendapatan per lapangan</h3><span class="small text-muted">Bulan ini</span></div>
                <div class="card-body">
                    @foreach ($fieldRevenue->sortByDesc('revenue') as $row)
                        <div class="mini-bar mb-2">
                            <span>{{ $row->field?->name ?? '—' }}</span>
                            <span class="track"><span class="fill" style="width:{{ max(4, round($row->revenue / $maxField * 100)) }}%"></span></span>
                            <span class="val">{{ rupiah($row->revenue) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <div class="card-head"><h3 style="margin:0">Pesanan lunas terbaru</h3></div>
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>Kode</th><th>Lapangan</th><th>Tanggal</th><th>Metode</th><th class="right">Total</th></tr></thead>
                        <tbody>
                            @forelse ($recent as $booking)
                                <tr>
                                    <td class="strong">{{ $booking->code }}</td>
                                    <td>{{ $booking->field?->name }}</td>
                                    <td class="small text-muted">{{ $booking->booking_date->format('d M Y') }}</td>
                                    <td>{{ $booking->paymentLabel() }}</td>
                                    <td class="right mono">{{ rupiah($booking->total) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5"><div class="empty" style="padding:24px"><p style="margin:0">Belum ada data.</p></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="stack">
            <div class="card card-pad">
                <h3 style="margin-bottom:14px">Proporsi metode bayar</h3>
                @foreach ([['qris', 'QRIS', 'var(--green-500)'], ['cash', 'Tunai', 'var(--green-300)']] as [$key, $label, $color])
                    @php $row = $methodSplit->firstWhere('payment_method', $key); @endphp
                    <div class="mb-2">
                        <div class="row-between small mb-1">
                            <span class="strong">{{ $label }}</span>
                            <span class="text-muted">{{ rupiah($row->revenue ?? 0) }} · {{ round((($row->revenue ?? 0) / $totalMethod) * 100) }}%</span>
                        </div>
                        <div class="progress-line"><span style="width:{{ max(2, round((($row->revenue ?? 0) / $totalMethod) * 100)) }}%;background:{{ $color }}"></span></div>
                    </div>
                @endforeach
            </div>

            <div class="card card-pad">
                <span class="badge badge-brand mb-1">Tips</span>
                <h3 style="margin-bottom:6px">Atur tarif musim ramai</h3>
                <p class="small text-muted" style="margin-bottom:12px">Naikkan tarif akhir pekan malam untuk memaksimalkan pendapatan.</p>
                <a href="{{ route('owner.tariffs') }}" class="btn btn-soft btn-sm">Atur tarif</a>
            </div>
        </div>
    </div>
@endsection

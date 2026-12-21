@extends('layouts.app')

@section('title', 'Laporan Pendapatan & Operasional')
@section('heading', 'Laporan Lengkap')
@section('subheading', 'Analisis keuangan, pesanan, layanan, dan performa lapangan')

@section('content')
    @php
        $totalMethod = ($method['qris']['revenue'] ?? 0) + ($method['cash']['revenue'] ?? 0);
        $totalMethod = $totalMethod ?: 1;
    @endphp

    <div class="page-head">
        <div>
            <h1>Laporan Lengkap &amp; Keuangan</h1>
            <p>{{ tanggal_id($from) }} – {{ tanggal_id($to) }}</p>
        </div>
        <div class="row">
            <a href="{{ route('owner.report.excel', ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}" class="btn btn-outline btn-sm">
                <x-icon name="clipboard" :size="16" /> Ekspor Excel
            </a>
            <a href="{{ route('owner.report.pdf', ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}" target="_blank" class="btn btn-outline btn-sm">
                <x-icon name="clipboard" :size="16" /> Ekspor PDF
            </a>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('owner.report') }}" class="row wrap">
                <div class="field" style="margin:0">
                    <label for="from">Dari tanggal</label>
                    <input type="date" id="from" name="from" value="{{ $from->toDateString() }}">
                </div>
                <div class="field" style="margin:0">
                    <label for="to">Sampai tanggal</label>
                    <input type="date" id="to" name="to" value="{{ $to->toDateString() }}">
                </div>
                <button type="submit" class="btn btn-primary btn-sm" style="margin-top:22px">Terapkan Filter</button>
            </form>
        </div>
    </div>

    {{-- Stat KPIs --}}
    <div class="stat-grid mb-3">
        <div class="stat accent">
            <div class="top"><span>Total Pendapatan Lunas</span><span class="ic"><x-icon name="wallet" :size="17" /></span></div>
            <div class="value" style="font-size:1.25rem">{{ rupiah($summary['revenue']) }}</div>
            <div class="sub">Lapangan + Layanan</div>
        </div>
        <div class="stat">
            <div class="top"><span>Sewa Lapangan</span><span class="ic"><x-icon name="ball" :size="17" /></span></div>
            <div class="value" style="font-size:1.15rem">{{ rupiah($summary['field_revenue']) }}</div>
        </div>
        <div class="stat">
            <div class="top"><span>Layanan Tambahan</span><span class="ic"><x-icon name="ticket" :size="17" /></span></div>
            <div class="value" style="font-size:1.15rem">{{ rupiah($summary['addons_revenue']) }}</div>
        </div>
        <div class="stat">
            <div class="top"><span>Total Diskon Voucher</span><span class="ic"><x-icon name="star" :size="17" /></span></div>
            <div class="value" style="font-size:1.15rem;color:var(--success)">-{{ rupiah($summary['discount']) }}</div>
        </div>
    </div>

    <div class="stat-grid mb-3">
        <div class="stat">
            <div class="top"><span>Pesanan Lunas</span><span class="ic"><x-icon name="clipboard" :size="17" /></span></div>
            <div class="value">{{ $summary['count'] }} <small style="font-size:.75rem;font-weight:normal">transaksi</small></div>
        </div>
        <div class="stat">
            <div class="top"><span>Total Jam Disewa</span><span class="ic"><x-icon name="clock" :size="17" /></span></div>
            <div class="value">{{ $summary['hours'] }} <small style="font-size:.75rem;font-weight:normal">jam</small></div>
        </div>
        <div class="stat">
            <div class="top"><span>Rata-rata / Pesanan</span><span class="ic"><x-icon name="wallet" :size="17" /></span></div>
            <div class="value" style="font-size:1.1rem">{{ rupiah($summary['avg']) }}</div>
        </div>
        <div class="stat">
            <div class="top"><span>Hari Teraktif</span><span class="ic"><x-icon name="calendar" :size="17" /></span></div>
            <div class="value" style="font-size:1rem">{{ $daily->sortByDesc('revenue')->first() ? tanggal_id($daily->sortByDesc('revenue')->first()->booking_date) : '—' }}</div>
        </div>
    </div>

    {{-- Order Status Breakdown --}}
    <div class="card mb-3">
        <div class="card-head"><h3 style="margin:0">Ringkasan Status Pesanan (Periode Ini)</h3></div>
        <div class="card-body">
            <div class="grid grid-3" style="gap:16px">
                <div style="background:var(--bg-soft);padding:14px;border-radius:10px">
                    <div class="small text-muted mb-1">Pesanan Lunas</div>
                    <div class="strong" style="font-size:1.2rem;color:var(--success)">{{ $statusBreakdown['paid'] }} pesanan</div>
                    <div class="small mono mt-1">{{ rupiah($statusBreakdown['paid_val']) }}</div>
                </div>
                <div style="background:var(--bg-soft);padding:14px;border-radius:10px">
                    <div class="small text-muted mb-1">Menunggu Pembayaran</div>
                    <div class="strong" style="font-size:1.2rem;color:var(--warning)">{{ $statusBreakdown['pending'] }} pesanan</div>
                    <div class="small mono mt-1">{{ rupiah($statusBreakdown['pending_val']) }}</div>
                </div>
                <div style="background:var(--bg-soft);padding:14px;border-radius:10px">
                    <div class="small text-muted mb-1">Pesanan Dibatalkan</div>
                    <div class="strong" style="font-size:1.2rem;color:var(--danger)">{{ $statusBreakdown['cancelled'] }} pesanan</div>
                    <div class="small mono mt-1">{{ rupiah($statusBreakdown['cancelled_val']) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="layout-split mb-3">
        <div class="card">
            <div class="card-head"><h3 style="margin:0">Metode Pembayaran</h3></div>
            <div class="card-body">
                @foreach ([['qris', 'QRIS', 'var(--green-500)'], ['cash', 'Tunai', 'var(--green-300)']] as [$key, $label, $color])
                    @php $row = $method[$key]; @endphp
                    <div class="mb-2">
                        <div class="row-between small mb-1">
                            <span class="strong">{{ $label }} · {{ $row['count'] }} pesanan</span>
                            <span class="text-muted">{{ rupiah($row['revenue']) }} · {{ round(($row['revenue'] / $totalMethod) * 100) }}%</span>
                        </div>
                        <div class="progress-line"><span style="width:{{ max(2, round(($row['revenue'] / $totalMethod) * 100)) }}%;background:{{ $color }}"></span></div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <div class="card-head"><h3 style="margin:0">Jam Terlaris (Peak Hours)</h3><span class="small text-muted">Jumlah sewa slot</span></div>
            <div class="card-body">
                @forelse ($peakHours->sortByDesc('total') as $row)
                    <div class="mini-bar mb-1">
                        <span>{{ jam_id($row->hour) }}</span>
                        <span class="track"><span class="fill" style="width:{{ max(4, round($row->total / $maxPeak * 100)) }}%"></span></span>
                        <span class="val">{{ $row->total }} slot</span>
                    </div>
                @empty
                    <p class="small text-muted">Belum ada data.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Field Performance --}}
    <div class="card mb-3">
        <div class="card-head"><h3 style="margin:0">Performa Lapangan</h3></div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Lapangan</th><th class="right">Total Pesanan</th><th class="right">Pendapatan Sewa</th><th class="right">Kontribusi</th></tr></thead>
                <tbody>
                    @php $totalRevField = $byField->sum('revenue') ?: 1; @endphp
                    @foreach ($byField->sortByDesc('revenue') as $row)
                        <tr>
                            <td class="strong">{{ $row->field?->name ?? '—' }}</td>
                            <td class="right">{{ $row->total }}</td>
                            <td class="right mono">{{ rupiah($row->revenue) }}</td>
                            <td class="right">{{ round($row->revenue / $totalRevField * 100) }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Add-ons & Vouchers Breakdown --}}
    <div class="layout-split mb-3">
        <div class="card">
            <div class="card-head"><h3 style="margin:0">Layanan Tambahan (Add-ons) Terjual</h3></div>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Layanan</th><th class="right">Qty Terjual</th><th class="right">Pendapatan</th></tr></thead>
                    <tbody>
                        @forelse ($addonsSummary as $row)
                            <tr>
                                <td class="strong">{{ $row->addon?->name ?? '—' }}</td>
                                <td class="right">{{ $row->total_qty }}</td>
                                <td class="right mono">{{ rupiah($row->total_revenue) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><p class="small text-muted text-center py-2">Tidak ada layanan tambahan terjual.</p></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><h3 style="margin:0">Statistik Penggunaan Voucher</h3></div>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Kode Voucher</th><th class="right">Digunakan</th><th class="right">Total Diskon</th></tr></thead>
                    <tbody>
                        @forelse ($vouchersSummary as $row)
                            <tr>
                                <td class="strong">{{ $row->voucher?->code ?? '—' }}</td>
                                <td class="right">{{ $row->usage_count }}x</td>
                                <td class="right mono" style="color:var(--success)">-{{ rupiah($row->total_discount) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><p class="small text-muted text-center py-2">Tidak ada voucher digunakan.</p></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Daily Financial Ledger (QRIS & Tunai Reconciliation) --}}
    <div class="card mb-3">
        <div class="card-head">
            <h3 style="margin:0">Rekonsiliasi Keuangan Harian (QRIS &amp; Tunai)</h3>
            <span class="small text-muted">Audit Arus Kas Masuk</span>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th class="right">Pendapatan QRIS</th>
                        <th class="right">Pendapatan Tunai</th>
                        <th class="right">Total Harian</th>
                        <th class="right">Jumlah Pesanan</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $sumQris = 0;
                        $sumCash = 0;
                        $sumTotal = 0;
                        $sumCount = 0;
                    @endphp
                    @forelse ($daily as $row)
                        @php
                            $sumQris += $row->qris_revenue;
                            $sumCash += $row->cash_revenue;
                            $sumTotal += $row->revenue;
                            $sumCount += $row->total;
                        @endphp
                        <tr>
                            <td class="strong">{{ \Carbon\Carbon::parse($row->booking_date)->translatedFormat('d M Y') }}</td>
                            <td class="right mono" style="color:var(--green-600)">{{ rupiah($row->qris_revenue) }}</td>
                            <td class="right mono" style="color:var(--text-soft)">{{ rupiah($row->cash_revenue) }}</td>
                            <td class="right strong mono">{{ rupiah($row->revenue) }}</td>
                            <td class="right">{{ $row->total }}x</td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><p class="small text-muted text-center py-2">Belum ada data transaksi pada periode ini.</p></td></tr>
                    @endforelse
                </tbody>
                @if ($daily->isNotEmpty())
                    <tfoot>
                        <tr style="background:var(--bg-soft); font-weight:700;">
                            <td>TOTAL KESELURUHAN</td>
                            <td class="right mono" style="color:var(--green-600)">{{ rupiah($sumQris) }}</td>
                            <td class="right mono" style="color:var(--text-soft)">{{ rupiah($sumCash) }}</td>
                            <td class="right mono" style="color:var(--brand-strong)">{{ rupiah($sumTotal) }}</td>
                            <td class="right">{{ $sumCount }}x</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    {{-- Detailed Transactions Table --}}
    <div class="card">
        <div class="card-head"><h3 style="margin:0">Daftar Transaksi Lunas</h3><span class="badge">{{ $bookings->count() }} transaksi</span></div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Kode</th><th>Tanggal</th><th>Lapangan</th><th>Pemain</th><th>Jam</th><th>Metode</th><th class="right">Subtotal Lapangan</th><th class="right">Layanan</th><th class="right">Diskon</th><th class="right">Total</th></tr></thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td class="strong">{{ $booking->code }}</td>
                            <td class="small">{{ $booking->booking_date->format('d M Y') }}</td>
                            <td>{{ $booking->field?->name }}</td>
                            <td>{{ $booking->customer_name }}</td>
                            <td class="small">{{ $booking->timeRange() }}</td>
                            <td>{{ $booking->paymentLabel() }}</td>
                            <td class="right mono">{{ rupiah($booking->subtotal_field) }}</td>
                            <td class="right mono">{{ rupiah($booking->subtotal_addons) }}</td>
                            <td class="right mono" style="color:var(--success)">{{ $booking->discount > 0 ? '-'.rupiah($booking->discount) : '—' }}</td>
                            <td class="right mono strong">{{ rupiah($booking->total) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="10"><div class="empty" style="padding:32px"><p style="margin:0">Tidak ada transaksi lunas.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

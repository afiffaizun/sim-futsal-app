@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard Admin')
@section('subheading', 'Ringkasan operasional hari ini')

@section('content')
    <div class="page-head">
        <div>
            <h1>Dashboard operasional</h1>
            <p>{{ tanggal_id(today(), true) }} · pantau jadwal dan pesanan hari ini.</p>
        </div>
        <div class="row">
            <a href="{{ route('admin.direct-order') }}" class="btn btn-outline btn-sm"><x-icon name="plus" :size="16" /> Pesanan langsung</a>
            <a href="{{ route('admin.schedule') }}" class="btn btn-primary btn-sm"><x-icon name="calendar" :size="16" /> Jadwal</a>
        </div>
    </div>

    <div class="stat-grid mb-3">
        <div class="stat">
            <div class="top"><span>Pesanan hari ini</span><span class="ic"><x-icon name="clipboard" :size="17" /></span></div>
            <div class="value">{{ $stats['today_count'] }}</div>
            <div class="sub">Tidak termasuk yang dibatalkan</div>
        </div>
        <div class="stat accent">
            <div class="top"><span>Pendapatan hari ini</span><span class="ic"><x-icon name="wallet" :size="17" /></span></div>
            <div class="value" style="font-size:1.25rem">{{ rupiah($stats['today_revenue']) }}</div>
            <div class="sub">Pesanan lunas</div>
        </div>
        <div class="stat">
            <div class="top"><span>Menunggu bayar</span><span class="ic"><x-icon name="clock" :size="17" /></span></div>
            <div class="value">{{ $stats['pending'] }}</div>
            <div class="sub">Slot sedang ditahan</div>
        </div>
        <div class="stat">
            <div class="top"><span>Pendapatan bulan ini</span><span class="ic"><x-icon name="chart" :size="17" /></span></div>
            <div class="value" style="font-size:1.25rem">{{ rupiah($stats['month_revenue']) }}</div>
            <div class="sub">{{ $stats['members'] }} member · {{ $stats['fields_active'] }} lapangan aktif</div>
        </div>
    </div>

    <div class="layout-split">
        <div class="stack">
            <div class="card">
                <div class="card-head">
                    <h3 style="margin:0">Jadwal hari ini</h3>
                    <a href="{{ route('admin.orders.index') }}" class="small strong" style="color:var(--brand)">Semua pesanan</a>
                </div>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr><th>Jam</th><th>Pemain</th><th>Lapangan</th><th>Metode</th><th>Status</th><th class="right">Total</th><th></th></tr>
                        </thead>
                        <tbody>
                            @forelse ($todayBookings as $booking)
                                <tr>
                                    <td class="nowrap">{{ $booking->timeRange() }}</td>
                                    <td>
                                        <div class="strong">{{ $booking->customer_name }}</div>
                                        <div class="small text-muted">{{ $booking->code }}</div>
                                    </td>
                                    <td>{{ $booking->field->name }}</td>
                                    <td>{{ $booking->paymentLabel() }}</td>
                                    <td><span class="badge {{ $booking->statusClass() }}">{{ $booking->statusLabel() }}</span></td>
                                    <td class="right mono">{{ rupiah($booking->total) }}</td>
                                    <td class="right"><a href="{{ route('admin.orders.show', $booking) }}" class="btn btn-ghost btn-sm">Detail</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="7"><div class="empty" style="padding:28px"><p style="margin:0">Belum ada pesanan hari ini.</p></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-head"><h3 style="margin:0">Aktivitas terbaru</h3><a href="{{ route('admin.logs') }}" class="small strong" style="color:var(--brand)">Lihat log</a></div>
                <div class="card-body">
                    @forelse ($recentActivity as $log)
                        <div class="list-row">
                            <span class="avatar" style="width:34px;height:34px;font-size:.7rem">{{ $log->user?->initials ?? 'SY' }}</span>
                            <div class="grow">
                                <div class="title">{{ $log->description ?: $log->action }}</div>
                                <div class="sub">{{ $log->user?->name ?? 'Sistem' }} · {{ $log->created_at->diffForHumans() }}</div>
                            </div>
                            <span class="badge badge-muted">{{ $log->action }}</span>
                        </div>
                    @empty
                        <p class="small text-muted">Belum ada aktivitas.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="stack">
            <div class="card">
                <div class="card-head"><h3 style="margin:0">Akan datang</h3></div>
                <div class="card-body">
                    @forelse ($upcoming as $booking)
                        <div class="list-row">
                            <span class="time-badge">{{ $booking->booking_date->format('d M') }}</span>
                            <div class="grow">
                                <div class="title">{{ $booking->field->name }}</div>
                                <div class="sub">{{ $booking->timeRange() }} · {{ $booking->customer_name }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="small text-muted">Belum ada jadwal mendatang.</p>
                    @endforelse
                </div>
            </div>

            <div class="card card-pad">
                <h3 style="margin-bottom:10px">Aksi cepat</h3>
                <div class="stack-sm">
                    <a href="{{ route('admin.schedule') }}" class="row-between" style="padding:11px 13px;border:1px solid var(--border);border-radius:11px"><span class="row"><x-icon name="calendar" :size="17" /> Blokir slot</span><x-icon name="chevron-right" :size="15" /></a>
                    <a href="{{ route('admin.content') }}" class="row-between" style="padding:11px 13px;border:1px solid var(--border);border-radius:11px"><span class="row"><x-icon name="image" :size="17" /> Ganti gambar</span><x-icon name="chevron-right" :size="15" /></a>
                    <a href="{{ route('admin.announcements') }}" class="row-between" style="padding:11px 13px;border:1px solid var(--border);border-radius:11px"><span class="row"><x-icon name="megaphone" :size="17" /> Pengumuman</span><x-icon name="chevron-right" :size="15" /></a>
                </div>
            </div>
        </div>
    </div>
@endsection

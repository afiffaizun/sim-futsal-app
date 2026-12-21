@extends('layouts.public')

@section('title', 'Dashboard Member')

@section('content')
    <div class="container" style="padding: 16px 0 48px">
    @php $user = auth()->user(); @endphp

    <div class="page-head">
        <div>
            <h1>Halo, {{ explode(' ', $user->name)[0] }} 👋</h1>
            <p>Kelola pesanan, pantau jadwal, dan kumpulkan poinmu.</p>
        </div>
        <a href="{{ route('member.bookings.create') }}" class="btn btn-primary">
            <x-icon name="plus" :size="17" /> Pesan lapangan
        </a>
    </div>

    <div class="stat-grid mb-3">
        <div class="stat">
            <div class="top"><span>Total pesanan</span><span class="ic"><x-icon name="clipboard" :size="17" /></span></div>
            <div class="value">{{ $stats['total'] }}</div>
            <div class="sub">Semua pesanan kamu</div>
        </div>
        <div class="stat">
            <div class="top"><span>Lunas</span><span class="ic"><x-icon name="check" :size="17" /></span></div>
            <div class="value">{{ $stats['paid'] }}</div>
            <div class="sub">Pesanan sudah dibayar</div>
        </div>
        <div class="stat">
            <div class="top"><span>Menunggu bayar</span><span class="ic"><x-icon name="clock" :size="17" /></span></div>
            <div class="value">{{ $stats['pending'] }}</div>
            <div class="sub">Selesaikan sebelum slot dilepas</div>
        </div>
        <div class="stat accent">
            <div class="top"><span>Poin kamu</span><span class="ic"><x-icon name="star" :size="17" /></span></div>
            <div class="value">{{ number_format($stats['points'], 0, ',', '.') }}</div>
            <div class="sub">1 poin tiap Rp 10.000 pembayaran</div>
        </div>
    </div>

    <div class="layout-split">
        <div class="stack">
            <div class="card">
                <div class="card-head">
                    <h3 style="margin:0">Jadwal terdekat</h3>
                    <a href="{{ route('member.bookings.index') }}" class="small strong" style="color:var(--brand)">Lihat semua</a>
                </div>
                <div class="card-body">
                    @forelse ($upcoming as $booking)
                        <div class="list-row">
                            <div class="time-badge">
                                {{ $booking->booking_date->format('d M') }}<br>
                                <span style="font-size:.7rem">{{ jam_id($booking->start_hour) }}</span>
                            </div>
                            <div class="grow">
                                <div class="title">{{ $booking->field->name }} · {{ $booking->timeRange() }}</div>
                                <div class="sub">{{ hari_id($booking->booking_date) }}, {{ tanggal_id($booking->booking_date) }} · {{ $booking->paymentLabel() }}</div>
                            </div>
                            <span class="badge {{ $booking->statusClass() }}">{{ $booking->statusLabel() }}</span>
                            <a href="{{ route('member.bookings.show', $booking) }}" class="btn btn-soft btn-sm">
                                {{ $booking->isPending() ? 'Bayar' : 'Detail' }}
                            </a>
                        </div>
                    @empty
                        <div class="empty">
                            <span class="ic"><x-icon name="calendar" :size="24" /></span>
                            <h3>Belum ada jadwal terdekat</h3>
                            <p>Yuk pesan lapangan dan mulai main.</p>
                            <a href="{{ route('member.bookings.create') }}" class="btn btn-primary btn-sm mt-2">Pesan sekarang</a>
                        </div>
                    @endforelse
                </div>
            </div>

            @if ($needReview->isNotEmpty())
                <div class="card">
                    <div class="card-head">
                        <h3 style="margin:0">Beri ulasan</h3>
                        <span class="badge badge-warning">{{ $needReview->count() }} menunggu</span>
                    </div>
                    <div class="card-body">
                        @foreach ($needReview as $booking)
                            <div class="list-row">
                                <div class="grow">
                                    <div class="title">{{ $booking->field->name }} · {{ tanggal_id($booking->booking_date) }}</div>
                                    <div class="sub">{{ $booking->timeRange() }} · {{ $booking->code }}</div>
                                </div>
                                <a href="{{ route('member.reviews.index') }}" class="btn btn-outline btn-sm">Beri ulasan</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="stack">
            <div class="card card-pad">
                <h3 style="margin-bottom:4px">Pesan cepat</h3>
                <p class="small text-muted">Pilih lapangan lalu tentukan jam main.</p>
                <div class="stack-sm">
                    @foreach ($fields as $field)
                        <a href="{{ route('member.bookings.create', ['field_id' => $field->id]) }}" class="row-between" style="padding:11px 13px;border:1px solid var(--border);border-radius:11px">
                            <span class="row">
                                <span class="avatar" style="border-radius:9px">{{ $field->code }}</span>
                                <span class="small strong">{{ $field->name }}</span>
                            </span>
                            <x-icon name="chevron-right" :size="16" />
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="card card-pad" style="background:var(--brand-soft);border:0">
                <span class="badge badge-brand mb-1">Voucher aktif</span>
                <h3 style="margin-bottom:4px">Pakai GRATIS1</h3>
                <p class="small" style="margin-bottom:12px">Potongan Rp 10.000 untuk pemesanan hari kerja.</p>
                <a href="{{ route('member.vouchers.index') }}" class="btn btn-primary btn-sm">Lihat voucher &amp; poin</a>
            </div>
        </div>
    </div>
    </div>
@endsection

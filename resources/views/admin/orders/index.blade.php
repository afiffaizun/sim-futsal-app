@extends('layouts.app')

@section('title', 'Semua Pesanan')
@section('heading', 'Semua Pesanan')
@section('subheading', 'Kelola seluruh pemesanan')

@section('content')
    <div class="page-head">
        <div>
            <h1>Semua pesanan</h1>
            <p>Catat pembayaran tunai dan pantau status pesanan.</p>
        </div>
        <a href="{{ route('admin.direct-order') }}" class="btn btn-primary btn-sm"><x-icon name="plus" :size="16" /> Pesanan langsung</a>
    </div>

    <div class="stat-grid mb-3">
        <div class="stat">
            <div class="top"><span>Total pesanan</span><span class="ic"><x-icon name="clipboard" :size="17" /></span></div>
            <div class="value">{{ $stats['all'] }}</div>
        </div>
        <div class="stat">
            <div class="top"><span>Menunggu bayar</span><span class="ic"><x-icon name="clock" :size="17" /></span></div>
            <div class="value">{{ $stats['pending'] }}</div>
        </div>
        <div class="stat">
            <div class="top"><span>Lunas</span><span class="ic"><x-icon name="check" :size="17" /></span></div>
            <div class="value">{{ $stats['paid'] }}</div>
        </div>
        <div class="stat accent">
            <div class="top"><span>Total pendapatan</span><span class="ic"><x-icon name="wallet" :size="17" /></span></div>
            <div class="value" style="font-size:1.2rem">{{ rupiah($stats['revenue']) }}</div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="row wrap" style="gap:10px">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode / nama / HP" style="max-width:220px">
                <select name="status" style="max-width:160px">
                    <option value="">Semua status</option>
                    <option value="pending" @selected(request('status') === 'pending')>Menunggu bayar</option>
                    <option value="paid" @selected(request('status') === 'paid')>Lunas</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
                </select>
                <select name="method" style="max-width:150px">
                    <option value="">Semua metode</option>
                    <option value="qris" @selected(request('method') === 'qris')>QRIS</option>
                    <option value="cash" @selected(request('method') === 'cash')>Tunai</option>
                </select>
                <input type="date" name="date" value="{{ request('date') }}" style="max-width:170px">
                <button type="submit" class="btn btn-outline btn-sm"><x-icon name="search" :size="15" /> Filter</button>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost btn-sm">Reset</a>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pemain</th>
                        <th>Lapangan</th>
                        <th>Jadwal</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th class="right">Total</th>
                        <th class="right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>
                                <div class="strong">{{ $booking->code }}</div>
                                @if ($booking->is_direct)<span class="badge badge-muted">Langsung</span>@endif
                            </td>
                            <td>
                                <div class="strong">{{ $booking->customer_name }}</div>
                                <div class="small text-muted">{{ $booking->customer_phone ?: '—' }}</div>
                            </td>
                            <td>{{ $booking->field->name }}</td>
                            <td class="nowrap">
                                <div>{{ $booking->booking_date->format('d M Y') }}</div>
                                <div class="small text-muted">{{ $booking->timeRange() }}</div>
                            </td>
                            <td>{{ $booking->paymentLabel() }}</td>
                            <td><span class="badge {{ $booking->statusClass() }}">{{ $booking->statusLabel() }}</span></td>
                            <td class="right mono">{{ rupiah($booking->total) }}</td>
                            <td class="right nowrap">
                                <a href="{{ route('admin.orders.show', $booking) }}" class="btn btn-ghost btn-sm">Detail</a>
                                @if ($booking->isPending() && $booking->payment_method === 'cash')
                                    <form method="POST" action="{{ route('admin.orders.cash', $booking) }}" data-confirm="Catat pembayaran tunai {{ $booking->code }}?" style="display:inline">
                                        @csrf
                                        <button type="submit" class="btn btn-soft btn-sm">Catat lunas</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8"><div class="empty" style="padding:32px"><p style="margin:0">Tidak ada pesanan ditemukan.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="pagination">{{ $bookings->links() }}</div>
@endsection

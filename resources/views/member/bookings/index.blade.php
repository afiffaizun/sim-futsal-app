@extends('layouts.public')

@section('title', 'Riwayat Pesanan')

@section('content')
    <div class="container" style="padding: 16px 0 48px">
    <div class="page-head">
        <div>
            <h1>Riwayat pesanan</h1>
            <p>Cari, filter, dan kelola semua pesananmu.</p>
        </div>
        <a href="{{ route('member.bookings.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> Pesan lapangan</a>
    </div>

    <div class="row-between mb-3">
        <div class="tabs">
            @php $current = request('status', 'all'); @endphp
            <a href="{{ route('member.bookings.index') }}" class="tab {{ $current === 'all' ? 'active' : '' }}">Semua ({{ $counts['all'] }})</a>
            <a href="{{ route('member.bookings.index', ['status' => 'pending']) }}" class="tab {{ $current === 'pending' ? 'active' : '' }}">Menunggu ({{ $counts['pending'] }})</a>
            <a href="{{ route('member.bookings.index', ['status' => 'paid']) }}" class="tab {{ $current === 'paid' ? 'active' : '' }}">Lunas ({{ $counts['paid'] }})</a>
            <a href="{{ route('member.bookings.index', ['status' => 'cancelled']) }}" class="tab {{ $current === 'cancelled' ? 'active' : '' }}">Dibatalkan ({{ $counts['cancelled'] }})</a>
        </div>
        <form method="GET" action="{{ route('member.bookings.index') }}" class="row">
            @if (request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode / nama" style="width:200px">
            <button type="submit" class="btn btn-outline btn-sm"><x-icon name="search" :size="15" /> Cari</button>
        </form>
    </div>

    @forelse ($bookings as $booking)
        <div class="card mb-2">
            <div class="card-body">
                <div class="row-between">
                    <div class="row">
                        <span class="avatar" style="border-radius:11px">{{ $booking->field->code }}</span>
                        <div>
                            <div class="row" style="gap:8px">
                                <strong>{{ $booking->field->name }}</strong>
                                <span class="badge {{ $booking->statusClass() }}">{{ $booking->statusLabel() }}</span>
                                @if ($booking->is_direct)<span class="badge badge-muted">Pesanan langsung</span>@endif
                            </div>
                            <div class="small text-muted">{{ $booking->code }} · {{ $booking->paymentLabel() }}</div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="strong" style="font-size:1.08rem">{{ rupiah($booking->total) }}</div>
                        <div class="small text-muted">{{ $booking->addons->count() }} layanan tambahan</div>
                    </div>
                </div>

                <div class="row wrap mt-2" style="gap:18px;font-size:.85rem;color:var(--text-soft)">
                    <span class="row" style="gap:6px"><x-icon name="calendar" :size="15" /> {{ tanggal_id($booking->booking_date, true) }}</span>
                    <span class="row" style="gap:6px"><x-icon name="clock" :size="15" /> {{ $booking->timeRange() }}</span>
                    <span class="row" style="gap:6px"><x-icon name="wallet" :size="15" /> {{ $booking->paymentLabel() }}</span>
                    @if ($booking->isPending())
                        <span class="badge badge-warning"><span class="dot"></span> Menunggu pembayaran</span>
                    @endif
                </div>

                <div class="row wrap mt-2">
                    @if ($booking->isPending())
                        <a href="{{ route('member.bookings.show', $booking) }}" class="btn btn-primary btn-sm">Bayar sekarang</a>
                    @endif
                    @if ($booking->isPaid() || $booking->payment_method === 'cash')
                        <a href="{{ route('member.bookings.receipt', $booking) }}" class="btn btn-outline btn-sm"><x-icon name="clipboard" :size="15" /> {{ $booking->isPaid() ? 'Kuitansi' : 'Bukti Pesanan' }}</a>
                    @endif
                    <a href="{{ route('member.bookings.show', $booking) }}" class="btn btn-ghost btn-sm">Detail</a>

                    @if ($booking->status !== 'cancelled')
                        @if ($booking->canReschedule())
                            <a href="{{ route('member.bookings.reschedule', $booking) }}" class="btn btn-ghost btn-sm"><x-icon name="refresh" :size="15" /> Ubah jadwal</a>
                        @endif
                        @if ($booking->canCancel())
                            <form method="POST" action="{{ route('member.bookings.cancel', $booking) }}" data-confirm="Batalkan pesanan {{ $booking->code }}?" style="display:inline">
                                @csrf
                                <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger)">Batalkan</button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="card">
            <div class="empty">
                <span class="ic"><x-icon name="clipboard" :size="26" /></span>
                <h3>Belum ada pesanan</h3>
                <p>Pesanan yang kamu buat akan muncul di sini.</p>
                <a href="{{ route('member.bookings.create') }}" class="btn btn-primary btn-sm mt-2">Pesan lapangan</a>
            </div>
        </div>
    @endforelse

    <div class="pagination">
        {{ $bookings->links() }}
    </div>
    </div>
@endsection

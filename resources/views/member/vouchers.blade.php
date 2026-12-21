@extends('layouts.public')

@section('title', 'Voucher & Poin')

@section('content')
    <div class="container" style="padding: 16px 0 48px">
    @php $user = auth()->user(); @endphp

    <div class="page-head">
        <div>
            <h1>Voucher &amp; poin</h1>
            <p>Setiap 10 jam akumulasi main atau 100 poin, kamu berhak mendapat voucher gratis 1 jam dari admin!</p>
        </div>
        <a href="{{ route('member.bookings.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> Pesan lapangan</a>
    </div>

    <div class="grid grid-3 mb-3">
        <div class="stat accent">
            <div class="top"><span>Total poin</span><span class="ic"><x-icon name="star" :size="17" /></span></div>
            <div class="value">{{ number_format($points, 0, ',', '.') }}</div>
            <div class="sub">1 poin untuk setiap Rp 10.000 pembayaran lunas</div>
        </div>
        <div class="stat">
            <div class="top"><span>Akumulasi main</span><span class="ic"><x-icon name="clock" :size="17" /></span></div>
            <div class="value">{{ $totalHours }} jam</div>
            <div class="sub">
                @if($isEligible)
                    <strong style="color:var(--success)">✓ Memenuhi syarat voucher gratis!</strong>
                @else
                    Kurang {{ max(0, 10 - $totalHours) }} jam / {{ max(0, 100 - $points) }} poin lagi
                @endif
            </div>
        </div>
        <div class="stat">
            <div class="top"><span>Voucher saya</span><span class="ic"><x-icon name="ticket" :size="17" /></span></div>
            <div class="value">{{ $myVouchers->where('is_used', false)->count() }} aktif</div>
            <div class="sub">Voucher eksklusif dari admin</div>
        </div>
    </div>

    <div class="layout-split">
        <div class="card">
            <div class="card-head"><h3 style="margin:0">Voucher Saya (Eksklusif)</h3></div>
            <div class="card-body">
                @forelse ($myVouchers as $mv)
                    <div style="border:1px solid var(--border);border-radius:11px;padding:14px;margin-bottom:10px;{{ $mv->is_used ? 'opacity:.6;background:var(--bg-subtle,#f9f9f9)' : '' }}">
                        <div class="row-between">
                            <strong style="font-size:1.15rem;letter-spacing:.05em">{{ $mv->code }}</strong>
                            <span class="badge {{ $mv->is_used ? 'badge-muted' : 'badge-success' }}">{{ $mv->is_used ? 'Sudah digunakan' : 'Aktif (Siap Pakai)' }}</span>
                        </div>
                        <div class="small text-muted mt-1">Potongan {{ rupiah($mv->discount) }} untuk pesanan berikutnya</div>
                        @if($mv->is_used && $mv->booking)
                            <div class="small text-muted">Digunakan pada pesanan: <strong>{{ $mv->booking->code }}</strong></div>
                        @endif
                    </div>
                @empty
                    <div class="empty" style="padding:24px">
                        <p class="small text-muted" style="margin:0">Belum ada voucher eksklusif. Capai 10 jam main atau 100 poin agar admin dapat mengirimkan voucher gratis ke akunmu!</p>
                    </div>
                @endforelse

                <h3 style="margin:20px 0 10px;font-size:1.1rem">Daftar Voucher Umum</h3>
                <div class="grid grid-2">
                    @foreach ($vouchers as $voucher)
                        <div class="card" style="box-shadow:none;border-style:{{ $voucher->is_active ? 'solid' : 'dashed' }};{{ $voucher->is_active ? '' : 'opacity:.6' }}">
                            <div class="card-pad">
                                <div class="row-between">
                                    <span class="badge {{ $voucher->is_active ? 'badge-success' : 'badge-muted' }}">{{ $voucher->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    <x-icon name="ticket" :size="18" />
                                </div>
                                <div style="font-size:1.15rem;font-weight:800;letter-spacing:.06em;margin-top:8px">{{ $voucher->code }}</div>
                                <div class="small text-muted">Potongan {{ rupiah($voucher->discount) }} per pesanan</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><h3 style="margin:0">Riwayat poin</h3></div>
            <div class="card-body">
                @forelse ($history as $booking)
                    <div class="list-row">
                        <span class="time-badge" style="background:var(--success-soft);color:var(--success)">+{{ $booking->points_earned }}</span>
                        <div class="grow">
                            <div class="title">{{ $booking->code }}</div>
                            <div class="sub">{{ $booking->field?->name }} · {{ tanggal_id($booking->booking_date) }}</div>
                        </div>
                        <span class="small text-muted">{{ rupiah($booking->total) }}</span>
                    </div>
                @empty
                    <div class="empty">
                        <span class="ic"><x-icon name="star" :size="24" /></span>
                        <h3>Belum ada poin</h3>
                        <p>Poin didapat setelah pembayaran lunas.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    </div>
@endsection

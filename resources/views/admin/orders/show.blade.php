@extends('layouts.app')

@section('title', 'Pesanan '.$booking->code)
@section('heading', 'Detail Pesanan')
@section('subheading', $booking->code)

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $booking->code }}</h1>
            <p>Dibuat {{ $booking->created_at->translatedFormat('d M Y, H:i') }} WIB</p>
        </div>
        <div class="row">
            <a href="{{ route('admin.orders.receipt', $booking) }}" target="_blank" class="btn btn-outline btn-sm"><x-icon name="clipboard" :size="16" /> Print Kuitansi</a>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" :size="16" /> Kembali</a>
        </div>
    </div>

    <div class="layout-split">
        <div class="stack">
            <div class="card">
                <div class="card-head">
                    <h3 style="margin:0">Rincian</h3>
                    <span class="badge {{ $booking->statusClass() }}">{{ $booking->statusLabel() }}</span>
                </div>
                <div class="card-body">
                    <div class="form-grid">
                        <div class="summary-line"><span class="k">Pemain</span><span class="strong">{{ $booking->customer_name }}</span></div>
                        <div class="summary-line"><span class="k">Nomor HP</span><span class="strong">{{ $booking->customer_phone ?: '—' }}</span></div>
                        <div class="summary-line"><span class="k">Lapangan</span><span class="strong">{{ $booking->field->name }}</span></div>
                        <div class="summary-line" style="align-items:flex-start">
                            <span class="k">Jadwal & Jam</span>
                            <span class="strong text-right">
                                @php
                                    $groupedSlots = $booking->slots->groupBy(fn($s) => $s->date->toDateString());
                                @endphp
                                @foreach ($groupedSlots as $dateStr => $slots)
                                    <div>{{ tanggal_id(\Carbon\Carbon::parse($dateStr), true) }}: {{ collect($slots)->sortBy('hour')->map(fn($s) => sprintf('%02d.00 – %02d.00', $s->hour, $s->hour + 1))->implode(', ') }}</div>
                                @endforeach
                            </span>
                        </div>
                        <div class="summary-line"><span class="k">Metode</span><span class="strong">{{ $booking->paymentLabel() }}</span></div>
                        <div class="summary-line"><span class="k">Member</span><span class="strong">{{ $booking->user?->name ?? 'Non-member' }}</span></div>
                        <div class="summary-line"><span class="k">Tipe</span><span class="strong">{{ $booking->is_direct ? 'Pesanan langsung' : 'Online' }}</span></div>
                    </div>

                    @if ($booking->notes)
                        <div class="alert alert-info mt-2" style="margin-bottom:0"><x-icon name="info" :size="17" /><div>{{ $booking->notes }}</div></div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-head"><h3 style="margin:0">Rincian biaya</h3></div>
                <div class="card-body">
                    <div class="summary-line"><span class="k">Sewa lapangan ({{ $booking->duration() }} jam)</span><span class="mono">{{ rupiah($booking->subtotal_field) }}</span></div>
                    @foreach ($booking->addons as $addon)
                        <div class="summary-line"><span class="k">{{ $addon->name }} × {{ $addon->qty }}</span><span class="mono">{{ rupiah($addon->lineTotal()) }}</span></div>
                    @endforeach
                    @if ($booking->discount > 0)
                        <div class="summary-line"><span class="k">Voucher {{ $booking->voucher?->code }}</span><span class="mono" style="color:var(--success)">-{{ rupiah($booking->discount) }}</span></div>
                    @endif
                    <div class="summary-line total"><span>Total</span><span class="v">{{ rupiah($booking->total) }}</span></div>
                </div>
            </div>
        </div>

        <div class="stack">
            <div class="card card-pad">
                <h3 style="margin-bottom:12px">Status pembayaran</h3>
                <div class="summary-line"><span class="k">Status</span><span class="badge {{ $booking->statusClass() }}">{{ $booking->statusLabel() }}</span></div>
                <div class="summary-line"><span class="k">Metode</span><span class="strong">{{ $booking->paymentLabel() }}</span></div>
                <div class="summary-line"><span class="k">Dibayar pada</span><span class="strong">{{ $booking->paid_at?->translatedFormat('d M Y, H:i') ?? '—' }}</span></div>
                <div class="summary-line"><span class="k">Dicatat oleh</span><span class="strong">{{ $booking->payer?->name ?? '—' }}</span></div>
                <div class="stack-sm mt-3">
                    @if ($booking->isPending() && $booking->payment_method === 'cash')
                        <form method="POST" action="{{ route('admin.orders.cash', $booking) }}" data-confirm="Catat pembayaran tunai {{ $booking->code }}?">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-block">Catat pembayaran tunai</button>
                        </form>
                    @endif
                    @if ($booking->status !== 'cancelled')
                        <form method="POST" action="{{ route('admin.orders.cancel', $booking) }}" data-confirm="Batalkan pesanan {{ $booking->code }}?">
                            @csrf
                            <button type="submit" class="btn btn-ghost btn-block" style="color:var(--danger)">Batalkan pesanan</button>
                        </form>
                    @endif
                </div>
            </div>

            @if ($booking->slots->isNotEmpty())
                <div class="card card-pad">
                    <h3 style="margin-bottom:12px">Slot tersimpan</h3>
                    @foreach ($booking->slots->sortBy('hour') as $slot)
                        <div class="summary-line"><span class="k">{{ $slot->date->format('d M') }} · {{ jam_id($slot->hour) }}</span><span class="mono">{{ rupiah($slot->price) }}</span></div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection

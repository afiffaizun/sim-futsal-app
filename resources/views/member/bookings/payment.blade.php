@extends('layouts.public')

@section('title', 'Pembayaran '.$booking->code)

@section('content')
    <div class="container" style="padding: 16px 0 48px">
    <div class="page-head">
        <div>
            <h1>Selesaikan pembayaran</h1>
            <p>Pesanan <strong>{{ $booking->code }}</strong> · {{ $booking->field->name }}</p>
        </div>
        <div class="row">
            @if ($booking->payment_method === 'cash' || $booking->isPaid())
                <a href="{{ route('member.bookings.receipt', $booking) }}" class="btn btn-outline btn-sm"><x-icon name="clipboard" :size="16" /> {{ $booking->isPaid() ? 'Kuitansi' : 'Bukti Pesanan' }}</a>
            @endif
            <a href="{{ route('member.bookings.index') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" :size="16" /> Riwayat</a>
        </div>
    </div>

    @if ($booking->status === 'cancelled')
        <div class="card">
            <div class="empty">
                <span class="ic" style="background:var(--danger-soft);color:var(--danger)"><x-icon name="clock" :size="26" /></span>
                <h3>Pesanan dibatalkan</h3>
                <p>Waktu penahanan slot sudah habis atau pesanan dibatalkan. Silakan buat pesanan baru.</p>
                <a href="{{ route('member.bookings.create') }}" class="btn btn-primary btn-sm mt-2">Pesan lagi</a>
            </div>
        </div>
    @else
        <div class="layout-split">
            <div class="stack">
                <div class="card">
                    <div class="card-head">
                        <h3 style="margin:0">Rincian pesanan</h3>
                        <span class="badge {{ $booking->statusClass() }}">{{ $booking->statusLabel() }}</span>
                    </div>
                    <div class="card-body">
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
                        <div class="summary-line"><span class="k">Atas nama</span><span class="strong">{{ $booking->customer_name }}</span></div>
                        <hr style="margin:14px 0">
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

                @if ($booking->notes)
                    <div class="alert alert-info"><x-icon name="info" :size="18" /><div>{{ $booking->notes }}</div></div>
                @endif
            </div>

            <div class="stack">
                @php($currentMethod = $booking->payment_method === 'cash' ? 'cash' : 'qris')
                <div class="card card-pad pay-card">
                    <h3>Metode pembayaran</h3>

                    <form id="pay-form" method="POST"
                        action="{{ $currentMethod === 'cash' ? route('member.bookings.cash', $booking) : route('member.bookings.qris', $booking) }}"
                        data-qris="{{ route('member.bookings.qris', $booking) }}"
                        data-cash="{{ route('member.bookings.cash', $booking) }}">
                        @csrf

                        <label class="pay-choice {{ $currentMethod === 'qris' ? 'is-selected' : '' }}">
                            <input type="radio" name="pay_method" value="qris" @checked($currentMethod === 'qris')>
                            <span class="pay-radio"></span>
                            <span>
                                <span class="pay-name">QRIS</span>
                                <span class="pay-desc">Bayar online, langsung lunas</span>
                            </span>
                        </label>

                        <label class="pay-choice {{ $currentMethod === 'cash' ? 'is-selected' : '' }}">
                            <input type="radio" name="pay_method" value="cash" @checked($currentMethod === 'cash')>
                            <span class="pay-radio"></span>
                            <span>
                                <span class="pay-name">Tunai</span>
                                <span class="pay-desc">Bayar di lokasi, dicatat oleh Admin</span>
                            </span>
                        </label>

                        <div class="pay-qr" id="pay-qr" @if ($currentMethod !== 'qris') hidden @endif>
                            <div class="qr-box" style="text-align:center">
                                @if (setting('qris_image'))
                                    <img src="{{ media_url(setting('qris_image')) }}" alt="QRIS" style="max-width:200px;height:auto;margin:0 auto;border-radius:10px">
                                @else
                                    @include('partials.qris-qr')
                                @endif
                            </div>
                        </div>

                        <div class="pay-total">
                            <span>Jumlah dibayar</span>
                            <span class="amount">{{ rupiah($booking->total) }}</span>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-lg">
                            Konfirmasi pembayaran
                        </button>

                        <p class="pay-help">Jika memilih tunai, pesanan tetap ditahan sampai Anda membayar di lokasi.</p>
                    </form>
                </div>

                @if ($booking->canModify())
                    <div class="card card-pad">
                        <div class="row-between">
                            <div>
                                <strong class="small">Perlu ubah pesanan?</strong>
                                <div class="small text-muted">Bisa diubah paling lambat 24 jam sebelum main.</div>
                            </div>
                            <a href="{{ route('member.bookings.reschedule', $booking) }}" class="btn btn-soft btn-sm">Ubah jadwal</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @if ($booking->isPending())
        <form method="POST" action="{{ route('member.bookings.cancel', $booking) }}" data-confirm="Batalkan pesanan {{ $booking->code }}?" class="mt-3">
            @csrf
            <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger)">Batalkan pesanan</button>
        </form>
    @endif

    @push('scripts')
        <script>
            (function () {
                var form = document.getElementById('pay-form');
                if (!form) return;

                var qr = document.getElementById('pay-qr');

                function update() {
                    var selected = form.querySelector('input[name="pay_method"]:checked');
                    if (!selected) return;

                    form.action = selected.value === 'cash'
                        ? form.getAttribute('data-cash')
                        : form.getAttribute('data-qris');

                    form.querySelectorAll('.pay-choice').forEach(function (label) {
                        var input = label.querySelector('input');
                        label.classList.toggle('is-selected', input && input.checked);
                    });

                    if (qr) qr.hidden = selected.value !== 'qris';
                }

                form.querySelectorAll('input[name="pay_method"]').forEach(function (input) {
                    input.addEventListener('change', update);
                });

                update();
            })();
        </script>
    @endpush
    </div>
@endsection

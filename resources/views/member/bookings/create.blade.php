@extends('layouts.public')

@section('title', 'Pesan Lapangan')

@section('content')
    <div class="container" style="padding: 16px 0 48px">
    @php
        $initialDate = old('booking_date', $date->toDateString());
        $initialHours = array_map('intval', (array) old('hours', $preselectHour !== null ? [$preselectHour] : []));
    @endphp

    <div class="page-head">
        <div>
            <h1>Pesan lapangan</h1>
            <p>Klik jam yang tersedia pada tabel, lalu lanjutkan booking. Bukti pemesanan langsung diterbitkan, pembayaran dapat dilakukan melalui QRIS atau tunai di kasir.</p>
        </div>
        <a href="{{ route('member.bookings.index') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" :size="16" /> Riwayat</a>
    </div>

    <form id="booking-form" method="POST" action="{{ route('member.bookings.store') }}">
        @csrf
        <input type="hidden" name="field_id" value="{{ $field->id }}">
        <input type="hidden" name="booking_date" id="booking-date-input" value="{{ $initialDate }}">

        @include('partials.week-tabs', [
            'fields' => $fields,
            'field' => $field,
            'weekOffset' => $weekOffset,
            'weekRoute' => 'member.bookings.create',
        ])

        <div class="booking-layout">
            <div class="booking-main-stack">
                @include('partials.week-schedule', [
                    'fields' => $fields,
                    'field' => $field,
                    'days' => $days,
                    'weekSlots' => $weekSlots,
                    'weekStart' => $weekStart,
                    'weekOffset' => $weekOffset,
                    'maxWeek' => $maxWeek,
                    'weekRoute' => 'member.bookings.create',
                    'mode' => 'pick',
                    'selectedDate' => $initialDate,
                    'selectedHours' => $initialHours,
                ])

                <div id="slot-warning" class="alert alert-warning" style="display:none;margin-bottom:0"></div>
            </div>

            <aside>
                <div class="card package-card">
                    <div class="package-media">
                        <img src="{{ $field->imageUrl() }}" alt="Foto {{ $field->name }}">
                    </div>
                    <div class="package-body">
                        <div class="package-title-row">
                            <div>
                                <div class="small text-muted">Paket Booking</div>
                                <h3>{{ $field->name }}</h3>
                                <div class="package-meta"><span id="pkg-duration">0 jam</span></div>
                            </div>
                            <span class="package-price" id="pkg-price">Rp 0</span>
                        </div>

                        <div class="package-pick" id="sum-hours" style="display:flex;flex-direction:column;gap:8px">
                            <span class="text-muted">Pilih jam pada tabel</span>
                        </div>

                        <details class="package-extra">
                            <summary>Tambahan, voucher &amp; catatan</summary>
                            <div class="package-extra-body">
                                <div>
                                    <div class="label mb-1">Layanan tambahan</div>
                                    @forelse ($addons as $addon)
                                        <div class="addon-row">
                                            <div class="info">
                                                <div class="n">{{ $addon->name }}</div>
                                                <div class="p">{{ rupiah($addon->price) }} / unit</div>
                                            </div>
                                            <input type="number" class="qty" name="addons[{{ $addon->id }}]" value="{{ old('addons.'.$addon->id, 0) }}" min="0" max="20" data-addon-price="{{ $addon->price }}" aria-label="Jumlah {{ $addon->name }}">
                                        </div>
                                    @empty
                                        <p class="small text-muted" style="margin:0">Belum ada layanan tambahan.</p>
                                    @endforelse
                                </div>

                                <div class="field" style="margin-bottom:0">
                                    <label for="voucher_code">Kode voucher (opsional)</label>
                                    <input type="text" id="voucher_code" name="voucher_code" value="{{ old('voucher_code') }}" placeholder="Contoh: GRATIS1" style="text-transform:uppercase">
                                    @if ($vouchers->isNotEmpty() || (isset($myVouchers) && $myVouchers->isNotEmpty()))
                                        <div class="row wrap" style="gap:6px;margin-top:6px">
                                            @if(isset($myVouchers))
                                                @foreach ($myVouchers as $mv)
                                                    <button type="button" class="chip chip-success" data-voucher="{{ $mv->code }}" title="Voucher Eksklusif dari Admin">
                                                        ⭐ {{ $mv->code }} · {{ rupiah($mv->discount) }}
                                                    </button>
                                                @endforeach
                                            @endif
                                            @foreach ($vouchers as $voucher)
                                                <button type="button" class="chip chip-brand" data-voucher="{{ $voucher->code }}">
                                                    {{ $voucher->code }} · {{ rupiah($voucher->discount) }}
                                                </button>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <div class="field" style="margin-bottom:0">
                                    <label for="notes">Catatan (opsional)</label>
                                    <textarea id="notes" name="notes" placeholder="Misalnya: butuh 2 set rompi..." style="min-height:70px">{{ old('notes') }}</textarea>
                                </div>
                            </div>
                        </details>

                        <button type="submit" class="btn btn-primary btn-block btn-lg" id="submit-booking" disabled>
                            Lanjut Booking <x-icon name="arrow-right" :size="17" />
                        </button>

                        <div class="package-note">
                            <x-icon name="help" :size="15" />
                            <span>Ingin custom? Hubungi admin kami di <strong>{{ setting('phone') }}</strong>.</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </form>

    <div id="voucher-data" data-vouchers="{{ json_encode($vouchers->pluck('discount', 'code')->merge(isset($myVouchers) ? $myVouchers->pluck('discount', 'code') : []), JSON_HEX_APOS | JSON_HEX_QUOT) }}" hidden></div>

    @push('scripts')
        <script>
            (function () {
                var form = document.getElementById('booking-form');
                if (!form) return;

                var dateInput = document.getElementById('booking-date-input');
                var submitBtn = document.getElementById('submit-booking');
                var warning = document.getElementById('slot-warning');
                var boxes = Array.prototype.slice.call(form.querySelectorAll('.week-checkbox'));

                function num(v) { return parseInt(v, 10) || 0; }

                function picked() {
                    return boxes.filter(function (b) { return b.checked; });
                }

                function sync() {
                    var chosen = picked();

                    boxes.forEach(function (b) {
                        var cell = b.closest('.week-cell');
                        if (cell) cell.classList.toggle('is-picked', b.checked);
                    });

                    var grouped = {};
                    chosen.forEach(function (b) {
                        var d = b.getAttribute('data-date');
                        var label = b.getAttribute('data-date-label');
                        var h = num(b.getAttribute('data-hour'));
                        if (!grouped[d]) grouped[d] = { label: label, hours: [] };
                        grouped[d].hours.push(h);
                    });

                    var sumHours = document.getElementById('sum-hours');
                    if (sumHours) {
                        var html = '';
                        for (var d in grouped) {
                            var sortedHours = grouped[d].hours.sort(function(a,b){return a-b;});
                            var hStr = sortedHours.map(function (h) { return ('0' + h).slice(-2) + '.00'; }).join(', ');
                            html += '<div style="background:var(--surface-2,#f8f9fa);border:1px solid var(--border);border-radius:10px;padding:8px 12px">' +
                                    '<div class="small strong" style="color:var(--brand);margin-bottom:2px">📅 ' + grouped[d].label + '</div>' +
                                    '<div style="font-size:.9rem">⏰ ' + hStr + '</div>' +
                                    '</div>';
                        }
                        sumHours.innerHTML = html || '<span class="text-muted">Pilih jam pada tabel</span>';
                    }

                    var pkgDuration = document.getElementById('pkg-duration');
                    if (pkgDuration) {
                        pkgDuration.textContent = chosen.length + ' jam';
                    }

                    if (submitBtn) submitBtn.disabled = chosen.length === 0;
                }

                boxes.forEach(function (box) {
                    box.addEventListener('change', function () {
                        if (warning) warning.style.display = 'none';
                        sync();
                    });
                });

                form.addEventListener('submit', function (e) {
                    form.querySelectorAll('.dynamic-item-input').forEach(function(el){ el.remove(); });

                    var chosen = picked();
                    var grouped = {};
                    chosen.forEach(function (b) {
                        var date = b.getAttribute('data-date');
                        var hour = num(b.getAttribute('data-hour'));
                        if (!grouped[date]) grouped[date] = [];
                        grouped[date].push(hour);
                    });

                    var index = 0;
                    for (var date in grouped) {
                        var dateInput = document.createElement('input');
                        dateInput.type = 'hidden';
                        dateInput.name = 'items[' + index + '][date]';
                        dateInput.value = date;
                        dateInput.className = 'dynamic-item-input';
                        form.appendChild(dateInput);

                        grouped[date].sort(function(a,b){return a-b;}).forEach(function(hour) {
                            var hourInput = document.createElement('input');
                            hourInput.type = 'hidden';
                            hourInput.name = 'items[' + index + '][hours][]';
                            hourInput.value = hour;
                            hourInput.className = 'dynamic-item-input';
                            form.appendChild(hourInput);
                        });
                        index++;
                    }
                });

                sync();
            })();
        </script>
    @endpush
    </div>
@endsection

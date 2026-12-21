@extends('layouts.public')

@section('title', 'Ubah Jadwal '.$booking->code)

@section('content')
    <div class="container" style="padding: 16px 0 48px">
    @php $duration = $booking->duration(); @endphp

    <div class="page-head">
        <div>
            <h1>Ubah jadwal</h1>
            <p>Pilih {{ $duration }} jam berurutan pada satu tanggal. Durasi pesanan tetap sama.</p>
        </div>
        <a href="{{ route('member.bookings.index') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" :size="16" /> Kembali</a>
    </div>

    <div class="card card-pad mb-3">
        <div class="row-between">
            <div>
                <div class="label">Lapangan</div>
                <div class="strong">{{ $booking->field->name }}</div>
                <div class="small text-muted">Jadwal saat ini: {{ tanggal_id($booking->booking_date, true) }} · {{ $booking->timeRange() }}</div>
            </div>
            <span class="badge badge-brand" id="pick-count">0 / {{ $duration }}</span>
        </div>
    </div>

    <form id="reschedule-form" method="POST" action="{{ route('member.bookings.reschedule.update', $booking) }}">
        @csrf
        <input type="hidden" name="booking_date" id="booking-date-input" value="{{ $date->toDateString() }}">

        @php
            $weekInclude = [
                'fields' => $fields,
                'field' => $booking->field,
                'days' => $days,
                'weekSlots' => $weekSlots,
                'weekStart' => $weekStart,
                'weekOffset' => $weekOffset,
                'maxWeek' => $maxWeek,
                'weekRoute' => 'member.bookings.reschedule',
                'weekParams' => ['booking' => $booking->id],
                'mode' => 'pick',
                'selectedDate' => $date->toDateString(),
            ];
        @endphp
        @include('partials.week-tabs', $weekInclude)

        <div class="layout-split">
            <div class="stack">
                @include('partials.week-schedule', $weekInclude)
                <div id="reschedule-warning" class="alert alert-warning" style="display:none;margin-bottom:0"></div>
            </div>

            <div class="card card-pad summary-card">
                <h3 style="margin-bottom:14px">Konfirmasi</h3>
                <div class="summary-line"><span class="k">Lapangan</span><span class="strong">{{ $booking->field->name }}</span></div>
                <div class="summary-line"><span class="k">Tanggal</span><span class="strong" id="rsum-date">{{ tanggal_id($date) }}</span></div>
                <div class="summary-line"><span class="k">Durasi</span><span class="strong">{{ $duration }} jam</span></div>
                <div class="summary-line"><span class="k">Jam dipilih</span><span id="rsum-hours" class="strong text-right">Belum dipilih</span></div>
                <button type="submit" id="reschedule-submit" class="btn btn-primary btn-block btn-lg mt-2" disabled>
                    Simpan jadwal <x-icon name="check" :size="17" />
                </button>
                <p class="small text-muted mt-2" style="margin-bottom:0">Perubahan hanya bisa dilakukan paling lambat 24 jam sebelum jam main.</p>
            </div>
        </div>
    </form>

    @push('scripts')
        <script>
            (function () {
                var form = document.getElementById('reschedule-form');
                if (!form) return;

                var need = {{ $duration }};
                var warn = document.getElementById('reschedule-warning');
                var submit = document.getElementById('reschedule-submit');
                var countBadge = document.getElementById('pick-count');
                var dateInput = document.getElementById('booking-date-input');
                var boxes = Array.prototype.slice.call(form.querySelectorAll('.week-checkbox'));

                function picked() {
                    return boxes.filter(function (b) { return b.checked; });
                }

                function contiguous(hours) {
                    for (var i = 1; i < hours.length; i++) {
                        if (hours[i] !== hours[i - 1] + 1) return false;
                    }
                    return true;
                }

                function check() {
                    var chosen = picked();
                    var dates = [];
                    chosen.forEach(function (b) {
                        var d = b.getAttribute('data-date');
                        if (dates.indexOf(d) === -1) dates.push(d);
                    });
                    var hours = chosen.map(function (b) { return parseInt(b.value, 10); })
                        .sort(function (a, b) { return a - b; });

                    boxes.forEach(function (b) {
                        var cell = b.closest('.week-cell');
                        if (cell) cell.classList.toggle('is-picked', b.checked);
                    });

                    if (dates.length === 1) {
                        dateInput.value = dates[0];
                        var label = chosen[0].getAttribute('data-date-label');
                        var dateText = document.getElementById('rsum-date');
                        if (dateText) dateText.textContent = label;
                    }

                    if (countBadge) countBadge.textContent = hours.length + ' / ' + need;

                    var hoursText = document.getElementById('rsum-hours');
                    if (hoursText) {
                        hoursText.textContent = hours.length
                            ? hours.map(function (h) { return ('0' + h).slice(-2) + '.00'; }).join(', ')
                            : 'Belum dipilih';
                    }

                    var valid = hours.length === need && dates.length === 1;
                    if (submit) submit.disabled = !valid;

                    if (!warn) return;
                    if (dates.length > 1) {
                        warn.style.display = 'flex';
                        warn.textContent = 'Pilih jam pada satu tanggal saja.';
                    } else if (hours.length > need) {
                        warn.style.display = 'flex';
                        warn.textContent = 'Pilih tepat ' + need + ' jam.';
                    } else {
                        warn.style.display = 'none';
                    }
                }

                boxes.forEach(function (box) {
                    box.addEventListener('change', function () {
                        var thisDate = box.getAttribute('data-date');
                        if (box.checked) {
                            picked().forEach(function (b) {
                                if (b !== box && b.getAttribute('data-date') !== thisDate) {
                                    b.checked = false;
                                }
                            });
                        }
                        check();
                    });
                });

                check();
            })();
        </script>
    @endpush
    </div>
@endsection

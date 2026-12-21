@extends('layouts.app')

@section('title', 'Pesanan Langsung')
@section('heading', 'Pesanan Langsung')
@section('subheading', 'Catat pemain yang datang ke lokasi')

@section('content')
    @php
        $selectedHours = old('hours', request()->filled('hour') ? [(int) request('hour')] : []);
        $selectedHours = array_map('intval', (array) $selectedHours);
    @endphp

    <div class="page-head">
        <div>
            <h1>Pesanan langsung</h1>
            <p>Pesanan dicatat sebagai <span class="badge badge-success">Lunas (tunai)</span>.</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">Semua pesanan</a>
    </div>

    <form id="booking-form" method="POST" action="{{ route('admin.direct-order.store') }}">
        @csrf
        <input type="hidden" name="field_id" value="{{ $field->id }}">
        <input type="hidden" name="booking_date" id="booking-date-input" value="{{ $date->toDateString() }}">

        @php
            $weekInclude = [
                'fields' => $fields,
                'field' => $field,
                'days' => $days,
                'weekSlots' => $weekSlots,
                'weekStart' => $weekStart,
                'weekOffset' => $weekOffset,
                'maxWeek' => $maxWeek,
                'weekRoute' => 'admin.direct-order',
                'mode' => 'pick',
                'selectedDate' => $date->toDateString(),
                'selectedHours' => $selectedHours,
            ];
        @endphp
        @include('partials.week-tabs', $weekInclude)

        <div class="layout-split">
            <div class="stack">
                <div class="card">
                    <div class="card-head"><h3 style="margin:0">Data pemain</h3></div>
                    <div class="card-body">
                        <div class="form-grid">
                            <div class="field">
                                <label for="customer_name">Nama pemain</label>
                                <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required placeholder="Nama pemain">
                            </div>
                            <div class="field">
                                <label for="customer_phone">Nomor HP</label>
                                <input type="tel" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="08xx-xxxx-xxxx">
                            </div>
                        </div>
                    </div>
                </div>

                @include('partials.week-schedule', $weekInclude)

                <div id="slot-warning" class="alert alert-warning" style="display:none;margin-bottom:0"></div>

                <div class="card">
                    <div class="card-head"><h3 style="margin:0">Layanan tambahan</h3></div>
                    <div class="card-body">
                        @foreach ($addons as $addon)
                            <div class="addon-row">
                                <div class="info">
                                    <div class="n">{{ $addon->name }}</div>
                                    <div class="p">{{ rupiah($addon->price) }} / unit</div>
                                </div>
                                <input type="number" class="qty" name="addons[{{ $addon->id }}]" value="{{ old('addons.'.$addon->id, 0) }}" min="0" max="20" data-addon-price="{{ $addon->price }}">
                            </div>
                        @endforeach
                        <div class="field mt-2" style="margin-bottom:0">
                            <label for="notes">Catatan</label>
                            <textarea id="notes" name="notes" placeholder="Catatan tambahan">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="card card-pad summary-card">
                    <h3 style="margin-bottom:14px">Ringkasan</h3>
                    <div class="summary-line"><span class="k">Lapangan</span><span class="strong">{{ $field->name }}</span></div>
                    <div class="summary-line"><span class="k">Tanggal</span><span class="strong" id="sum-date">{{ tanggal_id($date) }}</span></div>
                    <div class="summary-line"><span class="k">Jam dipilih</span><span id="sum-hours" class="strong text-right">Belum dipilih</span></div>
                    <hr style="margin:12px 0">
                    <div class="summary-line"><span class="k">Sewa lapangan</span><span id="sum-field" class="mono">Rp 0</span></div>
                    <div class="summary-line"><span class="k">Layanan tambahan</span><span id="sum-addons" class="mono">Rp 0</span></div>
                    <div class="summary-line"><span class="k">Potongan voucher</span><span id="sum-discount" class="mono">Rp 0</span></div>
                    <div class="summary-line total"><span>Total (tunai)</span><span id="sum-total" class="v">Rp 0</span></div>
                    <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">
                        <x-icon name="check" :size="17" /> Catat &amp; lunas
                    </button>
                </div>
            </div>
        </div>
    </form>

    @push('scripts')
        <script>
            (function () {
                var form = document.getElementById('booking-form');
                if (!form) return;

                var boxes = Array.prototype.slice.call(form.querySelectorAll('.week-checkbox'));
                var dateInput = document.getElementById('booking-date-input');
                var dateText = document.getElementById('sum-date');

                function picked() {
                    return boxes.filter(function (b) { return b.checked; });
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

                        boxes.forEach(function (b) {
                            var cell = b.closest('.week-cell');
                            if (cell) cell.classList.toggle('is-picked', b.checked);
                        });

                        var chosen = picked();
                        if (chosen.length) {
                            dateInput.value = chosen[0].getAttribute('data-date');
                            if (dateText) dateText.textContent = chosen[0].getAttribute('data-date-label');
                        }
                    });
                });
            })();
        </script>
    @endpush
@endsection

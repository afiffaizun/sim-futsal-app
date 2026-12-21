@extends('layouts.app')

@section('title', 'Jadwal Lapangan')
@section('heading', 'Jadwal Lapangan')
@section('subheading', 'Jadwal mingguan semua lapangan')

@section('content')
    <div class="page-head">
        <div>
            <h1>Jadwal lapangan</h1>
            <p>Pantau slot semua lapangan per minggu. Klik jam tersedia untuk mengisi form blokir.</p>
        </div>
    </div>

    @php
        $weekInclude = [
            'fields' => $fields,
            'field' => $field,
            'days' => $days,
            'weekSlots' => $weekSlots,
            'weekStart' => $weekStart,
            'weekOffset' => $weekOffset,
            'maxWeek' => $maxWeek,
            'weekRoute' => 'admin.schedule',
            'mode' => 'block',
        ];
    @endphp
    @include('partials.week-tabs', $weekInclude)
    @include('partials.week-schedule', $weekInclude)

    <div class="layout-split">
        <div class="card">
            <div class="card-head"><h3 style="margin:0">Blokir jadwal</h3><span class="badge badge-warning">Perawatan / keperluan lain</span></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.schedule.block') }}" id="block-form">
                    @csrf
                    <div class="form-grid">
                        <div class="field">
                            <label for="block-field">Lapangan</label>
                            <select id="block-field" name="field_id" required>
                                @foreach ($fields as $f)
                                    <option value="{{ $f->id }}" @selected($field->id === $f->id)>{{ $f->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="block-date">Tanggal</label>
                            <input type="date" id="block-date" name="date" value="{{ $date->toDateString() }}" required>
                        </div>
                    </div>
                    <div class="field">
                        <label for="block-reason">Alasan</label>
                        <input type="text" id="block-reason" name="reason" placeholder="Mis. perawatan rumput" required>
                    </div>
                    <div class="field">
                        <label>Pilih jam yang diblokir</label>
                        <div class="slot-pick">
                            @for ($h = (int) setting('open_hour', 8); $h < (int) setting('close_hour', 23); $h++)
                                <div class="slot-choice">
                                    <input type="checkbox" id="block-hour-{{ $h }}" name="hours[]" value="{{ $h }}">
                                    <label for="block-hour-{{ $h }}"><span class="t">{{ jam_id($h) }}</span></label>
                                </div>
                            @endfor
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Blokir slot terpilih</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><h3 style="margin:0">Blokir aktif</h3><span class="badge">{{ $blocks->count() }}</span></div>
            <div class="card-body">
                @forelse ($blocks->sortBy(fn($b) => \Carbon\Carbon::parse($b->date)->timestamp . '-' . $b->hour) as $block)
                    <div class="list-row">
                        <span class="time-badge">{{ $fields->firstWhere('id', $block->field_id)?->code }}</span>
                        <div class="grow">
                            <div class="title">{{ tanggal_id($block->date, false) }} · {{ jam_id($block->hour) }} · {{ $block->reason }}</div>
                            <div class="sub">Diblokir {{ $block->created_at->diffForHumans() }}</div>
                        </div>
                        <form method="POST" action="{{ route('admin.schedule.unblock', $block) }}" data-confirm="Buka blokir slot ini?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger)"><x-icon name="x" :size="15" /></button>
                        </form>
                    </div>
                @empty
                    <p class="small text-muted">Tidak ada slot diblokir pada minggu ini.</p>
                @endforelse
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            (function () {
                var form = document.getElementById('block-form');
                if (!form) return;

                document.querySelectorAll('.booking-schedule button.week-cell.available').forEach(function (cell) {
                    cell.addEventListener('click', function () {
                        var date = document.getElementById('block-date');
                        if (date) date.value = cell.getAttribute('data-date');

                        var field = document.getElementById('block-field');
                        if (field) field.value = cell.getAttribute('data-field-id');

                        var hour = document.getElementById('block-hour-' + cell.getAttribute('data-hour'));
                        if (hour) hour.checked = true;

                        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    });
                });
            })();
        </script>
    @endpush
@endsection

@php
    $mode = $mode ?? 'pick';
    $weekAnchor = $weekAnchor ?? '';
    $weekParams = $weekParams ?? [];
    $pickedHours = $selectedHours ?? [];
    $pickedDate = $selectedDate ?? null;
    $openHour = (int) setting('open_hour', 8);
    $closeHour = (int) setting('close_hour', 23);
    $hourList = range($openHour, max($openHour, $closeHour - 1));
    $monthsShort = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    $weekUrl = function ($targetField, $offset) use ($weekRoute, $weekParams, $weekAnchor) {
        return route($weekRoute, array_merge($weekParams, [
            'field_id' => $targetField->id,
            'week' => $offset,
        ])).$weekAnchor;
    };
@endphp

<div class="card booking-schedule">
    <div class="week-bar">
        @if ($weekOffset > 0)
            <a class="week-nav" href="{{ $weekUrl($field, $weekOffset - 1) }}" aria-label="Minggu sebelumnya"><x-icon name="chevron-left" :size="18" /></a>
        @else
            <span class="week-nav disabled"><x-icon name="chevron-left" :size="18" /></span>
        @endif

        <div class="week-title">{{ tanggal_id($weekStart) }} – {{ tanggal_id($weekStart->copy()->addDays(6)) }}</div>

        @if ($weekOffset < $maxWeek)
            <a class="week-nav" href="{{ $weekUrl($field, $weekOffset + 1) }}" aria-label="Minggu berikutnya"><x-icon name="chevron-right" :size="18" /></a>
        @else
            <span class="week-nav disabled"><x-icon name="chevron-right" :size="18" /></span>
        @endif
    </div>

    <div class="week-grid-wrap">
        <table class="week-grid">
            <thead>
                <tr>
                    <th class="time-col">Jam</th>
                    @foreach ($days as $day)
                        <th class="{{ $day->isToday() ? 'is-today' : '' }}">
                            <span class="dow">{{ hari_id($day) }}</span>
                            <span class="dom">{{ $day->day }} {{ $monthsShort[$day->month] }}</span>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($hourList as $hour)
                    <tr>
                        <th class="time-col">{{ sprintf('%02d.00', $hour) }}–{{ sprintf('%02d.00', $hour + 1) }}</th>
                        @foreach ($days as $day)
                            @php
                                $dateKey = $day->toDateString();
                                $slot = collect($weekSlots[$dateKey] ?? [])->firstWhere('hour', $hour);
                                $isPast = $day->lt(today()) || ($day->isToday() && $hour <= now()->hour);
                                $isAvailable = $slot && $slot['status'] === 'available' && ! $isPast;
                                $isChecked = $mode === 'pick' && $dateKey === $pickedDate && in_array($hour, $pickedHours, true);
                            @endphp
                            <td>
                                @if ($isAvailable)
                                    @if ($mode === 'pick')
                                        <label class="week-cell available {{ $isChecked ? 'is-picked' : '' }}">
                                            <input type="checkbox" class="week-checkbox" name="hours[]" value="{{ $hour }}"
                                                data-date="{{ $dateKey }}"
                                                data-date-label="{{ tanggal_id($day, true) }}"
                                                data-hour="{{ $hour }}"
                                                data-price="{{ $slot['price'] }}"
                                                @checked($isChecked)>
                                            <span class="c-status">Tersedia</span>
                                            <span class="c-price">{{ rupiah($slot['price']) }}</span>
                                        </label>
                                    @elseif ($mode === 'link')
                                        <a class="week-cell available" href="{{ ($canBook ?? false) ? route($linkRoute ?? 'member.bookings.create', ['field_id' => $field->id, 'date' => $dateKey, 'hour' => $hour]) : route('login') }}">
                                            <span class="c-status">Tersedia</span>
                                            <span class="c-price">{{ rupiah($slot['price']) }}</span>
                                        </a>
                                    @else
                                        <button type="button" class="week-cell available"
                                            data-date="{{ $dateKey }}"
                                            data-date-label="{{ tanggal_id($day, true) }}"
                                            data-hour="{{ $hour }}"
                                            data-field-id="{{ $field->id }}">
                                            <span class="c-status">Tersedia</span>
                                            <span class="c-price">{{ rupiah($slot['price']) }}</span>
                                        </button>
                                    @endif
                                @else
                                    <span class="week-cell disabled {{ $isPast ? 'is-past' : ($slot['status'] ?? 'maintenance') }}">
                                        {{ $isPast ? 'Lewat' : slot_label($slot['status'] ?? 'maintenance') }}
                                    </span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="week-legend">
        <span><span class="sw" style="background:var(--brand-soft);border-color:var(--green-400)"></span> Tersedia</span>
        <span><span class="sw" style="background:var(--brand);border-color:var(--brand)"></span> Dipilih</span>
        <span><span class="sw" style="background:var(--warning-soft);border-color:#e6b566"></span> Ditahan</span>
        <span><span class="sw" style="background:var(--danger-soft);border-color:var(--danger)"></span> Terisi</span>
        <span><span class="sw" style="background:var(--surface-2);border-style:dashed"></span> Perawatan / lewat</span>
    </div>
</div>

<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class WeekScheduleService
{
    public function __construct(private ScheduleService $schedule) {}

    public function context(Request $request, Collection $fields, array $options = []): array
    {
        $today = Carbon::today();
        $maxWeek = (int) ($options['maxWeek'] ?? 8);
        $field = $options['field'] ?? $fields->firstWhere('id', (int) $request->query('field_id')) ?? $fields->first();
        $excludeBookingId = $options['excludeBookingId'] ?? null;

        $requestedDate = $options['date'] ?? ($request->filled('date') ? safe_date($request->query('date'), $today) : null);
        if ($requestedDate && $requestedDate->lt($today)) {
            $requestedDate = $today->copy();
        }

        $currentWeekStart = $today->copy()->startOfWeek(Carbon::MONDAY);
        $weekOffset = max(0, min($maxWeek, (int) $request->query('week', 0)));

        if ($requestedDate) {
            $requestedWeekStart = $requestedDate->copy()->startOfWeek(Carbon::MONDAY);
            $weekOffset = max(0, min($maxWeek, (int) floor($currentWeekStart->diffInDays($requestedWeekStart) / 7)));
        }

        $weekStart = $currentWeekStart->copy()->addWeeks($weekOffset);
        $weekEnd = $weekStart->copy()->addDays(6);

        $date = ($requestedDate && $requestedDate->betweenIncluded($weekStart, $weekEnd))
            ? $requestedDate
            : ($weekOffset === 0 ? $today->copy() : $weekStart->copy());

        $days = collect(range(0, 6))->map(fn ($i) => $weekStart->copy()->addDays($i));

        $weekSlots = [];
        foreach ($days as $day) {
            $weekSlots[$day->toDateString()] = $this->schedule->slotsFor($field, $day, $excludeBookingId);
        }

        return compact('field', 'date', 'days', 'weekSlots', 'weekStart', 'weekOffset', 'maxWeek');
    }
}

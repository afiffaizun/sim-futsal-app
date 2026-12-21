<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\Field;
use App\Models\Setting;
use App\Models\SlotBlock;
use App\Models\Tariff;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ScheduleService
{
    public function openHour(): int
    {
        return (int) Setting::get('open_hour', 8);
    }

    public function closeHour(): int
    {
        return (int) Setting::get('close_hour', 23);
    }

    public function hours(): array
    {
        $open = $this->openHour();
        $close = $this->closeHour();

        if ($open < 0 || $close > 24 || $close <= $open) {
            $open = 8;
            $close = 23;
        }

        return range($open, $close);
    }

    public function releaseExpired(): void
    {
        Booking::query()
            ->where('status', 'pending')
            ->whereNotNull('held_until')
            ->where('held_until', '<', now())
            ->update(['status' => 'cancelled']);
    }

    /**
     * Build slot list for one field on one date.
     *
     * @return array<int, array{hour:int,label:string,price:int,status:string}>
     */
    public function slotsFor(Field $field, Carbon $date, ?int $excludeBookingId = null): array
    {
        $this->releaseExpired();

        $start = $date->copy()->startOfDay();

        $blocks = SlotBlock::query()
            ->where('field_id', $field->id)
            ->whereDate('date', $start)
            ->pluck('hour')
            ->map(fn ($h) => (int) $h)
            ->all();

        $slots = BookingSlot::query()
            ->where('field_id', $field->id)
            ->whereDate('date', $start)
            ->when($excludeBookingId, fn ($q) => $q->where('booking_id', '!=', $excludeBookingId))
            ->whereHas('booking', fn ($q) => $q->whereIn('status', ['paid', 'pending']))
            ->with('booking')
            ->get()
            ->keyBy(fn ($s) => (int) $s->hour);

        $result = [];

        foreach ($this->hours() as $hour) {
            $status = 'available';

            if (! $field->is_active || in_array($hour, $blocks, true)) {
                $status = 'maintenance';
            } elseif (isset($slots[$hour])) {
                $status = 'booked';
            }

            $result[] = [
                'hour' => $hour,
                'label' => sprintf('%02d.00', $hour),
                'price' => Tariff::priceFor($start, $hour),
                'status' => $status,
            ];
        }

        return $result;
    }

    public function isSlotAvailable(int $fieldId, Carbon $date, int $hour, ?int $excludeBookingId = null): bool
    {
        $this->releaseExpired();

        $start = $date->copy()->startOfDay();

        $blocked = SlotBlock::query()
            ->where('field_id', $fieldId)
            ->whereDate('date', $start)
            ->where('hour', $hour)
            ->exists();

        if ($blocked) {
            return false;
        }

        return ! BookingSlot::query()
            ->where('field_id', $fieldId)
            ->whereDate('date', $start)
            ->where('hour', $hour)
            ->when($excludeBookingId, fn ($q) => $q->where('booking_id', '!=', $excludeBookingId))
            ->whereHas('booking', fn ($q) => $q->whereIn('status', ['paid', 'pending']))
            ->exists();
    }

    /**
     * @return array<int, array{hour:int,label:string,price:int,status:string}>
     */
    public function slotsForFieldIds(Collection $fields, Carbon $date): array
    {
        return $fields->mapWithKeys(fn ($field) => [$field->id => $this->slotsFor($field, $date)])->toArray();
    }
}

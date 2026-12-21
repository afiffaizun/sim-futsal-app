<?php

namespace App\Services;

use App\Models\Addon;
use App\Models\Booking;
use App\Models\BookingAddon;
use App\Models\BookingSlot;
use App\Models\Field;
use App\Models\Tariff;
use App\Models\User;
use App\Models\UserVoucher;
use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function __construct(private ScheduleService $schedule) {}

    /**
     * Calculate totals without persisting.
     *
     * @return array{subtotal_field:int,subtotal_addons:int,discount:int,total:int,lines:array}
     */
    public function calculate(mixed $itemsOrDate, mixed $hoursOrAddons = [], mixed $addonQty = [], mixed $voucherArg = null, mixed $userVoucherArg = null): array
    {
        $vouch = null;
        $uvouch = null;
        $addonArray = [];

        if ($itemsOrDate instanceof Carbon || is_string($itemsOrDate)) {
            $items = [[
                'date' => $itemsOrDate,
                'hours' => $hoursOrAddons,
            ]];
            $addonArray = is_array($addonQty) ? $addonQty : [];
            if (func_num_args() > 3) {
                $arg3 = func_get_arg(3);
                if ($arg3 instanceof Voucher) $vouch = $arg3;
                if ($arg3 instanceof UserVoucher) $uvouch = $arg3;
            }
            if (func_num_args() > 4) {
                $arg4 = func_get_arg(4);
                if ($arg4 instanceof Voucher) $vouch = $arg4;
                if ($arg4 instanceof UserVoucher) $uvouch = $arg4;
            }
        } else {
            $items = $itemsOrDate;
            $addonArray = is_array($hoursOrAddons) ? $hoursOrAddons : [];
            
            $args = func_get_args();
            for ($i = 2; $i < count($args); $i++) {
                $arg = $args[$i];
                if ($arg instanceof Voucher) {
                    $vouch = $arg;
                } elseif ($arg instanceof UserVoucher) {
                    $uvouch = $arg;
                }
            }
        }

        $voucher = $vouch;
        $userVoucher = $uvouch;

        $subtotalField = 0;
        $lines = [];

        foreach ($items as $item) {
            $date = Carbon::parse($item['date'])->startOfDay();
            $hours = $this->normalizeHours($item['hours']);

            foreach ($hours as $hour) {
                $price = Tariff::priceFor($date, $hour);
                $subtotalField += $price;
                $lines[] = [
                    'field_id' => $item['field_id'] ?? null,
                    'date' => $date,
                    'hour' => $hour,
                    'price' => $price,
                ];
            }
        }

        $subtotalAddons = 0;
        $addonLines = [];

        if (! empty($addonArray)) {
            $addons = Addon::query()->whereIn('id', array_keys($addonArray))->where('is_active', true)->get();
            foreach ($addons as $addon) {
                $qty = max(0, (int) ($addonArray[$addon->id] ?? 0));
                if ($qty > 0) {
                    $line = $addon->price * $qty;
                    $subtotalAddons += $line;
                    $addonLines[] = ['addon' => $addon, 'qty' => $qty, 'price' => $addon->price, 'total' => $line];
                }
            }
        }

        $discount = 0;
        if ($voucher && $voucher->is_active) {
            $discount = min($voucher->discount, $subtotalField + $subtotalAddons);
        } elseif ($userVoucher && ! $userVoucher->is_used) {
            $discount = min($userVoucher->discount, $subtotalField + $subtotalAddons);
        }

        $total = max(0, $subtotalField + $subtotalAddons - $discount);

        return [
            'subtotal_field' => $subtotalField,
            'subtotal_addons' => $subtotalAddons,
            'discount' => $discount,
            'total' => $total,
            'lines' => $lines,
            'addon_lines' => $addonLines,
        ];
    }

    /**
     * Create a booking and reserve its slots.
     */
    public function create(array $data): Booking
    {
        $items = $data['items'] ?? [
            [
                'field_id' => $data['field_id'] ?? null,
                'date' => $data['booking_date'],
                'hours' => $data['hours'],
            ]
        ];

        $field = Field::findOrFail($data['field_id']);
        if (! $field->is_active) {
            throw ValidationException::withMessages(['field_id' => 'Lapangan sedang tidak aktif.']);
        }

        foreach ($items as $item) {
            $date = Carbon::parse($item['date'])->startOfDay();
            $hours = $this->normalizeHours($item['hours']);

            $this->assertBookableDate($date);
            $this->assertWithinOperatingHours($hours);
        }

        $voucher = null;
        $userVoucher = null;
        if (! empty($data['voucher_code'])) {
            $code = strtoupper(trim($data['voucher_code']));
            $voucher = Voucher::where('code', $code)->where('is_active', true)->first();
            if (! $voucher && ! empty($data['user_id'])) {
                $userVoucher = UserVoucher::where('user_id', $data['user_id'])
                    ->where('code', $code)
                    ->where('is_used', false)
                    ->first();
            }
        }

        $calc = $this->calculate($items, $data['addons'] ?? [], $voucher, $userVoucher);

        $isDirect = (bool) ($data['is_direct'] ?? false);
        $method = $data['payment_method'] ?? 'cash';
        $paidNow = $isDirect;

        return DB::transaction(function () use ($data, $items, $field, $voucher, $userVoucher, $calc, $isDirect, $method, $paidNow) {
            foreach ($items as $item) {
                $date = Carbon::parse($item['date'])->startOfDay();
                $hours = $this->normalizeHours($item['hours']);
                $itemFieldId = $item['field_id'] ?? $field->id;

                $lockedField = Field::whereKey($itemFieldId)->lockForUpdate()->first();
                if (! $lockedField || ! $lockedField->is_active) {
                    throw ValidationException::withMessages(['field_id' => 'Lapangan sedang tidak aktif.']);
                }

                $this->assertSlotsAvailable($itemFieldId, $date, $hours);
            }

            if ($userVoucher) {
                $userVoucher = UserVoucher::whereKey($userVoucher->id)->lockForUpdate()->first();
                if (! $userVoucher || $userVoucher->is_used) {
                    throw ValidationException::withMessages(['voucher_code' => 'Voucher sudah digunakan atau tidak valid.']);
                }
            }

            $firstItem = $items[0];
            $firstDate = Carbon::parse($firstItem['date'])->startOfDay();
            $firstHours = $this->normalizeHours($firstItem['hours']);
            $totalHoursCount = array_sum(array_map(fn($item) => count($item['hours']), $items));

            $booking = new Booking;
            $booking->code = $this->generateCode();
            $booking->user_id = $data['user_id'] ?? null;
            $booking->field_id = $firstItem['field_id'] ?? $field->id;
            $booking->customer_name = $data['customer_name'];
            $booking->customer_phone = $data['customer_phone'] ?? null;
            $booking->booking_date = $firstDate;
            $booking->start_hour = min($firstHours);
            $booking->end_hour = max($firstHours) + 1;
            $booking->subtotal_field = $calc['subtotal_field'];
            $booking->subtotal_addons = $calc['subtotal_addons'];
            $booking->discount = $calc['discount'];
            $booking->total = $calc['total'];
            $booking->voucher_id = $voucher?->id;
            $booking->user_voucher_id = $userVoucher?->id;
            $booking->payment_method = $method;
            $booking->is_direct = $isDirect;
            $booking->status = $paidNow ? 'paid' : 'pending';
            $booking->held_until = null;
            $booking->paid_at = $paidNow ? now() : null;
            $booking->paid_by = $paidNow ? ($data['paid_by'] ?? null) : null;
            $booking->notes = $data['notes'] ?? null;
            $booking->points_earned = $paidNow && $booking->user_id ? $this->pointsFor($totalHoursCount) : 0;
            $booking->save();

            foreach ($calc['lines'] as $line) {
                BookingSlot::create([
                    'booking_id' => $booking->id,
                    'field_id' => $line['field_id'] ?? $field->id,
                    'date' => $line['date'],
                    'hour' => $line['hour'],
                    'price' => $line['price'],
                ]);
            }

            foreach ($calc['addon_lines'] as $line) {
                BookingAddon::create([
                    'booking_id' => $booking->id,
                    'addon_id' => $line['addon']->id,
                    'name' => $line['addon']->name,
                    'price' => $line['price'],
                    'qty' => $line['qty'],
                ]);
            }

            if ($userVoucher) {
                $userVoucher->update([
                    'is_used' => true,
                    'booking_id' => $booking->id,
                ]);
            }

            return $booking;
        });
    }

    public function markPaid(Booking $booking, string $method, ?int $paidBy = null): Booking
    {
        if ($booking->status === 'paid') {
            return $booking;
        }

        return DB::transaction(function () use ($booking, $method, $paidBy) {
            $locked = Booking::whereKey($booking->id)->lockForUpdate()->first();

            if (! $locked || $locked->status === 'paid') {
                return $locked ?? $booking;
            }

            if ($locked->status !== 'pending') {
                throw ValidationException::withMessages(['booking' => 'Pesanan ini sudah dibatalkan dan tidak dapat dibayar.']);
            }

            if ($locked->isExpired()) {
                $locked->update(['status' => 'cancelled', 'held_until' => null]);

                throw ValidationException::withMessages(['booking' => 'Waktu penahanan slot sudah habis. Silakan buat pesanan baru.']);
            }

            $locked->status = 'paid';
            $locked->payment_method = $method;
            $locked->paid_at = now();
            $locked->held_until = null;
            $locked->paid_by = $paidBy;
            $locked->points_earned = $locked->user_id ? $this->pointsFor($locked->duration()) : 0;
            $locked->save();

            if ($locked->user_id) {
                $this->awardPoints($locked);
            }

            if ($locked->user_voucher_id) {
                UserVoucher::whereKey($locked->user_voucher_id)->update([
                    'is_used' => true,
                    'used_at' => now(),
                    'booking_id' => $locked->id,
                ]);
            }

            return $locked;
        });
    }

    public function cancel(Booking $booking): void
    {
        DB::transaction(function () use ($booking) {
            $locked = Booking::whereKey($booking->id)->lockForUpdate()->first();

            if (! $locked || $locked->status === 'cancelled') {
                return;
            }

            if ($locked->points_earned > 0 && $locked->user_id) {
                $user = User::whereKey($locked->user_id)->lockForUpdate()->first();
                if ($user) {
                    $user->decrement('points', min($user->points, $locked->points_earned));
                }
                $locked->points_earned = 0;
            }

            $locked->status = 'cancelled';
            $locked->held_until = null;
            $locked->save();
        });
    }

    /**
     * Reschedule preserving duration and chosen start hour.
     */
    public function reschedule(Booking $booking, Carbon $date, array $hours): Booking
    {
        $hours = $this->normalizeHours($hours);
        $duration = $booking->duration();

        if (count($hours) !== $duration) {
            throw ValidationException::withMessages(['hours' => 'Durasi pesanan harus tetap '.$duration.' jam.']);
        }

        if ($booking->status === 'cancelled') {
            throw ValidationException::withMessages(['booking' => 'Pesanan yang dibatalkan tidak dapat diubah.']);
        }

        $this->assertBookableDate($date);
        $this->assertWithinOperatingHours($hours);

        $calc = $this->calculate($date, $hours, [], $booking->voucher);

        DB::transaction(function () use ($booking, $date, $hours, $calc) {
            $lockedField = Field::whereKey($booking->field_id)->lockForUpdate()->first();
            if (! $lockedField || ! $lockedField->is_active) {
                throw ValidationException::withMessages(['booking' => 'Lapangan sedang tidak aktif.']);
            }

            $locked = Booking::whereKey($booking->id)->lockForUpdate()->first();
            if (! $locked || $locked->status === 'cancelled') {
                throw ValidationException::withMessages(['booking' => 'Pesanan ini tidak dapat diubah.']);
            }

            $this->assertSlotsAvailable($locked->field_id, $date, $hours, $locked->id);

            BookingSlot::where('booking_id', $locked->id)->delete();

            foreach ($calc['lines'] as $line) {
                BookingSlot::create([
                    'booking_id' => $locked->id,
                    'field_id' => $locked->field_id,
                    'date' => $date,
                    'hour' => $line['hour'],
                    'price' => $line['price'],
                ]);
            }

            $discount = $locked->discount;
            if ($locked->voucher && $locked->voucher->is_active) {
                $discount = min($locked->voucher->discount, $calc['subtotal_field'] + $locked->subtotal_addons);
            }

            $oldPoints = $locked->points_earned;
            $newTotal = max(0, $calc['subtotal_field'] + $locked->subtotal_addons - $discount);
            $newPoints = $locked->status === 'paid' && $locked->user_id ? $this->pointsFor(count($hours)) : 0;

            $locked->booking_date = $date;
            $locked->start_hour = min($hours);
            $locked->end_hour = max($hours) + 1;
            $locked->subtotal_field = $calc['subtotal_field'];
            $locked->discount = $discount;
            $locked->total = $newTotal;
            $locked->points_earned = $newPoints;
            $locked->held_until = null;
            $locked->save();

            if ($locked->user_id && $newPoints !== $oldPoints) {
                User::whereKey($locked->user_id)->increment('points', $newPoints - $oldPoints);
            }
        });

        return $booking->refresh();
    }

    public function pointsFor(int $duration): int
    {
        return $duration * 10;
    }

    private function awardPoints(Booking $booking): void
    {
        if ($booking->points_earned > 0 && $booking->user) {
            $booking->user->increment('points', $booking->points_earned);
        }
    }

    private function assertBookableDate(Carbon $date): void
    {
        $today = Carbon::today();

        if ($date->lt($today)) {
            throw ValidationException::withMessages(['booking_date' => 'Tanggal sudah lewat.']);
        }

        if ($date->gt($today->copy()->addDays(62))) {
            throw ValidationException::withMessages(['booking_date' => 'Pemesanan hanya dibuka maksimal 2 bulan ke depan.']);
        }
    }

    private function assertWithinOperatingHours(array $hours): void
    {
        $operatingHours = $this->schedule->hours();

        foreach ($hours as $hour) {
            if (! in_array($hour, $operatingHours, true)) {
                throw ValidationException::withMessages(['hours' => 'Jam yang dipilih di luar jam operasional.']);
            }
        }
    }

    private function assertSlotsAvailable(int $fieldId, Carbon $date, array $hours, ?int $excludeBookingId = null): void
    {
        foreach ($hours as $hour) {
            if ($date->isToday() && $hour <= now()->hour) {
                throw ValidationException::withMessages(['hours' => 'Jam yang dipilih sudah lewat.']);
            }

            if (! $this->schedule->isSlotAvailable($fieldId, $date, $hour, $excludeBookingId)) {
                throw ValidationException::withMessages(['hours' => 'Sebagian jam yang dipilih sudah tidak tersedia. Silakan pilih ulang.']);
            }
        }
    }

    private function normalizeHours(array $hours): array
    {
        $hours = array_values(array_unique(array_map('intval', $hours)));
        sort($hours);

        if (empty($hours)) {
            throw ValidationException::withMessages(['hours' => 'Pilih minimal satu jam.']);
        }

        foreach ($hours as $hour) {
            if ($hour < 0 || $hour > 23) {
                throw ValidationException::withMessages(['hours' => 'Jam tidak valid.']);
            }
        }

        return $hours;
    }

    private function generateCode(): string
    {
        do {
            $code = 'TF1-'.now()->format('ymd').'-'.strtoupper(Str::random(4));
        } while (Booking::where('code', $code)->exists());

        return $code;
    }
}

<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'code', 'user_id', 'field_id', 'customer_name', 'customer_phone',
        'booking_date', 'start_hour', 'end_hour', 'subtotal_field',
        'subtotal_addons', 'discount', 'total', 'voucher_id', 'user_voucher_id', 'payment_method',
        'status', 'held_until', 'paid_at', 'paid_by', 'is_direct',
        'points_earned', 'notes',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'held_until' => 'datetime',
        'paid_at' => 'datetime',
        'is_direct' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function field()
    {
        return $this->belongsTo(Field::class);
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }

    public function userVoucher()
    {
        return $this->belongsTo(UserVoucher::class);
    }

    public function slots()
    {
        return $this->hasMany(BookingSlot::class);
    }

    public function addons()
    {
        return $this->hasMany(BookingAddon::class);
    }

    public function payer()
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function isExpired(): bool
    {
        return $this->isPending() && $this->held_until && $this->held_until->isPast();
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'paid' => 'Lunas',
            'pending' => 'Menunggu bayar',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function statusClass(): string
    {
        return match ($this->status) {
            'paid' => 'badge-success',
            'pending' => 'badge-warning',
            'cancelled' => 'badge-danger',
            default => 'badge-muted',
        };
    }

    public function paymentLabel(): string
    {
        return $this->payment_method === 'qris' ? 'QRIS' : 'Tunai';
    }

    public function getPaymentLabelAttribute(): string
    {
        return $this->paymentLabel();
    }

    public function timeRange(): string
    {
        return sprintf('%02d.00 – %02d.00', $this->start_hour, $this->end_hour);
    }

    public function startAt(): Carbon
    {
        return $this->booking_date->copy()->setTime($this->start_hour, 0);
    }

    public function canCancel(): bool
    {
        $hours = (int) Setting::get('cancel_hours', 24);
        return $this->status !== 'cancelled'
            && now()->addHours($hours)->lte($this->startAt());
    }

    public function canReschedule(): bool
    {
        $hours = (int) Setting::get('reschedule_hours', 24);
        return $this->status !== 'cancelled'
            && now()->addHours($hours)->lte($this->startAt());
    }

    public function canModify(): bool
    {
        return $this->canCancel() || $this->canReschedule();
    }

    public function duration(): int
    {
        return $this->slots()->count() ?: (($this->end_hour ?? 0) - ($this->start_hour ?? 0));
    }

    public function remainingHoldSeconds(): int
    {
        if (! $this->isPending() || ! $this->held_until) {
            return 0;
        }

        return max(0, now()->diffInSeconds($this->held_until, false));
    }
}

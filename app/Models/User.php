<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'points',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function isMember(): bool
    {
        return $this->role === 'member';
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function userVouchers()
    {
        return $this->hasMany(UserVoucher::class);
    }

    public function totalHoursPlayed(): int
    {
        $paidBookings = $this->bookings()->where('status', 'paid')->get();
        $hours = 0;
        foreach ($paidBookings as $booking) {
            $hours += ($booking->end_hour - $booking->start_hour);
        }
        return $hours;
    }

    public function isEligibleForVoucher(): bool
    {
        return $this->points >= 100 || $this->totalHoursPlayed() >= 10;
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));

        return strtoupper(substr($parts[0] ?? 'U', 0, 1).substr($parts[1] ?? '', 0, 1));
    }

    public function getPointsAttribute($value): int
    {
        if ($this->role === 'member') {
            return $this->totalHoursPlayed() * 10;
        }
        return (int) $value;
    }
}

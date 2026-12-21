<?php

use App\Models\Setting;
use Carbon\Carbon;

if (! function_exists('rupiah')) {
    function rupiah($number): string
    {
        return 'Rp '.number_format((int) $number, 0, ',', '.');
    }
}

if (! function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('media_url')) {
    function media_url(?string $path, string $fallback = 'images/hero.svg'): string
    {
        if ($path && file_exists(public_path('storage/'.$path))) {
            return asset('storage/'.$path);
        }

        return asset($fallback);
    }
}

if (! function_exists('safe_date')) {
    function safe_date($value, ?Carbon $fallback = null): Carbon
    {
        $fallback = ($fallback ?? Carbon::today())->copy()->startOfDay();

        if (blank($value)) {
            return $fallback;
        }

        try {
            return Carbon::parse($value)->startOfDay();
        } catch (\Throwable $e) {
            return $fallback;
        }
    }
}

if (! function_exists('tanggal_id')) {
    function tanggal_id($date, bool $withDay = false): string
    {
        $date = $date instanceof Carbon ? $date : Carbon::parse($date);

        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        $text = $date->day.' '.$months[$date->month].' '.$date->year;

        return $withDay ? $days[$date->dayOfWeek].', '.$text : $text;
    }
}

if (! function_exists('hari_id')) {
    function hari_id($date): string
    {
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        return $days[($date instanceof Carbon ? $date : Carbon::parse($date))->dayOfWeek];
    }
}

if (! function_exists('jam_id')) {
    function jam_id(int $hour): string
    {
        return sprintf('%02d.00', $hour);
    }
}

if (! function_exists('slot_label')) {
    function slot_label(string $status): string
    {
        return match ($status) {
            'available' => 'Tersedia',
            'held' => 'Ditahan',
            'booked' => 'Terisi',
            'maintenance' => 'Perawatan',
            default => ucfirst($status),
        };
    }
}

if (! function_exists('slot_class')) {
    function slot_class(string $status): string
    {
        return match ($status) {
            'available' => 'slot-available',
            'held' => 'slot-held',
            'booked' => 'slot-booked',
            'maintenance' => 'slot-maintenance',
            default => 'slot-available',
        };
    }
}

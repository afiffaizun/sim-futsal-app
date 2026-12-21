<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Field;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $todayBookings = Booking::with(['field', 'user'])
            ->whereDate('booking_date', $today)
            ->where('status', '!=', 'cancelled')
            ->orderBy('start_hour')
            ->get();

        $stats = [
            'today_count' => $todayBookings->count(),
            'today_revenue' => Booking::whereDate('booking_date', $today)->where('status', 'paid')->sum('total'),
            'pending' => Booking::where('status', 'pending')->count(),
            'fields_active' => Field::where('is_active', true)->count(),
            'members' => User::where('role', 'member')->count(),
            'month_revenue' => Booking::where('status', 'paid')
                ->whereMonth('booking_date', $today->month)
                ->whereYear('booking_date', $today->year)
                ->sum('total'),
        ];

        $recentActivity = ActivityLog::with('user')->latest()->take(8)->get();

        $upcoming = Booking::with('field')
            ->where('status', 'paid')
            ->whereDate('booking_date', '>=', $today)
            ->orderBy('booking_date')
            ->orderBy('start_hour')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('todayBookings', 'stats', 'recentActivity', 'upcoming'));
    }
}

<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfMonth = $today->copy()->startOfMonth();

        $paid = Booking::where('status', 'paid')->whereBetween('booking_date', [$startOfMonth, $today]);

        $stats = [
            'today_revenue' => Booking::where('status', 'paid')->whereDate('booking_date', $today)->sum('total'),
            'month_revenue' => (clone $paid)->sum('total'),
            'month_bookings' => (clone $paid)->count(),
            'avg_order' => (clone $paid)->avg('total') ?? 0,
        ];

        $methodSplit = Booking::where('status', 'paid')
            ->whereBetween('booking_date', [$startOfMonth, $today])
            ->selectRaw('payment_method, COUNT(*) as total, SUM(total) as revenue')
            ->groupBy('payment_method')
            ->get();

        $fieldRevenue = Booking::where('status', 'paid')
            ->whereBetween('booking_date', [$startOfMonth, $today])
            ->selectRaw('field_id, COUNT(*) as total, SUM(total) as revenue')
            ->groupBy('field_id')
            ->with('field')
            ->get();

        $recent = Booking::with('field')
            ->where('status', 'paid')
            ->latest('paid_at')
            ->take(6)
            ->get();

        return view('owner.dashboard', compact('stats', 'methodSplit', 'fieldRevenue', 'recent', 'today'));
    }
}

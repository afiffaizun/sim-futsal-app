<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use App\Models\Review;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $upcoming = Booking::with('field')
            ->where('user_id', $user->id)
            ->where('status', '!=', 'cancelled')
            ->whereDate('booking_date', '>=', today())
            ->orderBy('booking_date')
            ->orderBy('start_hour')
            ->take(4)
            ->get();

        $recent = Booking::with('field')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'total' => Booking::where('user_id', $user->id)->count(),
            'paid' => Booking::where('user_id', $user->id)->where('status', 'paid')->count(),
            'pending' => Booking::where('user_id', $user->id)->where('status', 'pending')->count(),
            'points' => $user->points,
        ];

        $reviewedBookingIds = Review::where('user_id', $user->id)->pluck('booking_id')->filter()->all();
        $needReview = Booking::with('field')
            ->where('user_id', $user->id)
            ->where('status', 'paid')
            ->whereNotIn('id', $reviewedBookingIds)
            ->latest()
            ->take(3)
            ->get();

        $fields = Field::where('is_active', true)->orderBy('code')->get();

        return view('member.dashboard', compact('upcoming', 'recent', 'stats', 'needReview', 'fields'));
    }
}

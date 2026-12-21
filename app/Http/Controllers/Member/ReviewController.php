<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $myReviews = Review::with('booking.field')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $reviewedIds = $myReviews->pluck('booking_id')->filter()->all();

        $eligible = Booking::with('field')
            ->where('user_id', $user->id)
            ->where('status', 'paid')
            ->whereNotIn('id', $reviewedIds)
            ->latest()
            ->get();

        return view('member.reviews', compact('myReviews', 'eligible'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'booking_id' => ['required', 'exists:bookings,id'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $booking = Booking::findOrFail($data['booking_id']);

        abort_unless($booking->user_id === $request->user()->id, 403);
        abort_unless($booking->status === 'paid', 403);

        Review::updateOrCreate(
            ['user_id' => $request->user()->id, 'booking_id' => $booking->id],
            ['rating' => $data['rating'], 'comment' => $data['comment'] ?? null, 'is_visible' => true]
        );

        ActivityLog::record('review.create', 'Memberi ulasan untuk pesanan '.$booking->code);

        return back()->with('success', 'Terima kasih! Ulasanmu sudah tersimpan.');
    }
}

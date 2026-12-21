<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\UserVoucher;
use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $vouchers = Voucher::where('is_active', true)->orderBy('code')->get();
        $myVouchers = UserVoucher::where('user_id', $user->id)->latest()->get();

        $pointsHistory = Booking::where('user_id', $user->id)
            ->where('points_earned', '>', 0)
            ->latest()
            ->take(10)
            ->get();

        return view('member.vouchers', [
            'vouchers' => $vouchers,
            'myVouchers' => $myVouchers,
            'points' => $user->points,
            'totalHours' => $user->totalHoursPlayed(),
            'isEligible' => $user->isEligibleForVoucher(),
            'history' => $pointsHistory,
        ]);
    }
}

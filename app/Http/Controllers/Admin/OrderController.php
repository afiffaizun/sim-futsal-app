<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private BookingService $bookingService) {}

    public function index(Request $request)
    {
        $query = Booking::with(['field', 'user']);

        if ($request->filled('status') && in_array($request->status, ['pending', 'paid', 'cancelled'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('method') && in_array($request->method, ['qris', 'cash'])) {
            $query->where('payment_method', $request->method);
        }

        if ($request->filled('date')) {
            $query->whereDate('booking_date', $request->date);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('code', 'like', "%{$q}%")
                    ->orWhere('customer_name', 'like', "%{$q}%")
                    ->orWhere('customer_phone', 'like', "%{$q}%");
            });
        }

        $bookings = $query->latest()->paginate(12)->withQueryString();

        $stats = [
            'all' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'paid' => Booking::where('status', 'paid')->count(),
            'revenue' => Booking::where('status', 'paid')->sum('total'),
        ];

        return view('admin.orders.index', compact('bookings', 'stats'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['field', 'user', 'addons', 'voucher', 'slots', 'payer']);

        return view('admin.orders.show', compact('booking'));
    }

    public function receipt(Booking $booking)
    {
        $booking->load(['field', 'addons', 'voucher', 'payer', 'user']);

        return view('member.bookings.receipt', compact('booking'));
    }

    public function markCashPaid(Request $request, Booking $booking)
    {
        if ($booking->status === 'paid') {
            return back()->with('error', 'Pesanan sudah lunas.');
        }

        $this->bookingService->markPaid($booking, 'cash', $request->user()->id);

        ActivityLog::record('payment.cash', 'Mencatat pembayaran tunai '.$booking->code.' ('.rupiah($booking->total).')');

        if (str_contains(url()->previous(), '/pesanan/')) {
            return redirect()->route('admin.orders.show', $booking)->with('success', 'Pembayaran tunai '.$booking->code.' dicatat. Pesanan lunas.');
        }

        return back()->with('success', 'Pembayaran tunai '.$booking->code.' dicatat. Pesanan lunas.');
    }

    public function cancel(Booking $booking)
    {
        if ($booking->status === 'cancelled') {
            return back()->with('error', 'Pesanan sudah dibatalkan.');
        }

        $this->bookingService->cancel($booking);
        ActivityLog::record('booking.cancel', 'Admin membatalkan pesanan '.$booking->code);

        return back()->with('success', 'Pesanan '.$booking->code.' dibatalkan.');
    }
}

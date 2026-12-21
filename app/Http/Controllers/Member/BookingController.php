<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Addon;
use App\Models\Booking;
use App\Models\Field;
use App\Models\Setting;
use App\Models\UserVoucher;
use App\Models\Voucher;
use App\Services\BookingService;
use App\Services\ScheduleService;
use App\Services\WeekScheduleService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function __construct(
        private BookingService $bookingService,
        private ScheduleService $schedule,
        private WeekScheduleService $weekSchedule
    ) {}

    public function index(Request $request)
    {
        $this->schedule->releaseExpired();

        $query = Booking::with(['field', 'addons'])
            ->where('user_id', $request->user()->id);

        if ($request->filled('status') && in_array($request->status, ['pending', 'paid', 'cancelled'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('code', 'like', "%{$q}%")
                    ->orWhere('customer_name', 'like', "%{$q}%");
            });
        }

        $bookings = $query->latest()->paginate(8)->withQueryString();

        $counts = [
            'all' => Booking::where('user_id', $request->user()->id)->count(),
            'pending' => Booking::where('user_id', $request->user()->id)->where('status', 'pending')->count(),
            'paid' => Booking::where('user_id', $request->user()->id)->where('status', 'paid')->count(),
            'cancelled' => Booking::where('user_id', $request->user()->id)->where('status', 'cancelled')->count(),
        ];

        return view('member.bookings.index', compact('bookings', 'counts'));
    }

    public function create(Request $request)
    {
        $fields = Field::where('is_active', true)->orderBy('code')->get();

        if ($fields->isEmpty()) {
            return redirect()->route('member.dashboard')->with('error', 'Belum ada lapangan aktif.');
        }

        $field = $fields->firstWhere('id', (int) $request->query('field_id')) ?? $fields->first();

        $today = Carbon::today();
        $maxWeek = 8;
        $currentWeekStart = $today->copy()->startOfWeek(Carbon::MONDAY);

        $requestedDate = $request->filled('date')
            ? safe_date($request->query('date'), $today)
            : null;

        if ($requestedDate && $requestedDate->lt($today)) {
            $requestedDate = $today->copy();
        }

        $weekOffset = max(0, min($maxWeek, (int) $request->query('week', 0)));

        if ($requestedDate) {
            $requestedWeekStart = $requestedDate->copy()->startOfWeek(Carbon::MONDAY);
            $weekOffset = max(0, min($maxWeek, (int) floor($currentWeekStart->diffInDays($requestedWeekStart) / 7)));
        }

        $weekStart = $currentWeekStart->copy()->addWeeks($weekOffset);
        $weekEnd = $weekStart->copy()->addDays(6);

        $date = ($requestedDate && $requestedDate->betweenIncluded($weekStart, $weekEnd))
            ? $requestedDate
            : ($weekOffset === 0 ? $today->copy() : $weekStart->copy());

        $days = collect(range(0, 6))->map(fn ($i) => $weekStart->copy()->addDays($i));

        $weekSlots = [];
        foreach ($days as $day) {
            $weekSlots[$day->toDateString()] = $this->schedule->slotsFor($field, $day);
        }

        $slots = $weekSlots[$date->toDateString()] ?? $this->schedule->slotsFor($field, $date);
        $preselectHour = $request->filled('hour') ? (int) $request->query('hour') : null;
        $addons = Addon::where('is_active', true)->get();
        $vouchers = Voucher::where('is_active', true)->get();
        $myVouchers = UserVoucher::where('user_id', $request->user()->id)->where('is_used', false)->get();

        return view('member.bookings.create', compact(
            'fields', 'field', 'date', 'slots', 'addons', 'vouchers', 'myVouchers', 'days',
            'weekSlots', 'weekStart', 'weekOffset', 'maxWeek', 'preselectHour'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'field_id' => ['required', 'exists:fields,id'],
            'booking_date' => ['nullable', 'date'],
            'hours' => ['nullable', 'array'],
            'hours.*' => ['integer', 'between:0,23'],
            'items' => ['nullable', 'array', 'min:1'],
            'items.*.date' => ['required_with:items', 'date'],
            'items.*.hours' => ['required_with:items', 'array', 'min:1'],
            'items.*.hours.*' => ['integer', 'between:0,23'],
            'addons' => ['nullable', 'array'],
            'addons.*' => ['integer', 'min:0', 'max:20'],
            'voucher_code' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $voucherCode = $request->input('voucher_code');
        $voucherCodeClean = null;
        if (! empty($voucherCode)) {
            $code = strtoupper(trim($voucherCode));
            $voucher = Voucher::where('code', $code)->where('is_active', true)->first();
            if ($voucher) {
                $voucherCodeClean = $voucher->code;
            } else {
                $userVoucher = UserVoucher::where('user_id', $request->user()->id)
                    ->where('code', $code)
                    ->where('is_used', false)
                    ->first();
                if ($userVoucher) {
                    $voucherCodeClean = $userVoucher->code;
                } else {
                    throw ValidationException::withMessages(['voucher_code' => 'Kode voucher tidak valid atau sudah digunakan.']);
                }
            }
        }

        $bookingData = [
            'user_id' => $request->user()->id,
            'field_id' => $data['field_id'],
            'addons' => $data['addons'] ?? [],
            'voucher_code' => $voucherCodeClean,
            'customer_name' => $request->user()->name,
            'customer_phone' => $request->user()->phone,
            'payment_method' => 'cash',
            'notes' => $data['notes'] ?? null,
        ];

        if (!empty($data['items'])) {
            $bookingData['items'] = $data['items'];
        } else {
            $bookingData['booking_date'] = $data['booking_date'];
            $bookingData['hours'] = $data['hours'];
        }

        $booking = $this->bookingService->create($bookingData);

        ActivityLog::record('booking.create', 'Membuat pesanan '.$booking->code.' ('.rupiah($booking->total).')');

        return redirect()->route('member.bookings.show', $booking)
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    public function show(Request $request, Booking $booking)
    {
        $this->authorizeBooking($request, $booking);

        if ($booking->isExpired()) {
            $this->bookingService->cancel($booking);
            $booking->refresh();
        }

        $booking->load(['field', 'addons', 'voucher', 'slots']);

        if ($booking->status === 'paid') {
            return redirect()->route('member.bookings.receipt', $booking);
        }

        return view('member.bookings.payment', compact('booking'));
    }

    public function payQris(Request $request, Booking $booking)
    {
        $this->authorizeBooking($request, $booking);

        if ($booking->isExpired()) {
            $this->bookingService->cancel($booking);

            return back()->with('error', 'Waktu pembayaran habis. Pesanan dibatalkan dan slot dilepas.');
        }

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Pesanan ini tidak dapat dibayar.');
        }

        $this->bookingService->markPaid($booking, 'qris');

        ActivityLog::record('payment.qris', 'Pembayaran QRIS lunas untuk '.$booking->code.' ('.rupiah($booking->total).')');

        return redirect()->route('member.bookings.receipt', $booking)
            ->with('success', 'Pembayaran QRIS berhasil dikonfirmasi. Pesanan lunas!');
    }

    public function payCash(Request $request, Booking $booking)
    {
        $this->authorizeBooking($request, $booking);

        if ($booking->isExpired()) {
            $this->bookingService->cancel($booking);

            return back()->with('error', 'Waktu pembayaran habis. Pesanan dibatalkan dan slot dilepas.');
        }

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Pesanan ini tidak dapat diubah.');
        }

        $booking->update(['payment_method' => 'cash']);

        ActivityLog::record('payment.cash', 'Memilih pembayaran tunai untuk '.$booking->code.' ('.rupiah($booking->total).')');

        return redirect()->route('member.bookings.receipt', $booking)
            ->with('success', 'Pesanan dikonfirmasi dengan pembayaran tunai. Silakan lakukan pembayaran di lokasi dan tunggu konfirmasi Admin.');
    }

    public function receipt(Request $request, Booking $booking)
    {
        $this->authorizeBooking($request, $booking);

        abort_unless($booking->status === 'paid' || ($booking->status === 'pending' && $booking->payment_method === 'cash'), 404);

        $booking->load(['field', 'addons', 'voucher', 'payer']);

        return view('member.bookings.receipt', compact('booking'));
    }

    public function cancel(Request $request, Booking $booking)
    {
        $this->authorizeBooking($request, $booking);

        if ($booking->status === 'cancelled') {
            return back()->with('error', 'Pesanan sudah dibatalkan.');
        }

        if (! $booking->canCancel()) {
            $hours = (int) Setting::get('cancel_hours', 24);
            return back()->with('error', 'Pembatalan hanya bisa dilakukan paling lambat '.$hours.' jam sebelum jam main.');
        }

        $this->bookingService->cancel($booking);

        ActivityLog::record('booking.cancel', 'Membatalkan pesanan '.$booking->code);

        return redirect()->route('member.bookings.index')->with('success', 'Pesanan '.$booking->code.' dibatalkan.');
    }

    public function reschedule(Request $request, Booking $booking)
    {
        $this->authorizeBooking($request, $booking);

        if (! $booking->canReschedule()) {
            $hours = (int) Setting::get('reschedule_hours', 24);
            return redirect()->route('member.bookings.index')->with('error', 'Jadwal hanya bisa diubah paling lambat '.$hours.' jam sebelum jam main.');
        }

        $fields = collect([$booking->field]);

        $week = $this->weekSchedule->context($request, $fields, [
            'field' => $booking->field,
            'date' => $request->filled('date')
                ? safe_date($request->query('date'))
                : $booking->booking_date->copy(),
            'excludeBookingId' => $booking->id,
        ]);

        $date = $week['date'];
        $days = $week['days'];
        $weekSlots = $week['weekSlots'];
        $weekStart = $week['weekStart'];
        $weekOffset = $week['weekOffset'];
        $maxWeek = $week['maxWeek'];

        return view('member.bookings.reschedule', compact(
            'booking', 'fields', 'date', 'days', 'weekSlots', 'weekStart', 'weekOffset', 'maxWeek'
        ));
    }

    public function updateReschedule(Request $request, Booking $booking)
    {
        $this->authorizeBooking($request, $booking);

        if (! $booking->canReschedule()) {
            $hours = (int) Setting::get('reschedule_hours', 24);
            return redirect()->route('member.bookings.index')->with('error', 'Jadwal hanya bisa diubah paling lambat '.$hours.' jam sebelum jam main.');
        }

        $data = $request->validate([
            'booking_date' => ['required', 'date'],
            'hours' => ['required', 'array', 'min:1'],
            'hours.*' => ['integer', 'between:0,23'],
        ]);

        $this->bookingService->reschedule($booking, Carbon::parse($data['booking_date'])->startOfDay(), $data['hours']);

        ActivityLog::record('booking.reschedule', 'Mengubah jadwal pesanan '.$booking->code);

        return redirect()->route('member.bookings.show', $booking)
            ->with('success', 'Jadwal pesanan berhasil diubah.');
    }

    private function authorizeBooking(Request $request, Booking $booking): void
    {
        abort_unless($request->user()->isAdmin() || $booking->user_id === $request->user()->id, 403);
    }
}

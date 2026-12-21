<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Addon;
use App\Models\Field;
use App\Services\BookingService;
use App\Services\WeekScheduleService;
use Illuminate\Http\Request;

class DirectOrderController extends Controller
{
    public function __construct(
        private BookingService $bookingService,
        private WeekScheduleService $weekSchedule
    ) {}

    public function create(Request $request)
    {
        $fields = Field::where('is_active', true)->orderBy('code')->get();

        if ($fields->isEmpty()) {
            return redirect()->route('admin.dashboard')->with('error', 'Belum ada lapangan aktif.');
        }

        $week = $this->weekSchedule->context($request, $fields);

        $field = $week['field'];
        $date = $week['date'];
        $days = $week['days'];
        $weekSlots = $week['weekSlots'];
        $weekStart = $week['weekStart'];
        $weekOffset = $week['weekOffset'];
        $maxWeek = $week['maxWeek'];

        $addons = Addon::where('is_active', true)->get();

        return view('admin.direct-order', compact(
            'fields', 'field', 'date', 'days', 'weekSlots', 'weekStart',
            'weekOffset', 'maxWeek', 'addons'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'field_id' => ['required', 'exists:fields,id'],
            'booking_date' => ['required', 'date'],
            'hours' => ['required', 'array', 'min:1'],
            'hours.*' => ['integer', 'between:0,23'],
            'addons' => ['nullable', 'array'],
            'addons.*' => ['integer', 'min:0', 'max:20'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $booking = $this->bookingService->create([
            'field_id' => $data['field_id'],
            'booking_date' => $data['booking_date'],
            'hours' => $data['hours'],
            'addons' => $data['addons'] ?? [],
            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'] ?? null,
            'payment_method' => 'cash',
            'is_direct' => true,
            'paid_by' => $request->user()->id,
            'notes' => $data['notes'] ?? null,
        ]);

        ActivityLog::record('booking.direct', 'Mencatat pesanan langsung '.$booking->code.' ('.rupiah($booking->total).')');

        return redirect()->route('admin.orders.index')->with('success', 'Pesanan langsung '.$booking->code.' dicatat sebagai lunas (tunai).');
    }
}

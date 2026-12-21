<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\Field;
use App\Models\Tariff;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$from, $to] = $this->range($request);
        $data = $this->build($from, $to);

        return view('admin.report', array_merge($data, [
            'from' => $from,
            'to' => $to,
            'fields' => Field::orderBy('code')->get(),
            'tariffs' => Tariff::all(),
        ]));
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        [$from, $to] = $this->range($request);
        $data = $this->build($from, $to);
        $filename = 'laporan-pendapatan-admin-'.$from->format('Ymd').'-'.$to->format('Ymd').'.xls';

        return response()->streamDownload(function () use ($data, $from, $to) {
            echo view('admin.report-excel', array_merge($data, compact('from', 'to')))->render();
        }, $filename, ['Content-Type' => 'application/vnd.ms-excel']);
    }

    public function exportPdf(Request $request)
    {
        [$from, $to] = $this->range($request);
        $data = $this->build($from, $to);
        $filename = 'laporan-pendapatan-admin-'.$from->format('Ymd').'-'.$to->format('Ymd').'.pdf';

        $pdf = Pdf::loadView('admin.report-pdf', array_merge($data, [
            'from' => $from,
            'to' => $to,
        ]));

        return $pdf->download($filename);
    }

    private function range(Request $request): array
    {
        $from = $request->filled('from')
            ? Carbon::parse($request->query('from'))->startOfDay()
            : Carbon::today()->startOfMonth();

        $to = $request->filled('to')
            ? Carbon::parse($request->query('to'))->startOfDay()
            : Carbon::today();

        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }

        return [$from, $to];
    }

    private function build(Carbon $from, Carbon $to): array
    {
        $paidBase = Booking::where('status', 'paid')->whereBetween('booking_date', [$from, $to]);
        $allBase = Booking::whereBetween('booking_date', [$from, $to]);

        $revenue = (clone $paidBase)->sum('total');
        $fieldRevenue = (clone $paidBase)->sum('subtotal_field');
        $addonsRevenue = (clone $paidBase)->sum('subtotal_addons');
        $totalDiscount = (clone $paidBase)->sum('discount');
        $count = (clone $paidBase)->count();
        
        $totalHours = BookingSlot::query()
            ->whereHas('booking', fn ($q) => $q->where('status', 'paid')->whereBetween('booking_date', [$from, $to]))
            ->count();

        $summary = [
            'revenue' => $revenue,
            'field_revenue' => $fieldRevenue,
            'addons_revenue' => $addonsRevenue,
            'discount' => $totalDiscount,
            'count' => $count,
            'hours' => $totalHours,
            'avg' => $count > 0 ? (int) round($revenue / $count) : 0,
        ];

        $statusBreakdown = [
            'paid' => (clone $allBase)->where('status', 'paid')->count(),
            'paid_val' => (clone $allBase)->where('status', 'paid')->sum('total'),
            'pending' => (clone $allBase)->where('status', 'pending')->count(),
            'pending_val' => (clone $allBase)->where('status', 'pending')->sum('total'),
            'cancelled' => (clone $allBase)->where('status', 'cancelled')->count(),
            'cancelled_val' => (clone $allBase)->where('status', 'cancelled')->sum('total'),
        ];

        $methodSplit = (clone $paidBase)
            ->selectRaw('payment_method, COUNT(*) as total, SUM(total) as revenue')
            ->groupBy('payment_method')
            ->get()
            ->keyBy('payment_method');

        $qris = $methodSplit->get('qris');
        $cash = $methodSplit->get('cash');
        $method = [
            'qris' => ['count' => $qris->total ?? 0, 'revenue' => $qris->revenue ?? 0],
            'cash' => ['count' => $cash->total ?? 0, 'revenue' => $cash->revenue ?? 0],
        ];

        $peakHours = BookingSlot::query()
            ->whereHas('booking', fn ($q) => $q->where('status', 'paid')->whereBetween('booking_date', [$from, $to]))
            ->selectRaw('hour, COUNT(*) as total, SUM(price) as revenue')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        $daily = (clone $paidBase)
            ->selectRaw('booking_date, SUM(total) as revenue, COUNT(*) as total, SUM(CASE WHEN payment_method = "qris" THEN total ELSE 0 END) as qris_revenue, SUM(CASE WHEN payment_method = "cash" THEN total ELSE 0 END) as cash_revenue')
            ->groupBy('booking_date')
            ->orderBy('booking_date')
            ->get();

        $byField = (clone $paidBase)
            ->selectRaw('field_id, COUNT(*) as total, SUM(subtotal_field) as revenue')
            ->groupBy('field_id')
            ->with('field')
            ->get();

        $addonsSummary = \App\Models\BookingAddon::query()
            ->whereHas('booking', fn ($q) => $q->where('status', 'paid')->whereBetween('booking_date', [$from, $to]))
            ->selectRaw('addon_id, SUM(qty) as total_qty, SUM(price * qty) as total_revenue')
            ->groupBy('addon_id')
            ->with('addon')
            ->get();

        $vouchersSummary = (clone $paidBase)
            ->whereNotNull('voucher_id')
            ->selectRaw('voucher_id, COUNT(*) as usage_count, SUM(discount) as total_discount')
            ->groupBy('voucher_id')
            ->with('voucher')
            ->get();

        $bookings = (clone $paidBase)->with(['field', 'user', 'addons', 'voucher'])->latest('booking_date')->latest('start_hour')->get();

        $maxDaily = $daily->max('revenue') ?: 1;
        $maxPeak = $peakHours->max('total') ?: 1;

        return compact('summary', 'statusBreakdown', 'method', 'peakHours', 'daily', 'byField', 'addonsSummary', 'vouchersSummary', 'bookings', 'maxDaily', 'maxPeak');
    }
}

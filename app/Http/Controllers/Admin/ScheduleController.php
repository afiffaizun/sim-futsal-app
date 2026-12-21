<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\BookingSlot;
use App\Models\Field;
use App\Models\SlotBlock;
use App\Services\WeekScheduleService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function __construct(private WeekScheduleService $weekSchedule) {}

    public function index(Request $request)
    {
        $fields = Field::orderBy('code')->get();
        $week = $this->weekSchedule->context($request, $fields);

        $field = $week['field'];
        $date = $week['date'];
        $days = $week['days'];
        $weekSlots = $week['weekSlots'];
        $weekStart = $week['weekStart'];
        $weekOffset = $week['weekOffset'];
        $maxWeek = $week['maxWeek'];

        $weekStart = $week['weekStart'];
        $weekEnd = $weekStart->copy()->addDays(6);

        $blocks = SlotBlock::whereBetween('date', [$weekStart, $weekEnd])->get();

        return view('admin.schedule', compact(
            'fields', 'field', 'date', 'days', 'weekSlots', 'weekStart',
            'weekOffset', 'maxWeek', 'blocks'
        ));
    }

    public function storeBlock(Request $request)
    {
        $data = $request->validate([
            'field_id' => ['required', 'exists:fields,id'],
            'date' => ['required', 'date'],
            'hours' => ['required', 'array', 'min:1'],
            'hours.*' => ['integer', 'between:0,23'],
            'reason' => ['required', 'string', 'max:150'],
        ]);

        $date = Carbon::parse($data['date'])->startOfDay();
        $blocked = 0;

        foreach ($data['hours'] as $hour) {
            $occupied = BookingSlot::where('field_id', $data['field_id'])
                ->whereDate('date', $date)
                ->where('hour', $hour)
                ->whereHas('booking', fn ($q) => $q->whereIn('status', ['paid', 'pending']))
                ->exists();

            if ($occupied) {
                continue;
            }

            SlotBlock::updateOrCreate(
                ['field_id' => $data['field_id'], 'date' => $date, 'hour' => $hour],
                ['reason' => $data['reason'], 'created_by' => $request->user()->id]
            );
            $blocked++;
        }

        ActivityLog::record('schedule.block', 'Memblokir '.$blocked.' slot pada '.tanggal_id($date).' ('.$data['reason'].')');

        return redirect()->route('admin.schedule', [
            'date' => $data['date'],
            'field_id' => $data['field_id'],
        ])->with('success', $blocked.' slot berhasil diblokir.');
    }

    public function destroyBlock(SlotBlock $block)
    {
        $block->delete();
        ActivityLog::record('schedule.unblock', 'Membuka blokir slot '.tanggal_id($block->date).' jam '.jam_id($block->hour));

        return back()->with('success', 'Blokir slot dibuka.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Faq;
use App\Models\Field;
use App\Models\Review;
use App\Models\Setting;
use App\Models\Tariff;
use App\Models\User;
use App\Services\ScheduleService;
use App\Services\WeekScheduleService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request, ScheduleService $schedule, WeekScheduleService $weekSchedule)
    {
        $schedule->releaseExpired();

        $fields = Field::orderBy('code')->get();
        $week = $weekSchedule->context($request, $fields);

        $field = $week['field'];
        $date = $week['date'];
        $days = $week['days'];
        $weekSlots = $week['weekSlots'];
        $weekStart = $week['weekStart'];
        $weekOffset = $week['weekOffset'];
        $maxWeek = $week['maxWeek'];

        $fieldSlots = [];
        foreach ($fields as $item) {
            $fieldSlots[$item->id] = $schedule->slotsFor($item, $date);
        }

        $announcements = Announcement::where('is_active', true)->latest()->get();
        $faqs = Faq::latest()->get();
        $reviews = Review::where('is_visible', true)->with('user')->latest()->take(6)->get();

        $ratingAvg = Review::where('is_visible', true)->avg('rating');
        $ratingCount = Review::where('is_visible', true)->count();
        $memberCount = User::where('role', 'member')->count();

        $tariffs = Tariff::all()->keyBy(fn ($t) => $t->day_type.'-'.$t->time_type);

        $settings = Setting::allValues();

        return view('public.home', compact(
            'fields', 'field', 'date', 'fieldSlots', 'weekSlots', 'days',
            'weekStart', 'weekOffset', 'maxWeek', 'announcements', 'faqs',
            'reviews', 'ratingAvg', 'ratingCount', 'memberCount', 'tariffs', 'settings'
        ));
    }
}

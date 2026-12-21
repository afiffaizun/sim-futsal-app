<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function hours()
    {
        return view('owner.hours', [
            'openHour' => (int) Setting::get('open_hour', 8),
            'closeHour' => (int) Setting::get('close_hour', 23),
            'brand' => Setting::get('brand', 'Telaga Futsal 1'),
        ]);
    }

    public function updateHours(Request $request)
    {
        $data = $request->validate([
            'brand' => ['required', 'string', 'max:80'],
            'open_hour' => ['required', 'integer', 'between:0,22'],
            'close_hour' => ['required', 'integer', 'between:1,23'],
        ]);

        if ($data['close_hour'] <= $data['open_hour']) {
            return back()->withErrors(['close_hour' => 'Jam tutup harus lebih besar dari jam buka.'])->withInput();
        }

        Setting::set('brand', $data['brand']);
        Setting::set('open_hour', $data['open_hour']);
        Setting::set('close_hour', $data['close_hour']);

        ActivityLog::record('settings.hours.update', 'Mengubah jam operasional & nama venue.');

        return back()->with('success', 'Jam operasional berhasil disimpan.');
    }

    public function policy()
    {
        return view('owner.policy', [
            'cancelHours' => (int) Setting::get('cancel_hours', 24),
            'rescheduleHours' => (int) Setting::get('reschedule_hours', 24),
        ]);
    }

    public function updatePolicy(Request $request)
    {
        $data = $request->validate([
            'cancel_hours' => ['required', 'integer', 'min:0', 'max:168'],
            'reschedule_hours' => ['required', 'integer', 'min:0', 'max:168'],
        ]);

        Setting::set('cancel_hours', $data['cancel_hours']);
        Setting::set('reschedule_hours', $data['reschedule_hours']);

        ActivityLog::record('settings.policy.update', 'Mengubah kebijakan pemesanan.');

        return back()->with('success', 'Kebijakan pemesanan berhasil disimpan.');
    }
}

<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Tariff;
use Illuminate\Http\Request;

class TariffController extends Controller
{
    public function index()
    {
        $tariffs = Tariff::orderBy('id')->get()
            ->keyBy(fn ($t) => $t->day_type.'_'.$t->time_type);

        return view('owner.tariffs', compact('tariffs'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'prices' => ['required', 'array'],
            'prices.*' => ['required', 'integer', 'min:0', 'max:10000000'],
        ]);

        foreach ($data['prices'] as $id => $price) {
            Tariff::where('id', $id)->update(['price' => $price]);
        }

        ActivityLog::record('tariff.update', 'Mengubah tarif sewa lapangan');

        return back()->with('success', 'Tarif sewa berhasil diperbarui.');
    }
}

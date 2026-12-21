<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Addon;
use Illuminate\Http\Request;

class AddonController extends Controller
{
    public function index()
    {
        return view('admin.addons', ['addons' => Addon::orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0'],
        ]);

        Addon::create($data + ['is_active' => true]);
        ActivityLog::record('addon.create', 'Menambah layanan tambahan '.$data['name']);

        return back()->with('success', 'Layanan tambahan ditambahkan.');
    }

    public function update(Request $request, Addon $addon)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0'],
        ]);

        $addon->update($data);
        ActivityLog::record('addon.update', 'Mengubah layanan tambahan '.$addon->name);

        return back()->with('success', 'Layanan tambahan diperbarui.');
    }

    public function toggle(Addon $addon)
    {
        $addon->update(['is_active' => ! $addon->is_active]);
        ActivityLog::record('addon.toggle', ($addon->is_active ? 'Mengaktifkan' : 'Menonaktifkan').' layanan '.$addon->name);

        return back()->with('success', 'Status layanan diperbarui.');
    }

    public function destroy(Addon $addon)
    {
        $name = $addon->name;
        $addon->delete();
        ActivityLog::record('addon.destroy', 'Menghapus layanan tambahan '.$name);

        return back()->with('success', 'Layanan tambahan dihapus.');
    }
}

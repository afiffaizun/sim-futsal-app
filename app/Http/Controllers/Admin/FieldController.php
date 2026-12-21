<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Field;
use Illuminate\Http\Request;

class FieldController extends Controller
{
    public function index()
    {
        $fields = Field::orderBy('code')->get();

        $stats = [];
        foreach ($fields as $field) {
            $stats[$field->id] = [
                'bookings' => Booking::where('field_id', $field->id)->where('status', '!=', 'cancelled')->count(),
                'revenue' => Booking::where('field_id', $field->id)->where('status', 'paid')->sum('total'),
            ];
        }

        return view('admin.fields', compact('fields', 'stats'));
    }

    public function update(Request $request, Field $field)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $field->update($data);

        ActivityLog::record('field.update', 'Memperbarui data '.$field->name);

        return back()->with('success', 'Data lapangan diperbarui.');
    }

    public function toggle(Field $field)
    {
        $field->update(['is_active' => ! $field->is_active]);

        ActivityLog::record(
            'field.toggle',
            ($field->is_active ? 'Mengaktifkan' : 'Menonaktifkan').' '.$field->name
        );

        return back()->with('success', $field->name.' sekarang '.($field->is_active ? 'aktif' : 'nonaktif').'.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:4', 'unique:fields,code'],
            'name' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $data['code'] = strtoupper($data['code']);

        Field::create($data + ['is_active' => true]);

        ActivityLog::record('field.create', 'Menambah lapangan baru '.$data['name']);

        return back()->with('success', 'Lapangan baru berhasil ditambahkan.');
    }

    public function destroy(Field $field)
    {
        $name = $field->name;
        $field->delete();

        ActivityLog::record('field.destroy', 'Menghapus lapangan '.$name);

        return back()->with('success', 'Lapangan berhasil dihapus.');
    }
}

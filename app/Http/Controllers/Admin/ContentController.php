<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Field;
use App\Models\Setting;
use App\Services\ImageService;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function __construct(private ImageService $images) {}

    public function index()
    {
        return view('admin.content', [
            'fields' => Field::orderBy('code')->get(),
            'content' => Setting::allValues(),
        ]);
    }

    public function updateText(Request $request)
    {
        $data = $request->validate([
            'hero_title' => ['required', 'string', 'max:100'],
            'hero_highlight' => ['required', 'string', 'max:60'],
            'hero_description' => ['required', 'string', 'max:600'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:120'],
        ]);

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        ActivityLog::record('content.update', 'Memperbarui teks halaman depan');

        return back()->with('success', 'Konten halaman depan berhasil disimpan.');
    }

    public function uploadHomepage(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $old = Setting::get('homepage_image');
        if ($old) {
            $this->images->delete($old);
        }

        $path = $this->images->store($request->file('image'), 'homepage');
        Setting::set('homepage_image', $path);

        ActivityLog::record('content.image', 'Mengganti gambar halaman depan');

        return back()->with('success', 'Gambar halaman depan diperbarui.');
    }

    public function deleteHomepage()
    {
        $old = Setting::get('homepage_image');
        $this->images->delete($old);
        Setting::set('homepage_image', '');

        ActivityLog::record('content.image', 'Menghapus gambar halaman depan');

        return back()->with('success', 'Gambar halaman depan dikembalikan ke bawaan.');
    }

    public function updateLogo(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $old = Setting::get('logo');
        if ($old) {
            $this->images->delete($old);
        }

        $path = $this->images->store($request->file('image'), 'logo');
        Setting::set('logo', $path);

        ActivityLog::record('content.image', 'Mengganti logo website');

        return back()->with('success', 'Logo berhasil diperbarui.');
    }

    public function deleteLogo()
    {
        $old = Setting::get('logo');
        if ($old) {
            $this->images->delete($old);
        }
        Setting::set('logo', '');

        ActivityLog::record('content.image', 'Logo website dikembalikan ke bawaan.');

        return back()->with('success', 'Logo dikembalikan ke bawaan.');
    }

    public function uploadField(Request $request, Field $field)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        if ($field->image) {
            $this->images->delete($field->image);
        }

        $path = $this->images->store($request->file('image'), 'fields');
        $field->update(['image' => $path]);

        ActivityLog::record('content.image', 'Mengganti foto '.$field->name);

        return back()->with('success', 'Foto '.$field->name.' diperbarui.');
    }

    public function deleteField(Field $field)
    {
        if ($field->image) {
            $this->images->delete($field->image);
            $field->update(['image' => null]);
            ActivityLog::record('content.image', 'Menghapus foto '.$field->name);
        }

        return back()->with('success', 'Foto '.$field->name.' dikembalikan ke bawaan.');
    }

    public function uploadQris(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $old = Setting::get('qris_image');
        if ($old) {
            $this->images->delete($old);
        }

        $path = $this->images->store($request->file('image'), 'qris');
        Setting::set('qris_image', $path);

        ActivityLog::record('content.image', 'Mengganti gambar QRIS pembayaran');

        return back()->with('success', 'Gambar QRIS berhasil diperbarui.');
    }

    public function deleteQris()
    {
        $old = Setting::get('qris_image');
        if ($old) {
            $this->images->delete($old);
        }
        Setting::set('qris_image', '');

        ActivityLog::record('content.image', 'Gambar QRIS dikembalikan ke default.');

        return back()->with('success', 'Gambar QRIS dihapus.');
    }
}

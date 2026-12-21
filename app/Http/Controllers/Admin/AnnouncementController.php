<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        return view('admin.announcements', ['announcements' => Announcement::latest()->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        Announcement::create($data + ['is_active' => true]);
        ActivityLog::record('announcement.create', 'Menambah pengumuman '.$data['title']);

        return back()->with('success', 'Pengumuman ditambahkan.');
    }

    public function toggle(Announcement $announcement)
    {
        $announcement->update(['is_active' => ! $announcement->is_active]);
        ActivityLog::record('announcement.toggle', ($announcement->is_active ? 'Menampilkan' : 'Menyembunyikan').' pengumuman '.$announcement->title);

        return back()->with('success', 'Status pengumuman diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        $title = $announcement->title;
        $announcement->delete();
        ActivityLog::record('announcement.delete', 'Menghapus pengumuman '.$title);

        return back()->with('success', 'Pengumuman dihapus.');
    }
}

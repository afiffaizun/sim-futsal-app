<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        return view('admin.faqs', ['faqs' => Faq::latest()->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:200'],
            'answer' => ['required', 'string', 'max:1500'],
        ]);

        Faq::create($data);
        ActivityLog::record('faq.create', 'Menambah FAQ');

        return back()->with('success', 'FAQ ditambahkan.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();
        ActivityLog::record('faq.delete', 'Menghapus FAQ');

        return back()->with('success', 'FAQ dihapus.');
    }
}

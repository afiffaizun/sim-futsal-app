<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'member')->withCount('bookings');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            });
        }

        $members = $query->latest()->paginate(12)->withQueryString();

        $spend = [];
        foreach ($members as $member) {
            $spend[$member->id] = Booking::where('user_id', $member->id)->where('status', 'paid')->sum('total');
        }

        $totalMembers = User::where('role', 'member')->count();

        return view('admin.members', compact('members', 'spend', 'totalMembers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'role' => 'member',
            'points' => 0,
        ]);

        ActivityLog::record('member.create', 'Menambah member baru '.$data['name']);

        return back()->with('success', 'Member baru berhasil ditambahkan.');
    }

    public function update(Request $request, User $member)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$member->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $member->update($updateData);

        ActivityLog::record('member.update', 'Memperbarui data member '.$member->name);

        return back()->with('success', 'Data member diperbarui.');
    }

    public function destroy(User $member)
    {
        $name = $member->name;
        $member->delete();

        ActivityLog::record('member.destroy', 'Menghapus member '.$name);

        return back()->with('success', 'Member berhasil dihapus.');
    }
}

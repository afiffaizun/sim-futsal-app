<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Models\UserVoucher;
use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::orderBy('code')->get();
        $members = User::where('role', 'member')->orderBy('name')->get();
        $userVouchers = UserVoucher::with(['user', 'booking'])->latest()->get();

        return view('admin.vouchers', [
            'vouchers' => $vouchers,
            'members' => $members,
            'userVouchers' => $userVouchers,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:vouchers,code'],
            'discount' => ['required', 'integer', 'min:0'],
        ]);

        Voucher::create([
            'code' => strtoupper($data['code']),
            'discount' => $data['discount'],
            'is_active' => true,
        ]);

        ActivityLog::record('voucher.create', 'Menambah voucher '.strtoupper($data['code']));

        return back()->with('success', 'Voucher ditambahkan.');
    }

    public function sendVoucher(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'code' => ['required', 'string', 'max:30'],
            'discount' => ['required', 'integer', 'min:0'],
        ]);

        $user = User::where('role', 'member')->findOrFail($data['user_id']);

        if (! $user->isEligibleForVoucher()) {
            return back()->with('error', 'Member ini belum memenuhi syarat (minimal 10 jam main / 100 poin).');
        }

        $code = strtoupper(trim($data['code']));
        $discount = (int) $data['discount'];

        UserVoucher::create([
            'user_id' => $user->id,
            'code' => $code,
            'discount' => $discount,
            'is_used' => false,
        ]);

        if ($user->points >= 100) {
            $user->decrement('points', 100);
        } else {
            $user->update(['points' => 0]);
        }

        ActivityLog::record('voucher.send', 'Mengirim voucher '.$code.' ('.rupiah($discount).') ke member '.$user->name);

        return back()->with('success', 'Voucher berhasil ditambahkan ke akun member '.$user->name.'.');
    }

    public function update(Request $request, Voucher $voucher)
    {
        $data = $request->validate([
            'discount' => ['required', 'integer', 'min:0'],
        ]);

        $voucher->update($data);
        ActivityLog::record('voucher.update', 'Mengubah nominal voucher '.$voucher->code);

        return back()->with('success', 'Voucher diperbarui.');
    }

    public function toggle(Voucher $voucher)
    {
        $voucher->update(['is_active' => ! $voucher->is_active]);
        ActivityLog::record('voucher.toggle', ($voucher->is_active ? 'Mengaktifkan' : 'Menonaktifkan').' voucher '.$voucher->code);

        return back()->with('success', 'Status voucher diperbarui.');
    }

    public function destroy(Voucher $voucher)
    {
        $code = $voucher->code;
        $voucher->delete();
        ActivityLog::record('voucher.delete', 'Menghapus voucher '.$code);

        return back()->with('success', 'Voucher dihapus.');
    }

    public function destroyAssigned(UserVoucher $userVoucher)
    {
        $code = $userVoucher->code;
        $userName = $userVoucher->user?->name ?? 'Member';
        $userVoucher->delete();
        ActivityLog::record('voucher.assigned.delete', 'Menghapus voucher member '.$code.' untuk '.$userName);

        return back()->with('success', 'Voucher member dihapus.');
    }
}

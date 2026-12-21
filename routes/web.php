<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Member;
use App\Http\Controllers\Owner;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Member area
|--------------------------------------------------------------------------
*/
Route::prefix('member')->name('member.')->middleware(['auth', 'role:member'])->group(function () {
    Route::get('/dashboard', [Member\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/bookings', [Member\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/booking', [Member\BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [Member\BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [Member\BookingController::class, 'show'])->name('bookings.show');
    Route::get('/bookings/{booking}/kuitansi', [Member\BookingController::class, 'receipt'])->name('bookings.receipt');
    Route::post('/bookings/{booking}/qris', [Member\BookingController::class, 'payQris'])->name('bookings.qris');
    Route::post('/bookings/{booking}/tunai', [Member\BookingController::class, 'payCash'])->name('bookings.cash');
    Route::post('/bookings/{booking}/batal', [Member\BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/bookings/{booking}/jadwal-ulang', [Member\BookingController::class, 'reschedule'])->name('bookings.reschedule');
    Route::post('/bookings/{booking}/jadwal-ulang', [Member\BookingController::class, 'updateReschedule'])->name('bookings.reschedule.update');

    Route::get('/voucher', [Member\VoucherController::class, 'index'])->name('vouchers.index');
    Route::get('/ulasan', [Member\ReviewController::class, 'index'])->name('reviews.index');
    Route::post('/ulasan', [Member\ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/profil', [Member\ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profil', [Member\ProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Admin area
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/jadwal', [Admin\ScheduleController::class, 'index'])->name('schedule');
    Route::post('/jadwal/blokir', [Admin\ScheduleController::class, 'storeBlock'])->name('schedule.block');
    Route::delete('/jadwal/blokir/{block}', [Admin\ScheduleController::class, 'destroyBlock'])->name('schedule.unblock');

    Route::get('/konten', [Admin\ContentController::class, 'index'])->name('content');
    Route::post('/konten/teks', [Admin\ContentController::class, 'updateText'])->name('content.text');
    Route::post('/konten/gambar-beranda', [Admin\ContentController::class, 'uploadHomepage'])->name('content.homepage');
    Route::delete('/konten/gambar-beranda', [Admin\ContentController::class, 'deleteHomepage'])->name('content.homepage.delete');
    Route::post('/konten/logo', [Admin\ContentController::class, 'updateLogo'])->name('content.logo');
    Route::delete('/konten/logo', [Admin\ContentController::class, 'deleteLogo'])->name('content.logo.delete');
    Route::post('/konten/qris', [Admin\ContentController::class, 'uploadQris'])->name('content.qris');
    Route::delete('/konten/qris', [Admin\ContentController::class, 'deleteQris'])->name('content.qris.delete');

    Route::post('/konten/gambar-lapangan/{field}', [Admin\ContentController::class, 'uploadField'])->name('content.field');
    Route::delete('/konten/gambar-lapangan/{field}', [Admin\ContentController::class, 'deleteField'])->name('content.field.delete');

    Route::get('/pesanan-langsung', [Admin\DirectOrderController::class, 'create'])->name('direct-order');
    Route::post('/pesanan-langsung', [Admin\DirectOrderController::class, 'store'])->name('direct-order.store');

    Route::get('/pesanan', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{booking}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::get('/pesanan/{booking}/kuitansi', [Admin\OrderController::class, 'receipt'])->name('orders.receipt');
    Route::post('/pesanan/{booking}/tunai', [Admin\OrderController::class, 'markCashPaid'])->name('orders.cash');
    Route::post('/pesanan/{booking}/batal', [Admin\OrderController::class, 'cancel'])->name('orders.cancel');

    Route::get('/layanan', [Admin\AddonController::class, 'index'])->name('addons');
    Route::post('/layanan', [Admin\AddonController::class, 'store'])->name('addons.store');
    Route::post('/layanan/{addon}', [Admin\AddonController::class, 'update'])->name('addons.update');
    Route::post('/layanan/{addon}/status', [Admin\AddonController::class, 'toggle'])->name('addons.toggle');
    Route::delete('/layanan/{addon}', [Admin\AddonController::class, 'destroy'])->name('addons.destroy');

    Route::get('/lapangan', [Admin\FieldController::class, 'index'])->name('fields');
    Route::post('/lapangan', [Admin\FieldController::class, 'store'])->name('fields.store');
    Route::post('/lapangan/{field}', [Admin\FieldController::class, 'update'])->name('fields.update');
    Route::post('/lapangan/{field}/status', [Admin\FieldController::class, 'toggle'])->name('fields.toggle');
    Route::delete('/lapangan/{field}', [Admin\FieldController::class, 'destroy'])->name('fields.destroy');

    Route::get('/member', [Admin\MemberController::class, 'index'])->name('members');
    Route::post('/member', [Admin\MemberController::class, 'store'])->name('members.store');
    Route::post('/member/{member}', [Admin\MemberController::class, 'update'])->name('members.update');
    Route::delete('/member/{member}', [Admin\MemberController::class, 'destroy'])->name('members.destroy');

    Route::get('/voucher', [Admin\VoucherController::class, 'index'])->name('vouchers');
    Route::post('/voucher', [Admin\VoucherController::class, 'store'])->name('vouchers.store');
    Route::post('/voucher/kirim', [Admin\VoucherController::class, 'sendVoucher'])->name('vouchers.send');
    Route::post('/voucher/{voucher}', [Admin\VoucherController::class, 'update'])->name('vouchers.update');
    Route::post('/voucher/{voucher}/status', [Admin\VoucherController::class, 'toggle'])->name('vouchers.toggle');
    Route::delete('/voucher/{voucher}', [Admin\VoucherController::class, 'destroy'])->name('vouchers.destroy');
    Route::delete('/voucher/member/{userVoucher}', [Admin\VoucherController::class, 'destroyAssigned'])->name('vouchers.assigned.destroy');

    Route::get('/pengumuman', [Admin\AnnouncementController::class, 'index'])->name('announcements');
    Route::post('/pengumuman', [Admin\AnnouncementController::class, 'store'])->name('announcements.store');
    Route::post('/pengumuman/{announcement}/status', [Admin\AnnouncementController::class, 'toggle'])->name('announcements.toggle');
    Route::delete('/pengumuman/{announcement}', [Admin\AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    Route::get('/faq', [Admin\FaqController::class, 'index'])->name('faqs');
    Route::post('/faq', [Admin\FaqController::class, 'store'])->name('faqs.store');
    Route::delete('/faq/{faq}', [Admin\FaqController::class, 'destroy'])->name('faqs.destroy');

    Route::get('/log', [Admin\ActivityLogController::class, 'index'])->name('logs');
    Route::get('/laporan', [Admin\ReportController::class, 'index'])->name('report');
    Route::get('/laporan/excel', [Admin\ReportController::class, 'exportExcel'])->name('report.excel');
    Route::get('/laporan/pdf', [Admin\ReportController::class, 'exportPdf'])->name('report.pdf');
    Route::get('/laporan/ekspor', [Admin\ReportController::class, 'exportExcel'])->name('report.export');
});

/*
|--------------------------------------------------------------------------
| Owner area
|--------------------------------------------------------------------------
*/
Route::prefix('owner')->name('owner.')->middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/dashboard', [Owner\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/tarif', [Owner\TariffController::class, 'index'])->name('tariffs');
    Route::post('/tarif', [Owner\TariffController::class, 'update'])->name('tariffs.update');
    Route::get('/jam-operasional', [Owner\SettingController::class, 'hours'])->name('hours');
    Route::post('/jam-operasional', [Owner\SettingController::class, 'updateHours'])->name('hours.update');
    Route::get('/kebijakan-pemesanan', [Owner\SettingController::class, 'policy'])->name('policy');
    Route::post('/kebijakan-pemesanan', [Owner\SettingController::class, 'updatePolicy'])->name('policy.update');
    Route::get('/laporan', [Owner\ReportController::class, 'index'])->name('report');
    Route::get('/laporan/excel', [Owner\ReportController::class, 'exportExcel'])->name('report.excel');
    Route::get('/laporan/pdf', [Owner\ReportController::class, 'exportPdf'])->name('report.pdf');
    Route::get('/laporan/ekspor', [Owner\ReportController::class, 'exportExcel'])->name('report.export');
});

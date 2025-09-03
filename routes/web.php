<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TimeSlotController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/admin/login', [HomeController::class, 'AdminLogin'])->name('admin.login');
Route::get('/admin/register', [HomeController::class, 'AdminReg'])->name('admin.Register');
Route::get('/logout', [HomeController::class, 'log_out'])->name('log_out');

Route::get('/notifications/clear', function () {
    auth()->user()->unreadNotifications->markAsRead();
    return back();
})->name('notifications.clear');

Route::get('/notifications', function () {
    $notifications = auth()->user()->notifications()->paginate(8);
    return view('notifications.index', compact('notifications'));
})->name('notifications.index');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/booked-slots', [BookingController::class, 'getBookedSlots'])->name('booked.slots');
    Route::post('/booking/unavailable-slots', [BookingController::class, 'getUnavailableSlots'])
        ->name('booking.unavailableSlots');
});
Route::view('/offline', 'offline');

Route::middleware(['auth', 'verified', 'AdminMiddleware:admin'])->group(function () {
    Route::get('admin/dashboard', [DashboardController::class, 'admin_dashboard'])->name('admin');

    Route::get('admin/user/manage', [HomeController::class, 'manage'])->name('user.manage');
    Route::get('admin/user/create', [HomeController::class, 'create'])->name('user.create');
    Route::post('admin/user/store', [HomeController::class, 'store'])->name('user.store');
    Route::get('admin/user/edit/{id}', [HomeController::class, 'edit'])->name('user.edit');
    Route::put('admin/user/update/{id}', [HomeController::class, 'update'])->name('user.update');
    Route::get('admin/user/delete/{id}', [HomeController::class, 'destroy'])->name('user.delete');

    Route::get('admin/time-slots', [TimeSlotController::class, 'index'])->name('time-slots.index');
    Route::get('admin/time-slots/create', [TimeSlotController::class, 'create'])->name('time-slots.create');
    Route::post('admin/time-slots/store', [TimeSlotController::class, 'store'])->name('time-slots.store');
    Route::delete('admin/time-slots/{id}', [TimeSlotController::class, 'destroy'])->name('time-slots.destroy');

    Route::get('admin/booking/manage', [BookingController::class, 'manageBooking'])->name('booking.manage');
    Route::get('admin/booking/create', [BookingController::class, 'create'])->name('booking.create');
    Route::post('admin/booking/store', [BookingController::class, 'store'])->name('booking.store');
    Route::get('admin/booking/edit/{id}', [BookingController::class, 'editBooking'])->name('booking.edit');
    Route::put('admin/booking/update/{id}', [BookingController::class, 'updateBooking'])->name('booking.update');
    Route::get('admin/booking/delete/{id}', [BookingController::class, 'deleteBooking'])->name('booking.delete');
});

Route::middleware(['auth', 'verified', 'AdminMiddleware:user'])->group(function () {
    Route::get('user/dashboard', [DashboardController::class, 'user_dashboard'])->name('user');

    Route::get('user/propile', [ClientController::class, 'userPropile'])->name('user.propile');
    Route::put('user/propile/update', [ClientController::class, 'updatePropile'])->name('update.propile');

    Route::get('user/booking/list', [BookingController::class, 'listBooking'])->name('user.booking.list');
    Route::get('user/booking', [BookingController::class, 'userBooking'])->name('user.booking');
    Route::get('user/booking/create', [BookingController::class, 'createBooking'])->name('user.booking.create');
    Route::post('user/booking/store', [BookingController::class, 'userStoreBooking'])->name('user.booking.store');
    Route::get('user/booking/delete/{id}', [BookingController::class, 'userDelBooking'])->name('user.booking.delete');

    Route::get('user/booking/{id}/payment', [BookingController::class, 'payment'])->name('user.booking.payment');
    Route::post('user/booking/{id}/payment', [BookingController::class, 'storePayment'])->name('user.payment.store');
});
require __DIR__ . '/auth.php';

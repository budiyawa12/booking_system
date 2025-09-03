<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //==============admin dashboard===================
    public function admin_dashboard()
    {
        // Total user
        $totalUsers = User::count();
        // User baru dalam 1 hari terakhir (opsional)
        $newUsersCount = User::where('created_at', '>=', now()->subDays(1))->count();

        // Total booking
        $totalBookings = Booking::count();
        // Booking baru dalam 1 hari terakhir (opsional)
        $newBookingCount = Booking::where('created_at', '>=', now()->subDays(1))->count();

        $notifications = auth()->user()->unreadNotifications; // hanya yang belum dibaca
        $allNotifications = auth()->user()->notifications()->latest()->take(5)->get();

        return view('admin.index', compact(
            'totalUsers',
            'newUsersCount',
            'notifications',
            'allNotifications',
            'totalBookings',
            'newBookingCount'
        ));
    }

    public function getNotifications()
    {
        $newUsers = User::latest()->take(5)->get()->map(function ($user) {
            return [
                'type' => 'user',
                'message' => "User baru: {$user->name}",
                'time' => $user->created_at->diffForHumans(),
            ];
        });

        $newBookings = Booking::latest()->take(5)->get()->map(function ($booking) {
            return [
                'type' => 'booking',
                'message' => "Booking baru dari {$booking->user->name} - {$booking->date->format('d M Y')}",
                'time' => $booking->created_at->diffForHumans(),
            ];
        });

        // Gabungkan & urutkan berdasarkan waktu
        $notifications = $newUsers->merge($newBookings)->sortByDesc('time');

        return view('admin.index', compact('notifications'));
    }

    //================user dashboard===================
    public function user_dashboard()
    {
        return view('users.index');
    }
}

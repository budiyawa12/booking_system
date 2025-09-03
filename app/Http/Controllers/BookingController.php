<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Notifications\NewBookingNotification;
use Illuminate\Support\Facades\Notification;
use App\Notifications\PaymentUploaded;

class BookingController extends Controller
{
    //========= ADMIN BOOKING
    public function manageBooking()
    {
        $user = User::get();
        $booking = Booking::with('user', 'timeSlots')->latest()->paginate(5);
        return view('admin.booking.index', compact('booking', 'user'));
    }

    public function create()
    {
        $users = User::select('id', 'name', 'status', 'address')
            ->where('role', '1')
            ->get();
        $timeSlots = TimeSlot::all();
        return view('admin.booking.create', compact('timeSlots', 'users'));
    }

    public function editBooking($id)
    {
        $booking = Booking::with(['timeSlots', 'user'])->findOrFail($id);
        $timeSlots = TimeSlot::all();

        return view('admin.booking.edit', compact('booking', 'timeSlots'));
    }

    //===============Store===============
    public function store(Request $request)
    {
        $request->validate([
            'User_id'           => 'required|exists:users,id',
            'date'              => 'required|date|after_or_equal:today',
            'time_slot_id'      => 'required|array|min:1',
            'time_slot_id.*'    => 'exists:time_slots,id',
        ]);

        $user   = User::findOrFail($request->User_id);
        $date   = $request->date;
        $slots  = $request->time_slot_id;

        // Hitung total harga
        $totalPrice = 0;
        foreach ($slots as $slotId) {
            $slot = TimeSlot::findOrFail($slotId);

            if ($user->status == 1) { // 1 = resident
                if ($slot->start_time >= '18:00:00' && $slot->start_time < '21:00:00') {
                    $totalPrice += $slot->price_resident;
                }
                // di luar jam itu gratis
            } else { // public
                $totalPrice += $slot->price_public;
            }
        }

        $bookingCode = 'TBLV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));

        $booking = Booking::create([
            'user_id'       => $user->id,
            'date'          => $date,
            'price'         => $totalPrice,
            'booking_code'  => $bookingCode,
            'status'        => 'pending'
        ]);

        $booking->timeSlots()->attach($slots);

        $notification = array(
            'message' => 'Booking Created Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('booking.manage')->with($notification);
    }

    //=====================Update======================
    public function updateBooking(Request $request, $id)
    {
        $request->validate([
            'date'              => 'required|date|after_or_equal:today',
            'time_slot_id'      => 'required|array|min:1',
            'time_slot_id.*'    => 'exists:time_slots,id',
        ]);

        $booking = Booking::findOrFail($id);
        $user    = $booking->user; // relasi booking → user
        $date    = $request->date;
        $slots   = $request->time_slot_id;

        // 🔎 Cek bentrok (kecuali booking ini sendiri)
        $alreadyBooked = DB::table('booking_time_slot')
            ->join('bookings', 'booking_time_slot.booking_id', '=', 'bookings.id')
            ->where('bookings.date', $date)
            ->where('bookings.id', '!=', $booking->id)
            ->whereIn('booking_time_slot.time_slot_id', $slots)
            ->pluck('time_slot_id')
            ->toArray();

        if (!empty($alreadyBooked)) {
            return back()->withErrors([
                'time_slot_id' => 'Slot berikut sudah dibooking: ' . implode(", ", $alreadyBooked)
            ])->withInput();
        }

        // 💰 Hitung ulang harga
        $totalPrice = 0;
        foreach ($slots as $slotId) {
            $slot = TimeSlot::findOrFail($slotId);
            if ($user->status == 1) {
                if ($slot->start_time >= '18:00:00' && $slot->start_time < '21:00:00') {
                    $totalPrice += $slot->price_resident;
                }
            } else {
                $totalPrice += $slot->price_public;
            }
        }

        DB::transaction(function () use ($booking, $date, $slots, $totalPrice, $request) {
            $booking->update([
                'date'  => $date,
                'price' => $totalPrice,
                'status' => $request->status,
            ]);

            // reset slot lama → ganti slot baru
            $booking->timeSlots()->sync($slots);
        });

        $notification = array(
            'message' => 'Booking Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('booking.manage')->with($notification);
    }

    //============Delete=============
    public function deleteBooking($id)
    {
        $booking = Booking::findOrFail($id);

        DB::transaction(function () use ($booking) {
            // hapus relasi slot
            $booking->timeSlots()->detach();
            // hapus booking utama
            $booking->delete();
        });

        $notification = array(
            'message'       => 'Booking Deleted Successfully',
            'alert-type'    => 'success'
        );

        return redirect()->back()->with($notification);
    }

    //========================================== USER BOOKING ========================================== //
    //================================================================================================== //
    public function listBooking()
    {
        $users = User::get();
        $bookings = Booking::with('user', 'timeSlots')
            ->latest()
            ->get();
        return view('users.booking.list', compact('users', 'bookings'));
    }

    public function userBooking()
    {
        $userId = Auth::id();

        // Ambil semua booking milik user, termasuk relasi timeSlots
        $bookings = Booking::with('timeSlots')
            ->where('user_id', $userId)
            ->latest()
            ->get();

        $timeSlots = TimeSlot::all();
        return view('users.booking.index', compact('timeSlots', 'bookings'));
    }

    public function createBooking()
    {
        $timeSlots = TimeSlot::all();
        return view('users.booking.create', compact('timeSlots'));
    }

    public function userStoreBooking(Request $request)
    {
        $request->validate([
            'date' => ['required', 'date', function ($attribute, $value, $fail) {
                $hariIni = now()->toDateString();
                $besok = now()->addDay()->toDateString();

                if ($value !== $hariIni && $value !== $besok) {
                    $fail('Booking hanya untuk hari ini (' . $hariIni . ') atau besok (' . $besok . ').');
                }
            }],
            'time_slot_id' => 'required|array',
            'time_slot_id.*' => 'exists:time_slots,id',
        ]);

        $user = auth()->user();
        $totalPrice = 0;
        $slots = [];

        foreach ($request->time_slot_id as $slotId) {
            $timeSlot = TimeSlot::findOrFail($slotId);

            $alreadyBooked = Booking::whereDate('date', $request->date)
                ->whereHas('timeSlots', fn($q) => $q->where('time_slot_id', $slotId))
                ->exists();

            if ($alreadyBooked) {
                return back()->with('error', 'Slot ' . $timeSlot->name . ' sudah dibooking!');
            }

            $startTime = \Carbon\Carbon::parse($timeSlot->start_time)->format('H:i');
            $price = 0;

            // 🔥 Pakai integer comparison
            if ((int)$user->status === 1) { // Resident
                if ($startTime >= '18:00' && $startTime < '21:00') {
                    $price = $timeSlot->price_resident;
                } else {
                    $price = 0; // Gratis di luar jam 18-21
                }
            } else { // Public
                $price = $timeSlot->price_public;
            }

            $totalPrice += $price;
            $slots[] = $slotId;
        }

        do {
            $bookingCode = 'TBLV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Booking::where('booking_code', $bookingCode)->exists());

        $booking = Booking::create([
            'user_id'      => $user->id,
            'date'         => $request->date,
            'price'        => $totalPrice,
            'booking_code' => $bookingCode,
        ]);

        $booking->timeSlots()->attach($slots);

        // Kirim notifikasi ke semua admin
        $admins = User::where('role', '0')->get();
        Notification::send($admins, new NewBookingNotification($booking));

        $notification = array(
            'message'       => 'Booking Created Successfully',
            'alert-type'    => 'success'
        );

        return redirect()->route('user.booking')->with($notification);
    }

    public function userDelBooking($id)
    {
        $booking = Booking::find($id);

        $booking->timeSlots()->detach();
        $booking->delete();

        $notification = array(
            'message'       => 'Booking Deleted Successfully',
            'alert-type'    => 'success'
        );

        return redirect()->back()->with($notification);
    }

    //=============================== Payment ===========================
    public function payment($id)
    {
        $booking = Booking::with('timeSlots')->findOrFail($id);
        return view('users.booking.payment', compact('booking'));
    }

    public function storePayment(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $request->validate([
            'payment' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        if ($request->hasFile('payment')) {
            $fileName = time() . '_' . $request->file('payment')->getClientOriginalName();
            $request->file('payment')->move(public_path('uploads/payments'), $fileName);
            $booking->payment = $fileName;
        }

        //$booking->status = 1; // misalnya status "Pending Payment"
        $booking->save();

        // 🔔 Kirim notifikasi ke semua admin
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new PaymentUploaded($booking));
        }

        // 🔔 Bisa juga kirim notifikasi balik ke user sendiri (konfirmasi)
        //$booking->user->notify(new PaymentUploaded($booking));

        $notification = array(
            'message'       => 'Payment Successfully',
            'alert-type'    => 'success'
        );

        return redirect()->route('user.booking')->with($notification);
    }

    // ========================== CHECK ========================
    public function getBookedSlots(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
        ]);

        $bookedSlots = Booking::whereDate('date', $request->date)
            ->with('timeSlots:id')
            ->get()
            ->flatMap(fn($b) => $b->timeSlots->pluck('id'))
            ->unique()
            ->values();

        return response()->json($bookedSlots);
    }

    // BookingController.php
    public function getUnavailableSlots(Request $request)
    {
        $bookedSlots = \App\Models\Booking::where('date', $request->date)
            ->with('timeSlots:id') // relasi many-to-many
            ->get()
            ->pluck('timeSlots')
            ->flatten()
            ->pluck('id')
            ->unique()
            ->values();

        return response()->json(['unavailable' => $bookedSlots]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\TimeSlot;
use Illuminate\Http\Request;

class TimeSlotController extends Controller
{
    public function index()
    {
        $slots = TimeSlot::orderBy('start_time')->get();
        return view('admin.timeslot.index', compact('slots'));
    }

    public function create()
    {
        return view('admin.timeslot.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required',
            'start_time'    => 'required|date_format:H:i',
            'end_time'      => 'required|date_format:H:i|after:start_time',
            'price_public'   => 'required|integer|min:0',
            'price_resident' => 'required|integer|min:0',
        ]);

        TimeSlot::create($request->all());

        $notification = array(
            'message'       => 'TimeSlot Added Successfully',
            'alert-type'    => 'success'
        );

        return redirect()->route('time-slots.index')->with($notification);
    }

    public function destroy($id)
    {
        TimeSlot::destroy($id);

        $notification = array(
            'message'       => 'TimeSlot Deleted Successfully',
            'alert-type'    => 'success'
        );

        return back()->with($notification);
    }
}

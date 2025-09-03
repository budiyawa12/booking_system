<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    public function userPropile()
    {
        $id = Auth::user()->id;
        $profileData = User::find($id);
        return view('users.propile.index', compact('profileData'));
        // return view('frontend.propile.index', compact('profileData'));
    }

    public function updatePropile(Request $request)
    {
        $id = Auth::user()->id;
        $data = User::find($id);
        $data->name     = $request->name;
        $data->email    = $request->email;
        $data->phone    = $request->phone;
        $data->address  = $request->address;

        if ($request->file('image')) {
            $file = $request->file('image');
            @unlink(public_path('uploads/users/' . $data->image));
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/users'), $filename);
            $data->image = $filename;
        }

        $data->save();

        $notification = array(
            'message' => 'Profile Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('user')->with($notification);
    }
}

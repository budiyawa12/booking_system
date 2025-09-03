<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    public function home()
    {
        return view('frontend.index');
    }

    public function AdminLogin()
    {
        return view('admin.admin_login');
    }

    public function AdminReg()
    {
        return view('admin.admin_register');
    }

    public function log_out(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    } //End Method Logout

    //===============================Admin User Code
    public function manage()
    {
        $users = User::latest()->paginate(5);
        return view('admin.manage.index', compact('users'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.manage.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'role'      => 'required|in:0,1',
            'status'    => 'required|in:0,1',
        ]);

        $data = User::findOrFail($id);

        $data->name     = $request->name;
        $data->phone    = $request->phone;
        $data->address  = $request->address;
        $data->role     = $request->role;
        $data->status   = $request->status;

        if ($request->file('image')) {
            $file = $request->file('image');
            @unlink(public_path('uploads/users/' . $data->image));
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/users'), $filename);
            $data->image = $filename;
        }

        $data->save();

        $notification = array(
            'message' => 'User Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('user.manage')->with($notification);
    }
}

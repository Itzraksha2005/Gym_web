<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Member;
use App\Models\trainer;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function admin_index()
    {
        $member=Member::count();
        $trainer=trainer::count();
        return view('admin.dashboard',compact('member','trainer'));

    }


    public function login()
    {
        return view('admin.login');
    }

    public function logged_in(Request $request){
      $request->validate([
        'email'=>'required|email',
        'password'=>'required',
      ]);

     $admin=Admin::where('email',$request->email)->where('password',$request->password)->first();
       if($admin){
        session([
            'admin_id' => $admin->id,
            'admin_name' => $admin->name,
            'admin_email' => $admin->email
        ]);
        return redirect('admin/dashboard')->with('success',"Admin login successfully");
       }
       return back()->withErrors(['email' => 'Invalid credentials'])->withInput();

    }

    public function logout(){
        session()->flush(); // remove all session
        return redirect('admin/login')->with('success', 'Logged out successfully');
    }



}

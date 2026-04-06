<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Member;
use App\Models\trainer;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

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

    // public function logged_in(Request $request){
    //   $request->validate([
    //     'email'=>'required|email',
    //     'password'=>'required',
    //   ]);

    //  $admin=Admin::where('email',$request->email)->where('password',$request->password)->first();

    //    if($admin){
    //     session([
    //         'admin_id' => $admin->id,
    //         'admin_name' => $admin->name,
    //         'admin_email' => $admin->email
    //     ]);
    //     return redirect('admin/dashboard')->with('success',"Admin login successfully");
    //    }
    //    return back()->withErrors(['email' => 'Invalid credentials'])->withInput();

    // }

    // public function logout(){
    //     session()->flush(); // remove all session
    //     return redirect('admin/login')->with('success', 'Logged out successfully');
    // }


    public function register(){
         return view('admin.register');
    }

    // public function registerlogic(Request $request){
    //        $request->validate([
    //         'name'=>'required',
    //         'email'=>'required',
    //         'phone'=>'required',
    //         'password'=>'required',
    //         'photo'=>'required',
    //         'address'=>'required',
    //         'experience'=>'required',

    //        ]);


    //        trainer::create([
    //         'name'=>$request->name,
    //         'email'=>$request->email,
    //         'phone'=>$request->phone,
    //         'password'=>Hash::make($request->password),
    //         'role'=>$request->role,
   
    //        ]);
          

       
    //     return redirect('admin/dashboard');
       
       

    // }
 
    // public function logged_in(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required',
    //     ]);
    
    //     if (Auth::guard('admin')->attempt([
    //         'email' => $request->email,
    //         'password' => $request->password
    //     ])) {
    
    //         return redirect('admin/dashboard')
    //             ->with('success', 'Login successfully');
    //     }
    
    //     return back()->withErrors([
    //         'email' => 'Invalid credentials'
    //     ])->withInput();
    // }

    public function logged_in(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
    
        // 🔹 1. Try Admin Login
        if (Auth::guard('admin')->attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {
    
            return redirect('admin/dashboard')
                ->with('success', 'Admin Login Successful');
        }
    
        // 🔹 2. Try Trainer Login
        if (Auth::guard('trainer')->attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {
    
            return redirect('trainer/trainer_dashboard')
                ->with('success', 'Trainer Login Successful');
        }
    
        // ❌ 3. If both fail
        return back()->withErrors([
            'email' => 'Invalid credentials'
        ])->withInput();
    }



    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect('admin/login')->with('success', 'Logged out successfully');
    }
    

    public function forget_password(){
        return view('admin.forget_password');
    }

//     public function sendResetLink(Request $request)
// {
//     $request->validate([
//         'email' => 'required|email'
//     ]);

//     $status = Password::sendResetLink(
//         $request->only('email')
//     );

//     return back()->with('status', __($status));
// }


 public function sendResetLink(Request $request)
{
    $request->validate([
        'email' => 'required|email'
    ]);

    // check user
    $user = DB::table('admin')->where('email', $request->email)->first();

    if (!$user) {
        return back()->with('status', 'Email not found');
    }

    // generate token
    $token = Str::random(64);

    // store token
    DB::table('password_reset_tokens')->updateOrInsert(
        ['email' => $request->email],
        [
            'token' => $token,
            'created_at' => now()
        ]
    );

    // send email (simple)
    $link = url('admin/reset-password/'.$token);

    Mail::raw("Click here to reset password: $link", function ($message) use ($request) {
        $message->to($request->email)
                ->subject('Reset Password');
    });

    return back()->with('status', 'Reset link sent on your email');
}



 public function showResetForm($token)
{
    return view('admin.reset-password', compact('token'));
}




  public function resetPassword(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:6|confirmed',
        'token' => 'required'
    ]);

    // check token
    $record = DB::table('password_reset_tokens')
        ->where('email', $request->email)
        ->where('token', $request->token)
        ->first();

    if (!$record) {
        return back()->with('status', 'Invalid token');
    }

    // update password
    DB::table('admin')
        ->where('email', $request->email)
        ->update([
            'password' => Hash::make($request->password)
        ]);

    // delete token
    DB::table('password_reset_tokens')
        ->where('email', $request->email)
        ->delete();

    return redirect('admin/login')->with('status', 'Password changed successfully');
}


  
}

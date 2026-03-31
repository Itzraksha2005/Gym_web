<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
   

    public function registerform(){
        return view('frontend.register');
    }

    public function regsiterlogic(Request $request){
        // dd($request->all());
          $request->validate([
            'name'=>'required',
            'phone'=>'required|digits:10',
            'email'=>'required|email|unique:member,email',
            'password'=>'required',
          ]);

          Member::create([
            'name'=>$request->name,
            'phone'=>$request->phone,
            'email'=>$request->email,
            'password'=>$request->password,
            'plan'=>'0',
            'join_date'=>'0',
            'expiry_date'=>'0',
            'role'=>'self_added',
          ]);
          return redirect('/')->with('success',"You are registered successfully");
    }
}


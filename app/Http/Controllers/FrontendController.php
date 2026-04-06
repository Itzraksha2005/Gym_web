<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index(){
    
      return view('frontend.index');
    }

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


    public function loginform(){
      return view('frontend.login');
    }


    public function loginlogic(Request $request){

      $request->validate([
       'email'=>'required',
       'password'=>'required',
      ]);

       $login_data= Member::where('email',$request->email)->where('password',$request->password)->first();
      if($login_data){
           session([
            'email'=>$login_data->email,
            'name'=>$login_data->name,
            'id'=>$login_data->id,
            
           ]);
       
           return redirect('/')->with('success','Login Successfully');
      }else{
        return back()->withErrors(['email' => 'Invalid credentials'])->withInput();

      }

    }

    public function userlogout(){
        session()->forget(['id', 'name', 'email']);
        return redirect('loginform');
    }


  

    public function profile(){
     $user= Member::where('id',session('id'))->first();
     $breadcrumbs = [
      ['name' => 'Profile', 'url' => url('profile')],
  ];
      return view('frontend.profile',compact('user','breadcrumbs'));
    }

   public function editprofile(Request $request,$id){
     $memebr= Member::find($id);
     $breadcrumbs = [
      ['name' => 'Profile', 'url' => url('profile')],
      ['name' => 'Edit Profile', 'url' => '']
  ];
     return view('frontend.updateprofile',compact('memebr','breadcrumbs'));
   }


   public function updateprofilelogic(Request $request,$id){
            $request->validate([
              'name'=>'required',
              'email'=>'required',
              'phone'=>'required',
            ]);

    $memebr= Member::find($id);
     $memebr->update([
      'name'=>$request->name,
      'email'=>$request->email,
      'phone'=>$request->phone,
     ]);

     return redirect('profile')->with('success',"Profile updated successfully");
   }

}


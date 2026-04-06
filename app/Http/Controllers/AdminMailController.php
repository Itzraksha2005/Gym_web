<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class AdminMailController extends Controller
{
    public function send(Request $request)
    {
        //return $request->all();
        $details = [
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'messageBody' => $request->messageBody,
        ];
        
        // Mail::to('rakshavermasayar@gmail.com')->send(new ContactMail($details));
    //     Mail::to('vermaraksha586@gmail.com')
    // ->send(new Contactmail($details, $request->subject));


    //dynamic mail send
    Mail::to($request->email)
    ->send(new Contactmail($details, $request->subject));
        
        return back()->with('message', 'Email sent successfully!');
    }


    public function mailform(){
        return view('admin.email.mailsendform');
    }
}

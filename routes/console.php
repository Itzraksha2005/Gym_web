<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Mail;
use App\Mail\Contactmail;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');



// Schedule::call(function () {

//     $details = [
//         'name' => 'Raksha',
//         'email' => 'test@gmail.com',
//         'subject' => 'Test Mail',
//         'messageBody' => 'Auto mail every minute',
//     ];

//     Mail::to('rakshavermasayar@gmail.com')
//         ->send(new Contactmail($details, 'Auto Mail'));

// })->everyMinute();
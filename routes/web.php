<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberPlanController;
use App\Http\Controllers\TrainerController;
use Illuminate\Support\Facades\Route;



Route::prefix('admin')->middleware('admin.auth')->group(function(){
    Route::get('memberform', [MemberController::class, 'memberform']);
    Route::post('addupdatememeber/{id}', [MemberController::class, 'addupdatememeber']);
    Route::get('listmember', [MemberController::class, 'listmember']);
    Route::get('delmember/{id}', [MemberController::class, 'delmember']);
    Route::get('memberdetail/{id}', [MemberController::class, 'memberdetail']);


    // Trainer
    Route::get('addtrainerform', [TrainerController::class, 'addform']);
    Route::post('addupdatetrainer/{id}', [TrainerController::class, 'addupdatetrainer']);
    Route::get('listtrainer', [TrainerController::class, 'listtrainer']);
    Route::get('deltrainer/{id}', [TrainerController::class, 'deltrainer']);
    Route::get('trainerdetail/{id}', [TrainerController::class, 'trainerdetail']);


    
    //  Membershipp Plan
    Route::get('addplanform', [MemberPlanController::class, 'addform']);
    Route::post('addupdateplan/{id}', [MemberPlanController::class, 'addupdateplan']);
    Route::get('listplan', [MemberPlanController::class, 'listplan']);
    Route::get('delplan/{id}', [MemberPlanController::class, 'delplan']);
    Route::get('plandetail/{id}', [MemberPlanController::class, 'plandetail']);


//

    Route::get('logout', [AdminController::class, 'logout']);
    Route::get('dashboard',[AdminController::class,'admin_index']);
});
Route::prefix('admin')->middleware('admin.guest')->group(function(){
    Route::get('login', [AdminController::class, 'login']);
    Route::post('logged_in', [AdminController::class, 'logged_in']);
});




// Frontend
Route::get('/', function () {
    return view('frontend.index');
} );
Route::get('register',[FrontendController::class,'registerform']);
Route::post('regsiterlogic',[FrontendController::class,'regsiterlogic']);
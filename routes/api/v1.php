<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CounselorController;
use App\Http\Controllers\MonthlyTaskController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\FAQController;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Syntax for login User Authentication
// Route::middleware('auth:sanctum')->group(function () {  
// });


// Authentication 
Route::get('getall', [AuthController::class, 'index']);
Route::post('registration', [AuthController::class, 'registration']);
Route::post('login', [AuthController::class, 'login']);
//Route::middleware('auth:sanctum')->post('logout',[AuthController::class,'logout']); 


// Protected routes


Route::middleware(['auth:sanctum', 'last.seen'])->group(function () {

    //Authenticate users 
    Route::get('users', [UserController::class, 'index']);
    Route::get('users/{id}', [UserController::class, 'show']);
    Route::get('users/{id}/edit', [UserController::class, 'edit']);
    Route::put('users/{id}/edit', [UserController::class, 'update']);
    Route::delete('users/{id}/delete', [UserController::class, 'destroy']);

    //Counselor
    Route::get('counselor', [CounselorController::class, 'index']);
    Route::post('counselor', [CounselorController::class, 'store']);
    Route::get('counselor/{id}', [CounselorController::class, 'show']);
    Route::get('counselor/{id}/edit', [CounselorController::class, 'edit']);
    Route::put('counselor/{id}/edit', [CounselorController::class, 'update']);
    Route::delete('counselor/{id}/delete', [CounselorController::class, 'destroy']);

    // video
    Route::get('videos', [VideoController::class, 'index']);
    Route::post('videos', [VideoController::class, 'store']);

    // Monthly Task 
    Route::get('admintask', [MonthlyTaskController::class, 'index']);
    Route::post('admintask', [MonthlyTaskController::class, 'store']);

    //  FAQ
    Route::get('faq', [FAQController::class, 'index']);
    Route::post('faq', [FAQController::class, 'store']);


    Route::post('logout', [AuthController::class, 'logout']);
});

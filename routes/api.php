<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\JobSeekerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\HomeController;


Route::post('/employer-register', [AuthController::class, 'employerRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::post('/social-login', [AuthController::class, 'soscialLogin']);

Route::middleware('auth:sanctum')->group(function () {

    //Job Seeker
    Route::prefix('job-seeker')->controller(JobSeekerController::class)->group(function () {
        Route::get('/profile', 'profile');
        Route::get('/user/notifications', 'notifications');
        Route::post('/logout', [AuthController::class, 'logout']);
    });

    //Home Controller
    Route::controller(HomeController::class)->group(function () {
        Route::get('/jobs', 'jobs');
        Route::get('/job/{id}', 'jobDetails');
    });
});

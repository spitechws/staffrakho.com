<?php

use App\Http\Controllers\AjaxController;
use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// Auth routes : This registers Laravel's default auth routes,
Auth::routes(['verify' => true]);
Route::get('/download', [WebController::class,'download'])->name('download.file');

//Web Routes
Route::controller(WebController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('/switch-lang/{lang}', 'switchLang');
    Route::get('/switch-role/{role}', 'switchRole');
    Route::get('/forgot-password', 'forgotPassword')->name('forgot_password');
    Route::post('/forgot-password', 'forgotPassword')->name('forgot_password_send_email');
    
    Route::get('/employer/register', 'employerRegister')->name('employer.register.get');
    Route::post('/employer/register', 'employerRegister')->name('employer.register');

    Route::get('/jobseeker/register', 'register')->name('jobseeker.register.get');
    Route::post('/jobseeker/register', 'register')->name('jobseeker.register');
    
    Route::get('/user/register/otp', 'registerOtpVerification')->name('user.register.otp.get');
    Route::post('/user/register/otp', 'registerOtpVerification')->name('user.register.otp.post');

    Route::get('/auth/google', 'redirectToGoogle')->name('google_login');
    Route::get('/callback/google', 'handleGoogleLoginCallback');
    Route::get('/about-us', 'aboutUs')->name('about_us');
    Route::get('/privacy-policy', 'privacyPolicy')->name('privacy_policy');
    Route::get('/service-terms-and-conditions', 'serviceTermsConditions')->name('service_terms_conditions');
});

//Ajax Call
Route::prefix('ajax')->group(
    function () {
        Route::get('/get-city', [AjaxController::class, 'getCity']);
        Route::get('/get-sub-category', [AjaxController::class, 'getSubCategory']);
    }
);

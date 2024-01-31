<?php

use App\Http\Controllers\AjaxController;
use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// Auth routes
Auth::routes(['verify' => true]);

//Web Routes
Route::controller(WebController::class)->middleware('guest')->group(function ()
{

    Route::get('/', 'index');
    Route::get('/about-us', 'aboutUs')->name('about_us');
    Route::get('/privacy-policy', 'privacyPolicy')->name('privacy_policy');
    Route::get('/service-terms-and-conditions', 'serviceTermsConditions')->name('service_terms_conditions');
    Route::get('/job/{id}/{job}', 'show')->name('job.show');
    Route::get('/company/{id}/{company}', 'companyProfile')->name('companyProfile');
    Route::get('/companies', 'company')->name('company');
    Route::get('/jobs/alljobs', 'allJobs')->name('alljobs');
    Route::get('/jobs/search', 'searchJobs')->name('search');
    Route::get('/employer/register', 'employerRegister')->name('employer.register');
    Route::post('/employer/register', 'employerRegister')->name('employer.register');
});

//Ajax Call
Route::prefix('ajax')->group(
    function ()
    {
        Route::get('/get-city', [AjaxController::class, 'getCity']);
        Route::get('/get-sub-category', [AjaxController::class, 'getSubCategory']);
    }
);

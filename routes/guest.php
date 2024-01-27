<?php

use App\Http\Controllers\AjaxController;
use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// Auth routes
Auth::routes(['verify' => true]);

//Web Routes
Route::get('/', [WebController::class, 'index']);
Route::get('/job/{id}/{job}', [WebController::class, 'show'])->name('job.show');
Route::get('/company/{id}/{company}', [WebController::class, 'companyProfile'])->name('companyProfile');
Route::get('/companies', [WebController::class, 'company'])->name('company');
Route::get('/jobs/alljobs', [WebController::class, 'allJobs'])->name('alljobs');


//Ajax Call
Route::prefix('ajax')->group(
    function ()
    {
        Route::get('/get-city', [AjaxController::class, 'getCity']);
        Route::get('/get-sub-category', [AjaxController::class, 'getSubCategory']);
    }
);

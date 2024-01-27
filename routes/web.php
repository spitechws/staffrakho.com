<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\EmployerRegisterController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


// Home Routes
Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/job/{id}/manage', [JobController::class, 'manage'])->name('job.manage');
Route::post('/job/save/{id}', [JobController::class, 'save'])->name('job.save');

Route::post('/job/{id}/delete', [JobController::class, 'deleteJob'])->name('job.delete');
Route::get('/jobs/myjobs', [JobController::class, 'myjob'])->name('myjobs');

Route::get('/jobs/applications', [JobController::class, 'applicant'])->name('applicant');

Route::get('/jobs/toggle/{id}', [JobController::class, 'jobToggle'])->name('job.toggle');

// user profile
Route::middleware('seeker')->group(function ()
{
    Route::get('/user/saved-jobs', [UserController::class, 'savedJobs'])->name('user.saved_jobs');
    Route::get('/user/profile', [UserController::class, 'index'])->name('user.profile');
    Route::post('/user/profile/create', [UserController::class, 'store'])->name('profile.create');
    Route::post('/user/coverletter', [UserController::class, 'coverletter'])->name('cover.letter');
    Route::post('/user/resume', [UserController::class, 'resume'])->name('resume');
    Route::post('/user/avatar', [UserController::class, 'avatar'])->name('avatar');
});


// Company

Route::get('/company/create', [CompanyController::class, 'create'])->name('company.create');
Route::post('/company/create', [CompanyController::class, 'store'])->name('company.store');
Route::post('/company/logo', [CompanyController::class, 'logo'])->name('logo');
Route::post('/company/banner', [CompanyController::class, 'banner'])->name('banner');

// Employer
Route::view('employer/register', 'auth.employer-register')->name('employer.register');
Route::post('employer/register', [EmployerRegisterController::class, 'employerRegister'])->name('empl.register');

// Applicant
Route::post('/applications/{id}', [JobController::class, 'apply'])->name('apply');

// Save job or unsave job
Route::post('/save/{id}', [FavoriteController::class, 'saveJob']);
Route::post('/unsave/{id}', [FavoriteController::class, 'unSaveJob']);

// Search route
Route::get('/jobs/search', [JobController::class, 'searchJobs']);

// Category route
Route::get('/category/{id}/{slug}', [CategoryController::class, 'index'])->name('category.index');



// Email Route
Route::post('/job/mail', [EmailController::class, 'send'])->name('mail');

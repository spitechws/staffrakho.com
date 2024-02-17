<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth', 'verified'])->group(function () {
    // Home Routes
    Route::controller(HomeController::class)->group(function () {
        Route::get('/home', 'index')->name('home');
        Route::get('/job/{<int>:id}/{job}', 'show')->name('job.show');
        Route::get('/company/{id}/{company}', 'companyProfile')->name('companyProfile');
        Route::get('/companies', 'company')->name('company');
        Route::get('/jobs/alljobs', 'allJobs')->name('alljobs');
        Route::get('/jobs/search', 'searchJobs')->name('search');
    });

    // Job Routes
    Route::controller(JobController::class)->group(function () {
        Route::get('/job/manage/{id}', 'manage')->name('job.manage');
        Route::post('/job/save/{id}', 'save')->name('job.save');
        Route::post('/job/{id}/delete', 'deleteJob')->name('job.delete');
        Route::get('/jobs/myjobs', 'myjob')->name('myjobs');
        Route::get('/jobs/applications', 'applicant')->name('applicant');
        Route::get('/jobs/toggle/{id}', 'jobToggle')->name('job.toggle');
    });

    // user profile
    Route::middleware(['seeker', 'verified'])->controller(UserController::class)->group(function () {
        Route::get('/user/saved-jobs', 'savedJobs')->name('user.saved_jobs');
        Route::get('/user/profile', 'index')->name('user.profile');       
        Route::post('/user/profile/create', 'store')->name('profile.create');
        Route::post('/user/coverletter', 'coverletter')->name('cover.letter');
        Route::post('/user/resume', 'resume')->name('resume');
        Route::post('/user/avatar','avatar')->name('avatar');
       
        #Family Background
        Route::get('/user/familiy/add/{id}','familiyAdd')->name('user.family.add');
        Route::post('/user/familiy/add/{id}', 'familiyStore')->name('user.family.store');
        #Work Experience
        Route::get('/user/work_experience/add/{id}','workExperienceAdd')->name('user.work_experience.add');
        Route::post('/user/work_experience/add/{id}', 'workExperienceStore')->name('user.work_experience.store');
    });

    // Company
    Route::get('/company/create', [CompanyController::class, 'create'])->name('company.create');
    Route::post('/company/create', [CompanyController::class, 'store'])->name('company.store');
    Route::post('/company/logo', [CompanyController::class, 'logo'])->name('logo');
    Route::post('/company/banner', [CompanyController::class, 'banner'])->name('banner');


    // Applicant
    Route::post('/applications/{id}', [JobController::class, 'apply'])->name('apply');
    // Save job or unsave job
    Route::post('/save/{id}', [FavoriteController::class, 'saveJob']);
    Route::post('/unsave/{id}', [FavoriteController::class, 'unSaveJob']);

    // Category route
    Route::get('/category/{id}/{slug}', [CategoryController::class, 'index'])->name('category.index');

    // Email Route
    Route::post('/job/mail', [EmailController::class, 'send'])->name('mail');
});

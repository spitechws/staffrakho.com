<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobSeekerController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth', 'verified'])->group(function () {

    // Home Routes
    Route::controller(HomeController::class)->middleware(['profileCompleted'])->group(function () {
        Route::get('/home', 'index')->name('home');
        Route::get('/login_redirect', 'loginRedirect')->name('login_redirect');
        Route::get('/job/{job_slug}', 'show')->name('job.show');
        Route::get('/company/{id}/{company}', 'companyProfile')->name('companyProfile');
        Route::get('/companies', 'company')->name('company');
        Route::get('/search', 'search')->name('search');
        Route::get('/employee-search', 'employeeSearch')->name('employee.search');
        Route::post('/applications/{id}', 'apply')->name('apply');
        Route::get('/jobs/search', 'searchJobs');
        Route::get('/employee/profile/{user_d}', 'employeeProfile')->name('employeeProfile');
        Route::get('/post/{d}', 'post')->name('postDetails');
    });

    //Employer
    Route::middleware(['employer'])->controller(EmployerController::class)->group(function () {

      
        Route::get('/employer/profile', 'profile')->name('employer.profile');
        Route::middleware(['profileCompleted'])->group(function () {
            Route::get('/employer/dashboard', 'index')->name('employer.dashboard');
            Route::get('/employer/subscriptions', 'index')->name('employer.subscriptions');
            Route::get('/employer/job/manage/{id}', 'jobManage')->name('job.manage');
            Route::post('/employer/job/save/{id}', 'jobStore')->name('job.save');
            Route::post('/employer/job/{id}/delete', 'deleteJob')->name('job.delete');
            Route::get('/employer/jobs', 'jobs')->name('myjobs');
            Route::get('/employer/jobs/applications', 'applicant')->name('applicant');
            Route::get('/employer/jobs/toggle/{id}', 'jobToggle')->name('job.toggle');
        });

        //company
        Route::get('/company/save', 'company')->name('company.create');
        Route::post('/company/save', 'company')->name('company.store');
        Route::post('/company/logo', 'logo')->name('logo');
        Route::post('/company/banner', 'banner')->name('banner');
        Route::post('/photo_upload', 'upload')->name('company.photo.upload');
    });

    //Job Seeker
    Route::middleware(['seeker'])->controller(JobSeekerController::class)->group(function () {
        Route::get('/seeker/dashboard', 'index')->name('seeker.dashboard');
        #Personal Details
        Route::get('/user/personal_details/edit', 'profileEdit')->name('user.personal_details.edit');
        Route::post('/user/personal_details/update', 'profileUpdate')->name('user.personal_details.update');

        #Uploads
        Route::post('/user/upload', 'upload')->name('upload');

        #Family Background
        Route::get('/user/familiy/add/{id}', 'familiyAdd')->name('user.family.add');
        Route::post('/user/familiy/add/{id}', 'familiyStore')->name('user.family.store');
        #Work Experience
        Route::get('/user/job_experience/add/{id}', 'jobExperienceAdd')->name('user.job_experience.add');
        Route::post('/user/job_experience/add/{id}', 'jobExperienceStore')->name('user.job_experience.store');

        Route::middleware(['profileCompleted'])->group(function () {
            Route::get('/user/saved-jobs', 'savedJobs')->name('user.saved_jobs');
            Route::get('/user/profile', 'profile')->name('user.profile');
        });
    });



    // Save job or unsave job
    Route::post('/save/{id}', [FavoriteController::class, 'saveJob']);
    Route::post('/unsave/{id}', [FavoriteController::class, 'unSaveJob']);

    // Category route
    Route::get('/category/{id}/{slug}', [CategoryController::class, 'index'])->name('category.index');

    // Email Route
    Route::post('/job/share-job', [EmailController::class, 'shareJob'])->name('share_job');
});

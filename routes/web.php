<?php

use App\Http\Controllers\EmployerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobSeekerController;
use Illuminate\Support\Facades\Route;


Route::middleware(['checkUserSession'])->group(function () {

    Route::middleware(['auth', 'verified'])->group(function () {

        //Common
        Route::controller(HomeController::class)->group(function () {
            Route::get('/home', 'index')->name('home');
            Route::get('/login_redirect', 'loginRedirect')->name('login_redirect');
            Route::get('/job/{job_slug}/{id}', 'jobDetails')->name('job_details');
            Route::get('/company/{id}/{company}', 'companyProfile')->name('companyProfile');
            Route::get('/companies', 'company')->name('company');
            Route::get('/search', 'search')->name('search');
            Route::get('/employee-search', 'employeeSearch')->name('employee.search');
            Route::post('/job-apply/{id}', 'apply')->name('apply');
            Route::get('/employee/profile/{user_d}', 'employeeProfile')->name('employeeProfile');
            Route::get('/post/{d}', 'post')->name('postDetails');
            Route::get('/category/{id}/{slug}', 'category')->name('category.index');
            Route::get('/delete_my_account', 'accountDelete')->name('user.delete_my_account');
            Route::match(['get', 'delete'], '/delete-account', 'accountDelete')->name('user.delete_account');
            Route::post('/job/share-job', 'shareJob')->name('share_job');
            Route::get('/notifications', 'notifications')->name('notifications');
            Route::get('/messages', 'messages')->name('messages');
        });

        //Employer
        Route::middleware(['employer'])->controller(EmployerController::class)->group(function () {

            Route::get('/employer/profile', 'profile')->name('employer.profile');
            Route::get('/employer/dashboard', 'index')->name('employer.dashboard');
            Route::get('/employer/subscriptions', 'index')->name('employer.subscriptions');
            Route::get('/employer/job/manage/{id}', 'jobManage')->name('job.manage');
            Route::post('/employer/job/save/{id}', 'jobStore')->name('job.save');
            Route::post('/employer/job/{id}/delete', 'deleteJob')->name('job.delete');
            Route::get('/employer/jobs', 'jobs')->name('myjobs');
            Route::get('/employer/jobs/applications', 'applicant')->name('applicant');
            Route::get('/employer/jobs/toggle/{id}', 'jobToggle')->name('job.toggle');

            //company
            Route::get('/company/save', 'company')->name('company.create');
            Route::post('/company/save', 'company')->name('company.store');
            Route::post('/company/logo', 'logo')->name('logo');
            Route::post('/company/banner', 'banner')->name('banner');
            Route::post('/photo_upload', 'photoUpload')->name('company.photo.upload');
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

            Route::get('/applied_jobs', 'savedJobs')->name('applied_jobs');
            Route::get('/user/profile', 'profile')->name('user.profile');
            // Save job or unsave job
            Route::post('/save/{id}', [JobSeekerController::class, 'saveJob']);
            Route::post('/unsave/{id}', [JobSeekerController::class, 'unSaveJob']);
        });
    });
});

<?php

use App\Http\Controllers\API\AccountController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\DataController;
use App\Http\Controllers\API\EmployerController;
use App\Http\Controllers\API\EmployerJobController;
use App\Http\Controllers\API\JobSeekerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ApiAdminController;
use App\Http\Controllers\API\HomeController;
use App\Http\Controllers\API\JobExperienceController;
use App\Http\Controllers\API\JobSeekerFamilyController;
use App\Http\Controllers\API\MessageController;
use App\Http\Controllers\API\ProfileController;


Route::post('/employer-register', [AuthController::class, 'employerRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::post('/social-login', [AuthController::class, 'soscialLogin']);

// Mobile-first auth flow (Screen 1 + Screen 2)
Route::prefix('auth')->group(function () {
    Route::post('/check-mobile', [AuthController::class, 'checkMobile']);
    Route::post('/login', [AuthController::class, 'mobileLogin']);
    Route::post('/register', [AuthController::class, 'unifiedRegister']);
});



Route::middleware('auth:sanctum')->group(function () {

    //Message
    Route::prefix('message')->group(function () {
        Route::get('/channel', [MessageController::class, 'channel']);
        Route::post('/channel', [MessageController::class, 'channelAdd']);
        Route::delete('/channel/{channel_id}', [MessageController::class, 'channelDelete']);

        Route::get('/message/{channel_id}', [MessageController::class, 'message']);
        Route::post('/message/{channel_id}', [MessageController::class, 'messageAdd']);
        Route::delete('/message/{message_id}', [MessageController::class, 'messageDelete']);
        Route::delete('/clear_chat/{channel_id}', [MessageController::class, 'clearChat']);
    });


    //Job Seeker
    Route::prefix('jobseeker')->group(function () {
        Route::get('/dashboard', [JobSeekerController::class, 'dashboard']);
        Route::post('/photo', [JobSeekerController::class, 'photoUpdate']);
        Route::post('/resume', [JobSeekerController::class, 'resumeUpdate']);
        Route::patch('/personal-details', [JobSeekerController::class, 'personalDetailsUpdate']);

        Route::get('/profile', [JobSeekerController::class, 'profile']);
        Route::get('/user/notifications',  [JobSeekerController::class, 'notifications']);
        Route::get('/applied-jobs', [JobSeekerController::class, 'appliedJobs']);
        Route::post('/apply-job', [JobSeekerController::class, 'applyJob']);

        Route::resource('work-experience', JobExperienceController::class);
        Route::resource('family', JobSeekerFamilyController::class);
        Route::post('/logout', [AuthController::class, 'logout']);

        //visited jobs
        Route::get('/visited-jobs', [JobSeekerController::class, 'visitedJobs']);
        Route::post('/visited-job', [JobSeekerController::class, 'visitedJobAdd']);
        Route::delete('/visited-job/{id}', [JobSeekerController::class, 'visitedJobDelete']);


        //favorite jobs
        Route::get('/favorite-jobs', [JobSeekerController::class, 'favoriteJobs']);
        Route::post('/favorite-job', [JobSeekerController::class, 'favoriteJobAdd']);
        Route::delete('/favorite-job/{id}', [JobSeekerController::class, 'favoriteJobDelete']);
    });

    //Common
    Route::prefix('account')->group(function () {
        //account settings
        Route::post('/mobile-update-request', [AccountController::class, 'mobileUpdateRequest']);
        Route::patch('/mobile-update', [AccountController::class, 'mobileUpdate']);
        Route::post('/email-update-request', [AccountController::class, 'emailUpdateRequest']);
        Route::patch('/email-update', [AccountController::class, 'emailUpdate']);
        Route::patch('/change-password', [AccountController::class, 'changePassword']);
    });

    //Employer
    Route::prefix('employer')->group(function () {
        Route::resource('job', EmployerJobController::class);
        Route::patch('/job-status-update/{id}', [EmployerJobController::class, 'jobStatusUpdate']);
        Route::get('/dashboard', [EmployerController::class, 'dashboard']);
        Route::get('/applicants', [EmployerController::class, 'applicants']);
        Route::get('/profile', [EmployerController::class, 'profile']);
        Route::patch('/profile', [EmployerController::class, 'profileUpdate']);
        Route::post('/logo', [EmployerController::class, 'logoUpdate']);
        Route::post('/banner', [EmployerController::class, 'bannerUpdate']);
        Route::post('/interior-photo', [EmployerController::class, 'interiorPhotoUpdate']);
        Route::post('/exterior-photo', [EmployerController::class, 'exteriorPhotoUpdate']);
    });


    //Profile Controller
    Route::prefix('profile')->group(function () {
        Route::get('/search', [ProfileController::class, 'index']);
        Route::get('/view/{job_seeker_id}', [ProfileController::class, 'details']);

        Route::get('/recent-profiles', [ProfileController::class, 'recentProfiles']);

        Route::get('/new-profiles', [ProfileController::class, 'newProfiles']);

        Route::get('/shortlisted-profiles', [ProfileController::class, 'shortlistedProfiles']);
        Route::post('/shortlisted-profiles', [ProfileController::class, 'shortlistedProfileAdd']);
        Route::delete('/shortlisted-profiles/{id}', [ProfileController::class, 'shortlistedProfileDelete']);

        Route::get('/visited-profiles', [ProfileController::class, 'visitedProfiles']);
        Route::post('/visited-profiles', [ProfileController::class, 'visitedProfileAdd']);
        Route::delete('/visited-profiles/{id}', [ProfileController::class, 'visitedProfileDelete']);
    });


    //Home Controller
    Route::controller(HomeController::class)->group(function () {
        Route::get('/popular-categories', 'popularCategories');
        Route::get('/jobs', 'jobs');
        Route::get('/recent-jobs', 'recentJobs');
        Route::get('/recommended-jobs', 'recentJobs');
        Route::get('/job/{id}', 'jobDetails');
        Route::get('/company/{user_id}', 'companyProfile');
        Route::get('/resume-download/{job_seeker_id}', 'resumeDownload');
        Route::delete('/delete-account', 'deleteAccount');
        Route::post('/feedback', 'feedbackSubmit');
    });
});

// Public browsing (no auth required)
Route::prefix('public')->group(function () {
    Route::get('/jobs', [HomeController::class, 'publicJobs']);
    Route::get('/job/{id}', [HomeController::class, 'publicJobDetails']);
    Route::get('/recent-jobs', [HomeController::class, 'publicRecentJobs']);
    Route::get('/popular-categories', [HomeController::class, 'publicPopularCategories']);
    Route::get('/company/{user_id}', [HomeController::class, 'publicCompanyProfile']);
});

// Admin API (requires admin token)
Route::prefix('admin')->middleware(['auth:sanctum', 'api.admin'])->group(function () {
    Route::get('/dashboard', [ApiAdminController::class, 'dashboard']);
    Route::get('/jobs', [ApiAdminController::class, 'jobs']);
    Route::patch('/jobs/{id}/feature', [ApiAdminController::class, 'toggleFeature']);
    Route::delete('/jobs/{id}', [ApiAdminController::class, 'deleteJob']);
    Route::get('/employers', [ApiAdminController::class, 'employers']);
    Route::get('/seekers', [ApiAdminController::class, 'seekers']);
    Route::delete('/users/{id}', [ApiAdminController::class, 'deleteUser']);
    Route::get('/categories', [ApiAdminController::class, 'categories']);
    Route::post('/logout', [ApiAdminController::class, 'logout']);
});

//Data Controller
Route::prefix('data')->controller(DataController::class)->group(function () {
    Route::get('/all', 'all');
    Route::get('/age-range', 'ageRange');
    Route::get('/marrital-status', 'marritalStatus');
    Route::get('/ready-for-short-terms-jobs', 'readyForShortTermsJob');
    Route::get('/education', 'education');
    Route::get('/cms', 'cms');
    Route::get('/transport-facility', 'transportFacility');
    Route::get('/physical-fit', 'physicalFit');
    Route::get('/family-relation', 'familyRelation');
    Route::get('/category', 'category');
    Route::get('/sub-category', 'subCategory');
    Route::get('/state', 'state');
    Route::get('/city', 'city');
    Route::get('/salary-range', 'salaryRange');
    Route::get('/profile-type', 'profileType');
    Route::get('/gender', 'gender');
    Route::get('/experience', 'experience');
    Route::get('/company-look', 'companyLook');
    Route::get('/working-days', 'workingDays');
    Route::get('/job-type', 'jobType');
    Route::get('/floor', 'floor');
    Route::get('/business-type', 'businessType');
});

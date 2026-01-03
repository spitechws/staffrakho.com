<?php

use App\Http\Controllers\Admin\JobSeekerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployerController;
use App\Http\Controllers\Admin\JobController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\TestimonialController;
use Illuminate\Support\Facades\Route;

Route::middleware('admin')->prefix('dashboard')->group(function () {
    
    Route::controller(DashboardController::class)->group(function () {
        Route::post('/settings', 'settings');
        Route::delete('/bulk-delete', 'bulkDelete');
        Route::get('/settings', 'settings')->name('dashboard.settings');
        Route::get('/', 'index')->name('dashboard');
        Route::get('/admins', 'adminlist')->name('dashboard.admin');
    });

    Route::prefix('category')->controller(CategoryController::class)->group(function () {
        Route::get('/', 'index')->name('adminCategory');
        Route::get('/manage/{id}', 'manage')->name('adminCategoryCreate');
        Route::post('/manage/{id}', 'manage')->name('adminCategoryStore');

        Route::get(ROUTE_TOGGLE, 'categoryToggle')->name('adminCatToggle');
        Route::post(ROUTE_DELETE, 'destroyCategory')->name('adminCatDelete');
        Route::get('/sub-category', 'subCategory')->name('adminSubCategory');
        Route::get('/sub-category/manage/{id}', 'subCategoryManage')->name('adminSubCategoryCreate');
        Route::post('/sub-category/manage/{id}', 'subCategoryManage')->name('adminSubCategoryStore');
        Route::post('/sub-category/delete/{id}', 'destroySubCategory')->name('adminSubCategoryDelete');
    });


    Route::prefix('message')->controller(MessageController::class)->group(function () {
        Route::get('/', 'index')->name('adminMessage');
        Route::get('/manage/{id}', 'manage')->name('adminMessageCreate');
        Route::post('/manage/{id}', 'manage')->name('adminMessageStore');
    });

    Route::prefix('job')->group(function () {
        Route::get('/show/{id}', [JobController::class, 'show'])->name('adminShow');
        Route::get('/', [JobController::class, 'index'])->name('adminJobs');
        Route::get('/featured/{id}', [JobController::class, 'jobFetureToggle'])->name('adminJobFeatureToggle');
        Route::get(ROUTE_TOGGLE, [JobController::class, 'jobToggle'])->name('adminJobToggle');
        Route::get('/trash', [JobController::class, 'jobTrash'])->name('adminJobTrash');
        Route::get('/trash/{id}', [JobController::class, 'jobRestore'])->name('adminJobRestore');
        Route::post('/trash/permanant', [JobController::class, 'jobDeletePermanantly'])->name('adminJobDelPermanent');
    });

    Route::prefix('employer')->controller(EmployerController::class)->group(function () {
        Route::get('/', 'index')->name('adminEmployers');
        Route::get(ROUTE_TOGGLE, 'employerToggle')->name('employerToggle');
        Route::post(ROUTE_DELETE, 'employerDelete')->name('adminEmployerDelete');
    });

    Route::prefix('candidate')->controller(JobSeekerController::class)->group(function () {
        Route::get('/', 'index')->name('adminCandidates');
        Route::get(ROUTE_TOGGLE, 'candidateToggle')->name('adminCanToggle');
        Route::post(ROUTE_DELETE, 'candidateDelete')->name('adminCandidateDelete');
    });

    Route::prefix('post')->controller(PostController::class)->group(function () {
        Route::get('/', 'index')->name('adminPosts');
        Route::get('/manage/{id}', 'manage')->name('adminPostCreate');
        Route::post('/manage/{id}', 'manage')->name('adminPostStore');
        Route::post('/destroy', [PostController::class, 'postDestroy'])->name('adminPostDestroy');
        Route::get('/show/{id}', [PostController::class, 'showPost'])->name('adminPostShow');
        Route::get('/trash', [PostController::class, 'postTrash'])->name('adminPostTrash');
        Route::get('/trash/{id}', [PostController::class, 'postRestore'])->name('adminPostRestore');
        Route::post('/trash/permanant', [PostController::class, 'deletePermanantly'])->name('adminPostDelPermanent');
        Route::get(ROUTE_TOGGLE, [PostController::class, 'postToggle'])->name('adminPostToggle');
        Route::get('/{id}/{slug}', [PostController::class, 'readPost'])->name('adminPostRead');
    });

    Route::prefix('cms')->controller(CmsController::class)->group(function () {
        Route::get('/', 'index')->name('adminCMS');
        Route::get('/manage/{id}', 'manage')->name('adminCMSCreate');
        Route::post('/manage/{id}', 'manage')->name('adminCMSStore');
        Route::post('/delete', [CmsController::class, 'delete'])->name('adminCMSDelete');
    });

    Route::prefix('testimonial')->controller(TestimonialController::class)->group(function () {
        Route::get('/', 'index')->name('adminTestimonials');
        Route::get('/manage/{id}', 'manage')->name('testimonial.manage');
        Route::post('/manage/{id}', 'manage')->name('testimonial.store');
        Route::get(ROUTE_TOGGLE, 'testimoniToggle')->name('adminTestiToggle');
        Route::post(ROUTE_DELETE, [TestimonialController::class, 'destroyTestimoni'])->name('adminTestiDelete');
    });

    Route::prefix('activity-log')->controller(\App\Http\Controllers\Admin\ActivityLogController::class)->group(function () {
        Route::get('/', 'index')->name('adminActivityLogs');
        Route::get('/show/{id}', 'show')->name('adminActivityLogShow');
    });
});

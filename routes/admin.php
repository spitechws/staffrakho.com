<?php

use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployerController;
use App\Http\Controllers\Admin\JobController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\TestimonialController;
use Illuminate\Support\Facades\Route;

Route::middleware('admin')->prefix('dashboard')->group(function () {
    Route::post('/settings', [DashboardController::class, 'settings']);
    Route::get('/settings', [DashboardController::class, 'settings'])->name('dashboard.settings');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/admins', [DashboardController::class, 'adminlist'])->name('dashboard.admin');

    Route::prefix('category')->controller(CategoryController::class)->group(function () {
        Route::get('/', 'index')->name('adminCategory');
        Route::get('/create', 'categoryCreate')->name('adminCatCreate');
        Route::post('/create', 'categoryStore')->name('adminCatStore');
        Route::get('/toggle/{id}', 'categoryToggle')->name('adminCatToggle');
        Route::get('/edit/{id}', 'editCategory')->name('adminEditCat');
        Route::post('/edit/{id}', 'updateCategory')->name('adminCatUpdate');
        Route::post('/delete/{id}', 'destroyCategory')->name('adminCatDelete');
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
        Route::get('/toggle/{id}', [JobController::class, 'jobToggle'])->name('adminJobToggle');
        Route::get('/trash', [JobController::class, 'jobTrash'])->name('adminJobTrash');
        Route::get('/trash/{id}', [JobController::class, 'jobRestore'])->name('adminJobRestore');
        Route::post('/trash/permanant', [JobController::class, 'jobDeletePermanantly'])->name('adminJobDelPermanent');
    });

    Route::prefix('employer')->controller(EmployerController::class)->group(function () {
        Route::get('/', 'index')->name('adminEmployers');
        Route::get('/toggle/{id}', 'employerToggle')->name('employerToggle');
        Route::post('/delete/{id}', 'employerDelete')->name('adminEmployerDelete');
    });

    Route::prefix('candidate')->controller(CandidateController::class)->group(function () {
        Route::get('/', 'index')->name('adminCandidates');
        Route::get('/toggle/{id}', 'candidateToggle')->name('adminCanToggle');
        Route::post('/delete/{id}', 'candidateDelete')->name('adminCandidateDelete');
    });

    Route::prefix('post')->group(function () {
        Route::get('/', [PostController::class, 'index'])->name('adminPosts');
        Route::get('/create', [PostController::class, 'postCreate'])->name('adminPostCreate');
        Route::post('/create', [PostController::class, 'postStore'])->name('adminPostStore');
        Route::post('/destroy', [PostController::class, 'postDestroy'])->name('adminPostDestroy');
        Route::get('/edit/{id}', [PostController::class, 'editPost'])->name('adminPostEdit');
        Route::post('/edit/{id}', [PostController::class, 'updatePost'])->name('adminPostUpdate');
        Route::get('/show/{id}', [PostController::class, 'showPost'])->name('adminPostShow');
        Route::get('/trash', [PostController::class, 'postTrash'])->name('adminPostTrash');
        Route::get('/trash/{id}', [PostController::class, 'postRestore'])->name('adminPostRestore');
        Route::post('/trash/permanant', [PostController::class, 'deletePermanantly'])->name('adminPostDelPermanent');
        Route::get('/toggle/{id}', [PostController::class, 'postToggle'])->name('adminPostToggle');
        Route::get('/{id}/{slug}', [PostController::class, 'readPost'])->name('adminPostRead');
    });

    Route::prefix('testimonial')->group(function () {
        Route::get('/', [TestimonialController::class, 'index'])->name('adminTestimonials');
        Route::get('/create', [TestimonialController::class, 'testimonialCreate'])->name('adminTestimonial');
        Route::post('/create', [TestimonialController::class, 'testimoniStore'])->name('adminTestimoniStore');
        Route::get('/toggle/{id}', [TestimonialController::class, 'testimoniToggle'])->name('adminTestiToggle');
        Route::get('/edit/{id}', [TestimonialController::class, 'editTestimoni'])->name('adminTestiEdit');
        Route::post('/edit/{id}', [TestimonialController::class, 'updateTestimoni'])->name('adminTestiUpdate');
        Route::post('/delete/{id}', [TestimonialController::class, 'destroyTestimoni'])->name('adminTestiDelete');
    });
});

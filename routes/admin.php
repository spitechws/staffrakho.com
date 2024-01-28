<?php

use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployerController;
use App\Http\Controllers\Admin\JobController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\TestimonialController;
use Illuminate\Support\Facades\Route;

Route::middleware('admin')->prefix('dashboard')->group(function ()
{
    Route::post('/settings', [DashboardController::class, 'settings']);
    Route::get('/settings', [DashboardController::class, 'settings'])->name('dashboard.settings');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/admins', [DashboardController::class, 'adminlist'])->name('dashboard.admin');

    Route::prefix('category')->group(function ()
    {
        // All Categroy
        Route::get('/', [CategoryController::class, 'index'])->name('adminCategory');
        Route::get('/create', [CategoryController::class, 'categoryCreate'])->name('adminCatCreate');
        Route::post('/create', [CategoryController::class, 'categoryStore'])->name('adminCatStore');
        Route::get('/toggle/{id}', [CategoryController::class, 'categoryToggle'])->name('adminCatToggle');
        Route::get('/edit/{id}', [CategoryController::class, 'editCategory'])->name('adminEditCat');
        Route::post('/edit/{id}', [CategoryController::class, 'updateCategory'])->name('adminCatUpdate');
        Route::post('/delete/{id}', [CategoryController::class, 'destroyCategory'])->name('adminCatDelete');
    });

    Route::prefix('job')->group(function ()
    {
        Route::get('/show/{id}', [JobController::class, 'show'])->name('adminShow');
        Route::get('/', [JobController::class, 'index'])->name('adminJobs');
        Route::get('/create', [JobController::class, 'create'])->name('adminCreate');
        Route::post('/create', [JobController::class, 'jobStore'])->name('adminJobStore');
        Route::get('/edit/{id}', [JobController::class, 'edit'])->name('adminEdit');
        Route::post('/edit/{id}', [JobController::class, 'update'])->name('adminUpdate');
        Route::get('/featured/{id}', [JobController::class, 'jobFetureToggle'])->name('adminJobFeatureToggle');
        Route::get('/toggle/{id}', [JobController::class, 'jobToggle'])->name('adminJobToggle');

        Route::get('/trash', [JobController::class, 'jobTrash'])->name('adminJobTrash');
        Route::get('/trash/{id}', [JobController::class, 'jobRestore'])->name('adminJobRestore');
        Route::post('/delete', [JobController::class, 'destroy'])->name('adminDelete');

        Route::post('/trash/permanant', [JobController::class, 'jobDeletePermanantly'])->name('adminJobDelPermanent');
    });

    Route::prefix('employer')->group(function ()
    {
        Route::get('/', [EmployerController::class, 'index'])->name('adminEmployers');
        Route::get('/toggle/{id}', [EmployerController::class, 'employerToggle'])->name('employerToggle');
        Route::get('/edit/{id}', [EmployerController::class, 'editEmployer'])->name('adminEditEmp');
        Route::post('/edit/{id}', [EmployerController::class, 'updateEmployer'])->name('adminEmpUpdate');
        Route::post('/delete', [EmployerController::class, 'destroyEmployer'])->name('adminEmpDelete');
    });

    Route::prefix('candidate')->group(function ()
    {
        Route::get('/', [CandidateController::class, 'index'])->name('adminCandidates');
        Route::get('/toggle/{id}', [DashboardController::class, 'candidateToggle'])->name('adminCanToggle');
        Route::get('/edit/{id}', [DashboardController::class, 'editCandidate'])->name('adminEditCan');
        Route::post('/edit/{id}', [DashboardController::class, 'updateCandidate'])->name('adminCanUpdate');
        Route::post('/delete/{id}', [DashboardController::class, 'destroyCandidate'])->name('adminCanDelete');
    });

    Route::prefix('post')->group(function ()
    {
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

    Route::prefix('testimonial')->group(function ()
    {
        Route::get('/', [TestimonialController::class, 'index'])->name('adminTestimonials');
        Route::get('/create', [TestimonialController::class, 'testimonialCreate'])->name('adminTestimonial');
        Route::post('/create', [TestimonialController::class, 'testimoniStore'])->name('adminTestimoniStore');
        Route::get('/toggle/{id}', [TestimonialController::class, 'testimoniToggle'])->name('adminTestiToggle');
        Route::get('/edit/{id}', [TestimonialController::class, 'editTestimoni'])->name('adminTestiEdit');
        Route::post('/edit/{id}', [TestimonialController::class, 'updateTestimoni'])->name('adminTestiUpdate');
        Route::post('/delete/{id}', [TestimonialController::class, 'destroyTestimoni'])->name('adminTestiDelete');
    });
});

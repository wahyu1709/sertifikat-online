<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\CertificateSearchController;
use App\Http\Controllers\CertificateVerifyController;
use App\Http\Controllers\SubmissionStatusController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\SubmissionController as AdminSubmissionController;
use App\Http\Controllers\Admin\CertificateController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (No Login Required)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Submission Form
Route::prefix('pengajuan')->name('public.submission.')->group(function () {
    Route::get('/create', [SubmissionController::class, 'create'])->name('create');
    Route::post('/create', [SubmissionController::class, 'store'])->name('store');
    Route::get('/success/{submission}', [SubmissionController::class, 'success'])->name('success');
});

// Search Certificates
Route::prefix('sertifikat')->name('public.search.')->group(function () {
    Route::get('/', [CertificateSearchController::class, 'index'])->name('index');
    Route::get('/search', [CertificateSearchController::class, 'search'])->name('search');
    Route::get('/{certificate}', [CertificateSearchController::class, 'show'])->name('show');
});

// Verify Certificates
Route::prefix('validcek')->name('public.verify.')->group(function () {
    Route::get('/', [CertificateVerifyController::class, 'index'])->name('index');
    Route::post('/verify', [CertificateVerifyController::class, 'verify'])->name('verify');
});

// Status Tracking (Public List)
Route::prefix('status')->name('public.status.')->group(function () {
    Route::get('/', [SubmissionStatusController::class, 'index'])->name('index');
    Route::get('/check', [SubmissionStatusController::class, 'check'])->name('check');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Login Required)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    // Auth Routes (Guest Only)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
    });

    // Admin Dashboard
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Events Management
        Route::prefix('events')->name('events.')->group(function () {
            Route::get('/', [EventController::class, 'index'])->name('index');
            Route::get('/create', [EventController::class, 'create'])->name('create');
            Route::post('/', [EventController::class, 'store'])->name('store');
            Route::get('/{event}/edit', [EventController::class, 'edit'])->name('edit');
            Route::put('/{event}', [EventController::class, 'update'])->name('update');
            Route::delete('/{event}', [EventController::class, 'destroy'])->name('destroy');
        });

        // Submissions Management
        Route::prefix('submissions')->name('submissions.')->group(function () {
            Route::get('/', [AdminSubmissionController::class, 'index'])->name('index');
            Route::get('/{submission}', [AdminSubmissionController::class, 'show'])->name('show');
            Route::put('/{submission}', [AdminSubmissionController::class, 'update'])->name('update');
            Route::delete('/{submission}', [AdminSubmissionController::class, 'destroy'])->name('destroy');
            Route::post('/{submission}/notification', [AdminSubmissionController::class, 'sendNotification'])->name('notification');
            Route::get('/{submission}/download-all', [AdminSubmissionController::class, 'downloadAllFiles'])->name('download-all');
        });

        // Certificates Management
        Route::prefix('certificates')->name('certificates.')->group(function () {
            Route::get('/', [CertificateController::class, 'index'])->name('index');
            Route::get('/create', [CertificateController::class, 'create'])->name('create');
            Route::post('/', [CertificateController::class, 'store'])->name('store');
            Route::post('/import', [CertificateController::class, 'importExcel'])->name('import-excel');
            Route::delete('/{certificate}', [CertificateController::class, 'destroy'])->name('destroy');
        });
    });
});

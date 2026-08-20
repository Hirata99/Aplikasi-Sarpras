<?php

use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\BullyingReportController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicStatsController;
use Illuminate\Support\Facades\Route;

// === Halaman Publik ===
Route::view('/', 'public.home')->name('home');
Route::view('/tentang', 'public.about')->name('about');
Route::view('/kontak', 'public.contact')->name('contact');
Route::view('/faq', 'public.faq')->name('faq');

// Route untuk Menampilkan Halaman Statistik & Kotak Saran
Route::get('/statistik', [PublicStatsController::class, 'index'])->name('public.stats');

// Route untuk Memproses Form Saran & Rating
Route::post('/feedback', [PublicStatsController::class, 'storeFeedback'])->name('feedback.store');

// === Alur Anonim (Bullying) ===
Route::get('/lapor-bullying', [BullyingReportController::class, 'create'])->name('bullying.create');
Route::post('/lapor-bullying', [BullyingReportController::class, 'store'])->name('bullying.store');

// === Dashboard User (Breeze default) ===
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// === User: Pengaduan (perlu login) ===
Route::middleware('auth')->group(function () {
    Route::resource('pengaduan', ComplaintController::class)
        ->except(['show'])
        ->parameters(['pengaduan' => 'pengaduan']);

    Route::get('/pengaduan/{pengaduan}', [ComplaintController::class, 'show'])->name('pengaduan.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// === Admin (perlu login + role admin) ===
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Route Export Pengaduan (Di dalam group Admin agar diproses oleh AdminComplaintController)
    Route::get('/pengaduan/export/pdf', [AdminComplaintController::class, 'exportPdf'])->name('pengaduan.export.pdf');
    Route::get('/pengaduan/export/excel', [AdminComplaintController::class, 'exportExcel'])->name('pengaduan.export.excel');
    
    Route::get('/pengaduan/{pengaduan}', [AdminComplaintController::class, 'show'])->name('pengaduan.show');
    Route::patch('/pengaduan/{pengaduan}/status', [AdminComplaintController::class, 'updateStatus'])->name('pengaduan.status');
});

require __DIR__.'/auth.php';
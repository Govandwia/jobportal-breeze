<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sinilah Anda dapat mendaftarkan rute web untuk aplikasi Anda.
| Rute-rute ini dimuat oleh RouteServiceProvider dalam grup yang
| berisi grup middleware "web". Sekarang buat sesuatu yang hebat!
|
*/

// =============================
// ROUTE UTAMA
// =============================
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// =============================
// ROUTE PROFILE (Default Breeze)
// =============================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// =======================================================================
// ===================  ROUTE JOBS (LOWONGAN PEKERJAAN)  =================
// =======================================================================

// ---------- USER (auth) — hanya melihat dan apply ----------
Route::middleware('auth')->group(function () {

    // List semua lowongan
    Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');

    // Detail lowongan
    Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');

    // Apply ke lowongan
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->name('apply.store');

});


// ---------- ADMIN - CRUD + Import ----------
Route::middleware(['auth', 'isAdmin'])->group(function () {

    // CRUD Jobs. Ini menyediakan rute jobs.create, jobs.store, jobs.edit, jobs.update, jobs.destroy
    // Rute jobs.index dan jobs.show tidak diaktifkan karena sudah ada di grup 'USER' di atas.
    Route::resource('jobs', JobController::class)->except(['index', 'show']);

    // Import Excel lowongan
    Route::post('/jobs/import', [JobController::class, 'import'])->name('jobs.import');

    // Download template import
    Route::get('/jobs/template-download', function () {
        return response()->download(public_path('template_import_jobs.xlsx'));
    })->name('jobs.template.download');

    // >>> RUTE JOBS.CREATE YANG BERMASALAH SUDAH DIHAPUS. <<<
    // Fungsi jobs.create (untuk menampilkan form) sekarang disediakan oleh Route::resource di atas.

});


// =======================================================================
// ======================  ROUTE APPLICATION (LAMARAN)  ==================
// =======================================================================

// ---------- ADMIN saja ----------
Route::middleware(['auth', 'isAdmin'])->group(function () {

    // Daftar pelamar per job
    Route::get('/jobs/{job}/applicants', [ApplicationController::class, 'index'])
        ->name('applications.index');

    // Update status pelamar
    Route::put('/applications/{application}', [ApplicationController::class, 'update'])
        ->name('applications.update');

    // Export seluruh pelamar
    Route::get('/applications/export', [ApplicationController::class, 'export'])
        ->name('applications.export');

    // Export pelamar per lowongan
    Route::get('/applications/export/{job}', [ApplicationController::class, 'exportJob'])
        ->name('applications.exportJob');

    // Download CV pelamar
    Route::get('/applications/{application}/download-cv', [ApplicationController::class, 'downloadCV'])
        ->name('applications.download-cv');

});

// Route untuk download CV yang bisa diakses oleh user yang apply
Route::middleware('auth')->group(function () {
    Route::get('/applications/{application}/download-cv', [ApplicationController::class, 'downloadCV'])
        ->name('applications.download-cv');
    
    // Routes untuk notifikasi
    Route::post('/notifications/{id}/mark-read', function($id) {
        auth()->user()->notifications()->where('id', $id)->first()?->markAsRead();
        return back()->with('success', 'Notifikasi ditandai sebagai dibaca.');
    })->name('notifications.mark-read');
    
    Route::post('/notifications/mark-all-read', function() {
        auth()->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'Semua notifikasi ditandai sebagai dibaca.');
    })->name('notifications.mark-all-read');
});


// =======================================================================
// ============================ ROUTE TEST ===============================
// =======================================================================
Route::get('/hello', function () {
    return "Halo, ini halaman percobaan route!";
});


// =============================
// AUTH BREEZE
// =============================
require __DIR__ . '/auth.php';
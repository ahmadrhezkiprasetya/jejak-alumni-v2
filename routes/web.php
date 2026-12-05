<?php

use App\Http\Controllers\Admin\AlumniController as AdminAlumniController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\JobController as AdminJobController;
use App\Http\Controllers\Admin\JurusanController as AdminJurusanController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TestimonialController;
use Illuminate\Support\Facades\Route;

//beranda 
Route::get('/', [HomeController::class, 'index'])->name('home');

 //daftar //register //login //logout //password //akun 
Route::controller(AuthController::class)->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/register', 'showRegister')->name('register');
        Route::post('/register', 'register')->name('register.store');
        Route::get('/login', 'showLogin')->name('login');
        Route::post('/login', 'login')->name('login.authenticate');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', 'logout')->name('logout');
        Route::get('/ubah-password', 'editPassword')->name('password.edit');
        Route::put('/ubah-password', 'updatePassword')->name('password.update');
    });
});

 //profil //verifikasi //karier //akun 
Route::middleware(['auth', 'role:alumni'])->controller(ProfileController::class)->group(function () {
    Route::get('/menunggu-verifikasi', 'status')->name('alumni.status');
    Route::get('/profil', 'edit')->name('profile.edit');
    Route::put('/profil', 'update')->name('profile.update');

    Route::middleware('alumni.verified')->group(function () {
        Route::get('/profil/karier/create', 'createCareer')->name('career.create');
        Route::post('/profil/karier', 'storeCareer')->name('career.store');
        Route::get('/profil/karier/{career}/edit', 'editCareer')->name('career.edit');
        Route::match(['put', 'patch'], '/profil/karier/{career}', 'updateCareer')->name('career.update');
        Route::delete('/profil/karier/{career}', 'destroyCareer')->name('career.destroy');
    });
});

 //event //tiket //qrcode //testimoni //lowongan 
Route::middleware(['auth', 'role:alumni', 'alumni.verified'])->group(function () {
    Route::controller(EventController::class)->group(function () {
        Route::get('/event', 'index')->name('events.index');
        Route::get('/event/{event:slug}', 'show')->name('events.show');
        Route::post('/event/{event}/daftar', 'register')->name('events.register');
        Route::delete('/event/{event}/daftar', 'cancel')->name('events.cancel');
        Route::get('/tiket/{registration}', 'ticket')->name('tickets.show');
    });

    Route::controller(TestimonialController::class)->group(function () {
        Route::get('/testimoni', 'index')->name('testimonials.index');
        Route::get('/testimoni/buat', 'index')->name('testimonials.create');
        Route::post('/testimoni/buat', 'store')->name('testimonials.store');
    });

    //lowongan //rekomendasi kerja
    Route::controller(JobController::class)->group(function () {
        Route::get('/lowongan', 'index')->name('jobs.index');
        Route::get('/lowongan/buat', 'create')->name('jobs.create');
        Route::post('/lowongan', 'store')->name('jobs.store');
        Route::get('/lowongan/{job}/edit', 'edit')->name('jobs.edit');
        Route::match(['put', 'patch'], '/lowongan/{job}', 'update')->name('jobs.update');
        Route::delete('/lowongan/{job}', 'destroy')->name('jobs.destroy');
        Route::get('/lowongan/{job}', 'show')->name('jobs.show');
    });
});

// //direktori 
Route::middleware(['auth', 'role:alumni,admin', 'alumni.verified'])->controller(DirectoryController::class)->group(function () {
    Route::get('/direktori', 'index')->name('directory.index');
    Route::get('/direktori/{profile}', 'show')->name('directory.show');
});

// //admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // //dashboard //chart
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // //verifikasi //export //search
    Route::controller(AdminAlumniController::class)->group(function () {
        Route::get('/verifikasi', 'verificationIndex')->name('verifikasi.index');
        Route::post('/verifikasi/{profile}/setuju', 'approve')->name('verifikasi.approve');
        Route::post('/verifikasi/{profile}/tolak', 'reject')->name('verifikasi.reject');
        Route::get('/alumni', 'index')->name('alumni.index');
        Route::patch('/alumni/{profile}/prestasi', 'updatePrestasi')->name('alumni.prestasi'); //alumni berprestasi
        Route::get('/alumni/export/excel', 'exportExcel')->name('alumni.export.excel');
        Route::get('/alumni/export/pdf', 'exportPdf')->name('alumni.export.pdf');
    });

    // //jurusan
    Route::resource('/jurusan', AdminJurusanController::class)->except(['show']);

    // //event //checkin //qrcode
    Route::resource('/event', AdminEventController::class);
    Route::controller(AdminEventController::class)->group(function () {
        Route::patch('/event/{event}/peserta/{registration}', 'updateAttendance')->name('event.peserta.status');
        Route::get('/event/{event}/peserta/export/excel', 'exportPeserta')->defaults('format', 'excel')->name('event.peserta.excel');
        Route::get('/event/{event}/peserta/export/pdf', 'exportPeserta')->defaults('format', 'pdf')->name('event.peserta.pdf');
        Route::get('/checkin/{kode_tiket}', 'checkin')->name('checkin');
    });

    // //testimoni
    Route::controller(AdminTestimonialController::class)->group(function () {
        Route::get('/testimoni', 'index')->name('testimoni.index');
        Route::patch('/testimoni/{testimonial}', 'update')->name('testimoni.update');
    });

    // //lowongan
    Route::resource('/lowongan', AdminJobController::class)->except(['show']);
});

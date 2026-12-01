<?php

use App\Http\Controllers\Admin\AlumniController as AdminAlumniController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\JobController as AdminJobController;
use App\Http\Controllers\Admin\JurusanController as AdminJurusanController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\VerificationController as AdminVerificationController;
use App\Http\Controllers\AlumniStatusController;
use App\Http\Controllers\CareerHistoryController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventRegistrationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

//beranda
Route::get('/', [HomeController::class, 'index'])->name('home');

//daftar //register //login //akun
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
});

//logout //password //akun
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/ubah-password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/ubah-password', [PasswordController::class, 'update'])->name('password.update');
});

//profil //verifikasi //akun
Route::middleware(['auth', 'role:alumni'])->group(function () {
    Route::get('/menunggu-verifikasi', [AlumniStatusController::class, 'index'])->name('alumni.status');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

//karier //event //tiket //testimoni //lowongan
Route::middleware(['auth', 'role:alumni', 'alumni.verified'])->group(function () {
    Route::resource('/profil/karier', CareerHistoryController::class)
        ->names('career')
        ->parameters(['karier' => 'career'])
        ->except(['index', 'show']);

    Route::get('/event', [EventController::class, 'index'])->name('events.index');
    Route::get('/event/{event:slug}', [EventController::class, 'show'])->name('events.show');
    Route::post('/event/{event}/daftar', [EventRegistrationController::class, 'store'])->name('events.register');
    Route::delete('/event/{event}/daftar', [EventRegistrationController::class, 'destroy'])->name('events.cancel');
    Route::get('/tiket/{registration}', [TicketController::class, 'show'])->name('tickets.show');

    Route::get('/testimoni', [TestimonialController::class, 'index'])->name('testimonials.index');
    Route::get('/testimoni/buat', [TestimonialController::class, 'index'])->name('testimonials.create');
    Route::post('/testimoni/buat', [TestimonialController::class, 'store'])->name('testimonials.store');

    Route::get('/lowongan', [JobController::class, 'index'])->name('jobs.index');
    Route::get('/lowongan/{job}', [JobController::class, 'show'])->name('jobs.show');
});

//direktori
Route::middleware(['auth', 'role:alumni,admin', 'alumni.verified'])->group(function () {
    Route::get('/direktori', [DirectoryController::class, 'index'])->name('directory.index');
    Route::get('/direktori/{profile}', [DirectoryController::class, 'show'])->name('directory.show');
});

//admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/verifikasi', [AdminVerificationController::class, 'index'])->name('verifikasi.index');
    Route::post('/verifikasi/{profile}/setuju', [AdminVerificationController::class, 'approve'])->name('verifikasi.approve');
    Route::post('/verifikasi/{profile}/tolak', [AdminVerificationController::class, 'reject'])->name('verifikasi.reject');

    Route::resource('/jurusan', AdminJurusanController::class)->except(['show']);

    Route::get('/alumni', [AdminAlumniController::class, 'index'])->name('alumni.index');
    Route::get('/alumni/export/excel', [AdminAlumniController::class, 'exportExcel'])->name('alumni.export.excel');
    Route::get('/alumni/export/pdf', [AdminAlumniController::class, 'exportPdf'])->name('alumni.export.pdf');

    Route::resource('/event', AdminEventController::class);
    Route::patch('/event/{event}/peserta/{registration}', [AdminEventController::class, 'updateAttendance'])->name('event.peserta.status');
    Route::get('/event/{event}/peserta/export/excel', [AdminEventController::class, 'exportPeserta'])->defaults('format', 'excel')->name('event.peserta.excel');
    Route::get('/event/{event}/peserta/export/pdf', [AdminEventController::class, 'exportPeserta'])->defaults('format', 'pdf')->name('event.peserta.pdf');
    Route::get('/checkin/{kode_tiket}', [AdminEventController::class, 'checkin'])->name('checkin');

    Route::get('/testimoni', [AdminTestimonialController::class, 'index'])->name('testimoni.index');
    Route::patch('/testimoni/{testimonial}', [AdminTestimonialController::class, 'update'])->name('testimoni.update');

    Route::resource('/lowongan', AdminJobController::class)->except(['show']);
});

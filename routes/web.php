<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\MentorController as AdminMentorController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\PageContentController;

// Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Appointment Booking
Route::post('/appointment', [AppointmentController::class, 'store'])->name('appointment.store');

// Authentication Routes
Auth::routes();

Route::get('/home', function () {
    return redirect('/admin');
})->middleware('auth')->name('home');

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // Mentor Management
    Route::resource('mentors', AdminMentorController::class)->names([
        'index' => 'admin.mentors.index',
        'create' => 'admin.mentors.create',
        'store' => 'admin.mentors.store',
        'show' => 'admin.mentors.show',
        'edit' => 'admin.mentors.edit',
        'update' => 'admin.mentors.update',
        'destroy' => 'admin.mentors.destroy',
    ]);
    
    // Appointment Management
    Route::resource('appointments', AdminAppointmentController::class)->except(['create', 'store', 'edit'])->names([
        'index' => 'admin.appointments.index',
        'show' => 'admin.appointments.show',
        'update' => 'admin.appointments.update',
        'destroy' => 'admin.appointments.destroy',
    ]);
    
    // Page Content Management
    Route::resource('page-contents', PageContentController::class)->except(['show'])->names([
        'index' => 'admin.page-contents.index',
        'create' => 'admin.page-contents.create',
        'store' => 'admin.page-contents.store',
        'edit' => 'admin.page-contents.edit',
        'update' => 'admin.page-contents.update',
        'destroy' => 'admin.page-contents.destroy',
    ]);
    
    // Events Management
    Route::resource('events', \App\Http\Controllers\Admin\EventController::class)->except(['show'])->names([
        'index' => 'admin.events.index',
        'create' => 'admin.events.create',
        'store' => 'admin.events.store',
        'edit' => 'admin.events.edit',
        'update' => 'admin.events.update',
        'destroy' => 'admin.events.destroy',
    ]);
    
    // Activities Management
    Route::resource('activities', \App\Http\Controllers\Admin\ActivityController::class)->except(['show'])->names([
        'index' => 'admin.activities.index',
        'create' => 'admin.activities.create',
        'store' => 'admin.activities.store',
        'edit' => 'admin.activities.edit',
        'update' => 'admin.activities.update',
        'destroy' => 'admin.activities.destroy',
    ]);
    
    // News Management
    Route::resource('news', \App\Http\Controllers\Admin\NewsController::class)->except(['show'])->names([
        'index' => 'admin.news.index',
        'create' => 'admin.news.create',
        'store' => 'admin.news.store',
        'edit' => 'admin.news.edit',
        'update' => 'admin.news.update',
        'destroy' => 'admin.news.destroy',
    ]);
    
    // Services Management
    Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class)->except(['show'])->names([
        'index' => 'admin.services.index',
        'create' => 'admin.services.create',
        'store' => 'admin.services.store',
        'edit' => 'admin.services.edit',
        'update' => 'admin.services.update',
        'destroy' => 'admin.services.destroy',
    ]);
});

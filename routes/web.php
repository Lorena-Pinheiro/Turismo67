<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ModerationController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/statistics', [DashboardController::class, 'statistics'])->name('dashboard.statistics');

    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');

    Route::post('/events/{event}/approve', [ModerationController::class, 'approve'])->name('events.approve');
    Route::post('/events/{event}/reject', [ModerationController::class, 'reject'])->name('events.reject');

    Route::post('/admin/curators', [AdminController::class, 'storeCurator'])->name('admin.curators.store');
    Route::patch('/admin/curators/{user}/toggle', [AdminController::class, 'toggleCurator'])->name('admin.curators.toggle');
    Route::post('/admin/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::patch('/admin/categories/{category}/toggle', [AdminController::class, 'toggleCategory'])->name('admin.categories.toggle');
    Route::delete('/admin/categories/{category}', [AdminController::class, 'destroyCategory'])->name('admin.categories.destroy');
    Route::patch('/admin/events/{event}/featured', [AdminController::class, 'toggleFeatured'])->name('admin.events.featured');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';

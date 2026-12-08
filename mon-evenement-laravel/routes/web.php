<?php
use Illuminate\\Support\\Facades\\Route;
use App\\Http\\Controllers\\EventController;
use App\\Http\\Controllers\\DashboardController;
Route::get('/', [DashboardController::class, 'index'])->name('home');
Route::get('/evenements', [EventController::class, 'index'])->name('events.index');
Route::get('/evenements/creer', [EventController::class, 'create'])->name('events.create');
Route::post('/evenements', [EventController::class, 'store'])->name('events.store');
Route::get('/evenements/{event}', [EventController::class, 'show'])->name('events.show');
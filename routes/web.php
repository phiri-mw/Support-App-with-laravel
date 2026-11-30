<?php

use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

// Route::view('/', 'welcome')->name('home');

Route::get('/', [TicketController::class, 'index'])->name('home');
Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');

// Route::resource('tickets', TicketController::class);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/tickets/status', [TicketController::class, 'view'])->name('tickets.status');
    Route::get('/tickets/status', [TicketController::class, 'view'])->name('tickets.status');
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';

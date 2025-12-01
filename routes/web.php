<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PluggyController;
use App\Livewire\Dashboard;

Route::get('/pluggy', [PluggyController::class, 'index']);
Route::get('/pluggy/token', [PluggyController::class, 'token']);
Route::get('/pluggy/{itemId}/accounts', [PluggyController::class, 'accounts']);
Route::get('/', [Dashboard::class, 'render'])->name('dashboard');

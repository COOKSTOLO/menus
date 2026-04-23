<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

Route::get('/',        [MenuController::class, 'home'])->name('home');
Route::get('/income',  [MenuController::class, 'income'])->name('income');
Route::get('/expenses',[MenuController::class, 'expenses'])->name('expenses');
Route::get('/reports', [MenuController::class, 'reports'])->name('reports');

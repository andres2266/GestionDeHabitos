<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\HabitLogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {return redirect()->route('login');});

Route::get('/home', function () {return view('home');})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::post('/login', [AuthController::class, 'login'])->name('login.store');

Route::post('/habits', [HabitController::class, 'store'])->name('habits.store');

Route::get('/habits/create', [HabitController::class, 'create'])->name('habits.create');

Route::get('/habits', [HabitController::class, 'index'])->name('habits.index');

Route::post('/habits/{habit}/complete', [HabitLogController::class, 'store'])->name('habits.complete');

Route::delete('/habits/{habit}', [HabitController::class, 'destroy'])->name('habits.destroy');

Route::get('/habits/{habit}/edit', [HabitController::class, 'edit'])->name('habits.edit');

Route::put('/habits/{habit}', [HabitController::class, 'update'])->name('habits.update');

Route::get('/statistics', [HabitController::class, 'statistics'])->name('habits.statistics');


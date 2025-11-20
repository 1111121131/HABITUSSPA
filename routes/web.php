<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ConsultationReplyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');


Route::get('/contactanos', function () {
    return view('contactanos');
})->name('contactanos');


Route::get('/quienes_somos', function () {
    return view('quienes_somos');
})->name('quienes_somos');


Route::get('/servicios', function () {
    return view('servicios');
})->name('servicios');

Route::post('/contactanos', [ConsultationController::class, 'store'])->name('contactanos.store');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.perform');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/consultations/{consultation}/reply', [ConsultationReplyController::class, 'create'])
        ->name('dashboard.consultations.reply');
    Route::post('/dashboard/consultations/{consultation}/reply', [ConsultationReplyController::class, 'store'])
        ->name('dashboard.consultations.reply.send');
});

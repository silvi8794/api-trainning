<?php

use App\Http\Controllers\Web\AttendanceController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\LoginController;
use App\Http\Controllers\Web\PaymentController as WebPaymentController;
use App\Http\Controllers\Web\StudentController as WebStudentController;
use Arcanedev\LogViewer\Http\Controllers\LogViewerController;
use App\Http\Controllers\Web\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/socios', [WebStudentController::class, 'index'])->name('students.index');
    Route::get('/socios/nuevo', [WebStudentController::class, 'create'])->name('students.create');
    Route::post('/socios', [WebStudentController::class, 'store'])->name('students.store');

    Route::get('/pagos', [WebPaymentController::class, 'index'])->name('payments.web.index');
    Route::get('/pagos/nuevo', [WebPaymentController::class, 'create'])->name('payments.web.create');
    Route::post('/pagos', [WebPaymentController::class, 'store'])->name('payments.web.store');

    Route::post('/asistencia/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.checkin');

    // Solo admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/usuarios', [UserController::class, 'index'])->name('users.index');
        Route::get('/usuarios/nuevo', [UserController::class, 'create'])->name('users.create');
        Route::post('/usuarios', [UserController::class, 'store'])->name('users.store');
    });

    Route::get('log-viewer', [LogViewerController::class, 'index']);
});
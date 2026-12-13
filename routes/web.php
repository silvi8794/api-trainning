<?php

use App\Http\Controllers\Web\AttendanceController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\PaymentController as WebPaymentController;
use App\Http\Controllers\Web\StudentController as WebStudentController;
use Arcanedev\LogViewer\Http\Controllers\LogViewerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/socios', [WebStudentController::class, 'index'])->name('students.index');
Route::get('/socios/nuevo', [WebStudentController::class, 'create'])->name('students.create');
Route::post('/socios', [WebStudentController::class, 'store'])->name('students.store');

Route::get('/pagos', [WebPaymentController::class, 'index'])->name('payments.web.index');
Route::get('/pagos/nuevo', [WebPaymentController::class, 'create'])->name('payments.web.create');
Route::post('/pagos', [WebPaymentController::class, 'store'])->name('payments.web.store');

Route::post('/asistencia/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.checkin');

Route::get('log-viewer', [LogViewerController::class, 'index']);

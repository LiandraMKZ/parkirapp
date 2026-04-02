<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TarifController;
use App\Http\Controllers\Admin\KendaraanController;
use App\Http\Controllers\Admin\LogAktivitasController;
use App\Http\Controllers\Petugas\VehicleInputController;
use App\Http\Controllers\Petugas\TransaksiController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;

Route::get('/', function () {
    return redirect('/login');
});
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'loginProcess']);

Route::get('/logout', [AuthController::class, 'logout']);


Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard']);
Route::get('/admin/dashboard', [AdminDashboard::class,'index'])->name('admin.dashboard');
Route::post('/area/store', [AreaController::class, 'store'])->name('area.store');
Route::post('/area/update/{id}', [AreaController::class, 'update']);

Route::get('/petugas/dashboard', [DashboardController::class, 'petugasDashboard']);

Route::middleware(['web'])->prefix('owner')->group(function () {
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('owner.dashboard');
    Route::get('/report', [OwnerDashboardController::class, 'report'])->name('owner.report');
});

Route::middleware(['web', 'check.admin'])->prefix('admin')->group(function () {
    Route::resource('users', UserController::class);
    Route::resource('tarif', TarifController::class);
    Route::resource('kendaraan', KendaraanController::class);
    Route::get('logs', [LogAktivitasController::class, 'index'])->name('logs.index');
});

Route::middleware(['web', 'check.petugas'])->prefix('petugas')->group(function () {
    Route::get('/input-kendaraan', [VehicleInputController::class, 'inputVehicle'])->name('petugas.input');
    Route::post('/input-kendaraan', [VehicleInputController::class, 'storeVehicle'])->name('petugas.store');
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('petugas.transaksi');
    Route::get('/checkout/{id}', [TransaksiController::class, 'checkout'])->name('petugas.checkout');
    Route::post('/checkout/{id}/confirm', [TransaksiController::class, 'confirmCheckout'])->name('petugas.confirmCheckout');
    Route::get('/struk/{id}', [TransaksiController::class, 'struk'])->name('petugas.struk');
});


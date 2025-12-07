<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\EmployeeController;

// 1. Halaman Depan langsung arahkan ke Form Gaji
Route::get('/', function () {
    return redirect()->route('payroll.create');
});

// 2. Route Staff (TANPA Middleware Auth/Login dulu)
Route::get('/payroll/calculate', [PayrollController::class, 'create'])->name('payroll.create');
Route::post('/payroll/store', [PayrollController::class, 'store'])->name('payroll.store');
Route::get('/payroll/{id}/pdf', [PayrollController::class, 'exportPdf'])->name('payroll.pdf');

// 3. Route Supervisor
Route::get('/supervisor/approval', [PayrollController::class, 'indexSupervisor'])->name('supervisor.index');
Route::post('/supervisor/approve/{id}', [PayrollController::class, 'approve'])->name('supervisor.approve');

// 4. Route untuk Tambah Karyawan
Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
Route::post('/employees/store', [EmployeeController::class, 'store'])->name('employees.store');
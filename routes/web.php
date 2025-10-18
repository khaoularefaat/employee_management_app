<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\UserController;



Route::middleware('guest')->group(function(){
    Route::get('admin/login',[UserController::class,'showLoginForm'])->name('login');
Route::post('admin/auth',[UserController::class,'login'])->name('auth');
});


Route::middleware('auth')->group(function(){
    Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');
    Route::post('admin/logout',[UserController::class,'logout'])->name('logout');
    Route::resource('employees',EmployeeController::class);
    Route::get('employee/{employee}/pdf',[EmployeeController::class,'download'])->name('employee.pdf');
    Route::get('holiday/{holiday}/pdf',[HolidayController::class,'download'])->name('holiday.pdf');
    Route::resource('attendances',AttendanceController::class)->except(['show']);
    Route::resource('holidays',HolidayController::class);
});
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuditController;
use App\Http\Controllers\HazardController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hazard', [HazardController::class, 'index'])->name('hazard.index');
Route::get('/hazard/create', [HazardController::class, 'create'])->name('hazard.create');
Route::post('/hazard', [HazardController::class, 'store'])->name('hazard.store');

use App\Http\Controllers\AuditFormController;

Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');
Route::get('/audit/create', [AuditController::class, 'create'])->name('audit.create');
Route::post('/audit/store', [AuditController::class, 'store'])->name('audit.store');


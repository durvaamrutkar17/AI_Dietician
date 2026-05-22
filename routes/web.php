<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DietitianController;

Route::get('/', [ReportController::class, 'index'])->name('home');
Route::post('/store-report', [ReportController::class, 'store'])->name('report.store');
Route::get('/database', [ReportController::class, 'allReports'])->name('report.database');
Route::get('/report/{id}', [ReportController::class, 'show'])->name('report.show');

Route::get('/dietitian', [DietitianController::class, 'index'])->name('dietitian.index');
Route::post('/dietitian/process', [DietitianController::class, 'process'])->name('dietitian.process');
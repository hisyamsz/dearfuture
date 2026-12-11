<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DearFutureController;
use Illuminate\Support\Facades\Route;

// Public routes (exact PRD sitemap)
Route::get('/', [DearFutureController::class, 'home'])->name('home');
Route::get('/write', [DearFutureController::class, 'write'])->name('write');
Route::post('/write', [DearFutureController::class, 'store'])->name('write.store');
Route::get('/verify/{code}', [DearFutureController::class, 'verify'])->name('verify');
Route::post('/verify/{code}/confirm', [DearFutureController::class, 'confirmVerify'])->name('verify.confirm');
Route::get('/manage/{code}', [DearFutureController::class, 'manage'])->name('manage');
Route::post('/manage/{code}', [DearFutureController::class, 'updateManage'])->name('manage.update');
Route::get('/open/{code}', [DearFutureController::class, 'open'])->name('open');
Route::get('/preferences/{code}', [DearFutureController::class, 'preferences'])->name('preferences');
Route::post('/preferences/{code}', [DearFutureController::class, 'confirmPreferences'])->name('preferences.confirm');
Route::get('/report/{code}', [DearFutureController::class, 'report'])->name('report');
Route::post('/report/{code}', [DearFutureController::class, 'submitReport'])->name('report.submit');
Route::get('/how-it-works', [DearFutureController::class, 'howItWorks'])->name('how-it-works');
Route::get('/privacy', [DearFutureController::class, 'privacy'])->name('privacy');

// Content-blind Admin routes (login path configurable via ADMIN_PATH)
$adminLoginPath = trim((string) env('ADMIN_PATH', 'admin/login'), '/');

Route::get('/'.$adminLoginPath, [AdminController::class, 'login'])->name('admin.login');
Route::post('/'.$adminLoginPath, [AdminController::class, 'authenticate'])->name('admin.authenticate');
Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/deliveries', [AdminController::class, 'deliveries'])->name('admin.deliveries');
Route::get('/admin/moderation', [AdminController::class, 'moderation'])->name('admin.moderation');
Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');

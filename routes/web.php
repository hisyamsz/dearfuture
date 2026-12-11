<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDeliveriesController;
use App\Http\Controllers\Admin\AdminModerationController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\ManageLetterController;
use App\Http\Controllers\OpenLetterController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\RecipientSafetyController;
use App\Http\Controllers\VerifyLetterController;
use App\Http\Controllers\VerifySenderEmailController;
use App\Http\Controllers\WriteLetterController;
use Illuminate\Support\Facades\Route;

// Public routes (exact PRD sitemap)
Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/how-it-works', [PublicPageController::class, 'howItWorks'])->name('how-it-works');
Route::get('/privacy', [PublicPageController::class, 'privacy'])->name('privacy');

Route::get('/write', [WriteLetterController::class, 'create'])->name('write');
Route::post('/write', [WriteLetterController::class, 'store'])
    ->middleware('throttle:dearfuture-write')
    ->name('write.store');
Route::get('/write/sent', [WriteLetterController::class, 'sent'])->name('write.sent');

Route::get('/verify/{code}', [VerifyLetterController::class, 'show'])->name('verify');
Route::post('/verify/{code}/confirm', [VerifyLetterController::class, 'confirm'])
    ->middleware('throttle:dearfuture-actions')
    ->name('verify.confirm');

Route::get('/verify-email/{code}', [VerifySenderEmailController::class, 'show'])->name('verify-email');
Route::post('/verify-email/{code}/confirm', [VerifySenderEmailController::class, 'confirm'])
    ->middleware('throttle:dearfuture-actions')
    ->name('verify-email.confirm');

Route::get('/manage/canceled', [ManageLetterController::class, 'canceled'])->name('manage.canceled');
Route::get('/manage/{code}', [ManageLetterController::class, 'show'])->name('manage');
Route::get('/manage/{code}/countdown', [ManageLetterController::class, 'countdown'])->name('manage.countdown');
Route::post('/manage/{code}/recipient', [ManageLetterController::class, 'updateRecipient'])
    ->middleware('throttle:dearfuture-actions')
    ->name('manage.recipient');
Route::post('/manage/{code}/sender', [ManageLetterController::class, 'updateSender'])
    ->middleware('throttle:dearfuture-actions')
    ->name('manage.sender');
Route::post('/manage/{code}/cancel', [ManageLetterController::class, 'cancel'])
    ->middleware('throttle:dearfuture-actions')
    ->name('manage.cancel');

Route::get('/open/deleted', [OpenLetterController::class, 'deleted'])->name('open.deleted');
Route::get('/open/{code}', [OpenLetterController::class, 'show'])
    ->middleware('throttle:dearfuture-open')
    ->name('open');
Route::get('/open/{code}/photos/{photo}', [OpenLetterController::class, 'photo'])
    ->middleware('throttle:dearfuture-open')
    ->name('open.photo');
Route::post('/open/{code}/delete', [OpenLetterController::class, 'destroy'])
    ->middleware('throttle:dearfuture-actions')
    ->name('open.delete');

Route::get('/preferences/{code}', [RecipientSafetyController::class, 'preferences'])->name('preferences');
Route::post('/preferences/{code}', [RecipientSafetyController::class, 'confirmPreferences'])
    ->middleware('throttle:dearfuture-actions')
    ->name('preferences.confirm');
Route::get('/report/{code}', [RecipientSafetyController::class, 'report'])->name('report');
Route::post('/report/{code}', [RecipientSafetyController::class, 'submitReport'])
    ->middleware('throttle:dearfuture-actions')
    ->name('report.submit');

// Content-blind Admin routes (login path configurable via ADMIN_PATH)
$adminLoginPath = trim((string) config('dearfuture.admin_path', 'admin/login'), '/');

Route::get('/'.$adminLoginPath, [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/'.$adminLoginPath, [AdminAuthController::class, 'authenticate'])->name('admin.authenticate');
Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/deliveries', [AdminDeliveriesController::class, 'index'])->name('admin.deliveries');
Route::get('/admin/moderation', [AdminModerationController::class, 'index'])->name('admin.moderation');
Route::get('/admin/settings', [AdminSettingsController::class, 'index'])->name('admin.settings');

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventRequestController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Organizer\AuthController as OrganizerAuthController;
use App\Http\Controllers\Organizer\DashboardController as OrganizerDashboardController;
use App\Http\Controllers\Organizer\ProfileController as OrganizerProfileController;
use App\Http\Controllers\Organizer\RequestController as OrganizerRequestController;
use App\Http\Controllers\Organizer\ScheduleController as OrganizerScheduleController;

// ── Public ────────────────────────────────────────────────────
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/schedule', fn() => redirect()->route('admin.schedule.index'))->name('schedule.public');

// ── Organizer Auth ────────────────────────────────────────────
Route::prefix('portal')->name('organizer.')->group(function () {
    Route::get('/login',    [OrganizerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [OrganizerAuthController::class, 'login'])->name('login.submit');
    Route::post('/register',[OrganizerAuthController::class, 'register'])->name('register');
    Route::post('/logout',  [OrganizerAuthController::class, 'logout'])->name('logout');
});

// ── Organizer Portal (protected) ──────────────────────────────
Route::prefix('portal')->name('organizer.')->middleware('organizer.auth')->group(function () {
    Route::get('/',         [OrganizerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/schedule', [OrganizerScheduleController::class, 'index'])->name('schedule.index');
    Route::post('/schedule/check', [OrganizerScheduleController::class, 'check'])->name('schedule.check');
    Route::get('/requests', [OrganizerRequestController::class, 'index'])->name('requests.index');
    Route::post('/requests',[OrganizerRequestController::class, 'store'])->name('requests.store');
    Route::patch('/requests/{id}/cancel', [OrganizerRequestController::class, 'cancel'])->name('requests.cancel');
    Route::patch('/requests/{id}/reschedule', [OrganizerRequestController::class, 'reschedule'])->name('requests.reschedule');
    Route::post('/profile',  [OrganizerProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/password', [OrganizerProfileController::class, 'updatePassword'])->name('password.update');
    Route::post('/settings', [OrganizerProfileController::class, 'updateSettings'])->name('settings.update');
});

// ── Admin Auth (no middleware — these are the login/logout routes) ──
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout',[AuthController::class, 'logout'])->name('logout');
});

// Redirect /login → admin login
Route::get('/login', fn() => redirect()->route('admin.login'))->name('login');

// ── Admin Panel (protected by admin.auth middleware) ──────────
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Requests
    Route::prefix('requests')->name('requests.')->group(function () {
        Route::get('/',               [EventRequestController::class, 'index'])->name('index');
        Route::post('/',              [EventRequestController::class, 'store'])->name('store');
        Route::patch('/{id}/approve', [EventRequestController::class, 'approve'])->name('approve');
        Route::patch('/{id}/reject',  [EventRequestController::class, 'reject'])->name('reject');
    });

    // Schedule
    Route::prefix('schedule')->name('schedule.')->group(function () {
        Route::get('/',       [ScheduleController::class, 'index'])->name('index');
        Route::post('/',      [ScheduleController::class, 'store'])->name('store');
        Route::post('/check', [ScheduleController::class, 'check'])->name('check');
        Route::delete('/{id}',[ScheduleController::class, 'destroy'])->name('destroy');
    });

    // Logs
    Route::prefix('logs')->name('logs.')->group(function () {
        Route::get('/',       [ActivityLogController::class, 'index'])->name('index');
        Route::get('/export', [ActivityLogController::class, 'export'])->name('export');
        Route::delete('/',    [ActivityLogController::class, 'clear'])->name('clear');
    });

    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/',  [SettingsController::class, 'index'])->name('index');
        Route::post('/', [SettingsController::class, 'update'])->name('update');
    });

    // Accounts
    Route::prefix('accounts')->name('accounts.')->group(function () {
        Route::get('/',                       [AccountController::class, 'index'])->name('index');
        Route::post('/',                      [AccountController::class, 'store'])->name('store');
        Route::patch('/{id}',                 [AccountController::class, 'update'])->name('update');
        Route::patch('/{id}/toggle-active',   [AccountController::class, 'toggleActive'])->name('toggle');
        Route::patch('/{id}/reset-password',  [AccountController::class, 'resetPassword'])->name('reset-password');
        Route::delete('/{id}',                [AccountController::class, 'destroy'])->name('destroy');
    });

});

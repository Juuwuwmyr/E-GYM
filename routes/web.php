<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LiveSyncController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventRequestController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingsController;

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Organizer\AuthController as OrganizerAuthController;
use App\Http\Controllers\Organizer\DashboardController as OrganizerDashboardController;
use App\Http\Controllers\Organizer\ProfileController as OrganizerProfileController;
use App\Http\Controllers\Organizer\RequestController as OrganizerRequestController;
use App\Http\Controllers\Organizer\ScheduleController as OrganizerScheduleController;

// ── Public ────────────────────────────────────────────────────
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/schedule', fn() => redirect(url('/#schedule')))->name('schedule.public');

// ── Google OAuth ──────────────────────────────────────────────
Route::get('/auth/google', [GoogleController::class, 'redirect'])->middleware('throttle:20,1')->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->middleware('throttle:30,1')->name('auth.google.callback');

// ── Organizer Auth ────────────────────────────────────────────
Route::prefix('portal')->name('organizer.')->group(function () {
    Route::get('/login',    [OrganizerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [OrganizerAuthController::class, 'login'])->middleware('login.throttle')->name('login.submit');
    Route::post('/register',[OrganizerAuthController::class, 'register'])->middleware('throttle:5,1')->name('register');
    Route::post('/logout',  [OrganizerAuthController::class, 'logout'])->name('logout');
});

// ── Organizer Portal (protected) ──────────────────────────────
Route::prefix('portal')->name('organizer.')->middleware(['organizer.auth', 'session.timeout'])->group(function () {
    Route::get('/live-sync', [LiveSyncController::class, 'organizerSync'])->name('live-sync');
    Route::get('/',         [OrganizerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/schedule', [OrganizerScheduleController::class, 'index'])->name('schedule.index');
    Route::post('/schedule/check', [OrganizerScheduleController::class, 'check'])->middleware('throttle:30,1')->name('schedule.check');
    Route::get('/requests', [OrganizerRequestController::class, 'index'])->name('requests.index');
    Route::post('/requests',[OrganizerRequestController::class, 'store'])->middleware('throttle:15,1')->name('requests.store');
    Route::patch('/requests/{id}', [OrganizerRequestController::class, 'update'])->middleware('throttle:20,1')->name('requests.update');
    Route::patch('/requests/{id}/cancel', [OrganizerRequestController::class, 'cancel'])->middleware('throttle:15,1')->name('requests.cancel');
    Route::patch('/requests/{id}/reschedule', [OrganizerRequestController::class, 'reschedule'])->middleware('throttle:15,1')->name('requests.reschedule');
    Route::patch('/requests/{id}/archive', [OrganizerRequestController::class, 'archive'])->middleware('throttle:20,1')->name('requests.archive');
    Route::patch('/requests/{id}/restore', [OrganizerRequestController::class, 'restore'])->middleware('throttle:20,1')->name('requests.restore');
    Route::post('/profile',  [OrganizerProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/password', [OrganizerProfileController::class, 'updatePassword'])->middleware('throttle:6,1')->name('password.update');
    Route::post('/settings', [OrganizerProfileController::class, 'updateSettings'])->name('settings.update');
    Route::post('/push/subscribe',   [PushSubscriptionController::class, 'subscribe'])->middleware('throttle:20,1')->name('push.subscribe');
    Route::post('/push/unsubscribe', [PushSubscriptionController::class, 'unsubscribe'])->middleware('throttle:20,1')->name('push.unsubscribe');
    Route::post('/push/test',        [PushSubscriptionController::class, 'test'])->middleware('throttle:6,1')->name('push.test');
});

// ── Admin Auth (no middleware — these are the login/logout routes) ──
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('login.throttle')->name('login.submit');
    Route::post('/logout',[AuthController::class, 'logout'])->name('logout');
});

// Redirect /login → admin login
Route::get('/login', fn() => redirect()->route('admin.login'))->name('login');

// ── Admin Panel (protected by admin.auth middleware) ──────────
Route::prefix('admin')->name('admin.')->middleware(['admin.auth', 'session.timeout'])->group(function () {

    Route::get('/live-sync', [LiveSyncController::class, 'adminSync'])->name('live-sync');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Requests
    Route::prefix('requests')->name('requests.')->group(function () {
        Route::get('/',                [EventRequestController::class, 'index'])->name('index');
        Route::post('/',               [EventRequestController::class, 'store'])->name('store');
        Route::patch('/{id}/approve',  [EventRequestController::class, 'approve'])->name('approve');
        Route::patch('/{id}/reject',   [EventRequestController::class, 'reject'])->name('reject');
        Route::patch('/{id}/archive',  [EventRequestController::class, 'archive'])->name('archive');
        Route::patch('/{id}/restore',  [EventRequestController::class, 'restore'])->name('restore');
        Route::delete('/{id}',         [EventRequestController::class, 'destroy'])->name('destroy');
    });

    // Schedule
    Route::prefix('schedule')->name('schedule.')->group(function () {
        Route::get('/',               [ScheduleController::class, 'index'])->name('index');
        Route::post('/',              [ScheduleController::class, 'store'])->name('store');
        Route::patch('/{id}',         [ScheduleController::class, 'update'])->name('update');
        Route::post('/check',         [ScheduleController::class, 'check'])->middleware('throttle:30,1')->name('check');
        Route::patch('/{id}/archive', [ScheduleController::class, 'archive'])->name('archive');
        Route::patch('/{id}/restore', [ScheduleController::class, 'restore'])->name('restore');
        Route::delete('/{id}',        [ScheduleController::class, 'destroy'])->name('destroy');
    });

    // Logs
    Route::prefix('logs')->name('logs.')->group(function () {
        Route::get('/',       [ActivityLogController::class, 'index'])->name('index');
        Route::get('/export', [ActivityLogController::class, 'export'])->name('export');
        Route::delete('/',    [ActivityLogController::class, 'clear'])->middleware('admin.only')->name('clear');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/',       [ReportController::class, 'index'])->name('index');
        Route::get('/export', [ReportController::class, 'export'])->name('export');
    });

    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/',  [SettingsController::class, 'index'])->name('index');
        Route::post('/', [SettingsController::class, 'update'])->middleware('throttle:15,1')->name('update');
    });

    // Accounts (strictly admin role only)
    Route::prefix('accounts')->name('accounts.')->middleware('admin.only')->group(function () {
        Route::get('/',                       [AccountController::class, 'index'])->name('index');
        Route::post('/',                      [AccountController::class, 'store'])->name('store');
        Route::patch('/{id}',                 [AccountController::class, 'update'])->name('update');
        Route::patch('/{id}/toggle-active',   [AccountController::class, 'toggleActive'])->name('toggle');
        Route::patch('/{id}/reset-password',  [AccountController::class, 'resetPassword'])->middleware('throttle:10,1')->name('reset-password');
        Route::delete('/{id}',                [AccountController::class, 'destroy'])->name('destroy');
    });

    // Mobile Web Push subscriptions
    Route::prefix('push')->name('push.')->group(function () {
        Route::post('/subscribe',   [PushSubscriptionController::class, 'subscribe'])->middleware('throttle:20,1')->name('subscribe');
        Route::post('/unsubscribe', [PushSubscriptionController::class, 'unsubscribe'])->middleware('throttle:20,1')->name('unsubscribe');
        Route::post('/test',        [PushSubscriptionController::class, 'test'])->middleware('throttle:6,1')->name('test');
    });

});

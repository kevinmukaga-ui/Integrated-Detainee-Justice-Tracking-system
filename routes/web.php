<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourtAppearanceController;
use App\Http\Controllers\CourtCaseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DetaineeController;
use App\Http\Controllers\InteroperabilityController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReleaseController;
use App\Http\Controllers\RemandWatchController;
use App\Http\Controllers\TransferController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/quick-login', [AuthController::class, 'quickLogin'])->name('quick.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Detainees
    Route::resource('detainees', DetaineeController::class);
    Route::post('detainees/{detainee}/attach-case', [DetaineeController::class, 'attachCase'])->name('detainees.attach-case');

    // Court Cases
    Route::resource('cases', CourtCaseController::class)->parameters(['cases' => 'courtCase']);

    // Court Appearances & Production Schedules
    Route::resource('appearances', CourtAppearanceController::class)->only(['index', 'create', 'store']);
    Route::patch('appearances/{appearance}/outcome', [CourtAppearanceController::class, 'updateOutcome'])->name('appearances.outcome');
    Route::get('appearances-production-sheet', [CourtAppearanceController::class, 'printProductionSheet'])->name('appearances.sheet');

    // Constitutional Remand Watch (Article 23(6))
    Route::get('remand-watch', [RemandWatchController::class, 'index'])->name('remand-watch.index');
    Route::post('remand-watch/trigger-alerts', [RemandWatchController::class, 'triggerAlerts'])->name('remand-watch.trigger-alerts');

    // Transfers
    Route::resource('transfers', TransferController::class)->only(['index', 'store']);
    Route::patch('transfers/{transfer}/status', [TransferController::class, 'updateStatus'])->name('transfers.status');

    // Releases & Discharges
    Route::resource('releases', ReleaseController::class)->only(['index', 'store']);

    // Interoperability Simulation Hub (PMIS / ECCMIS / PROCAMIS)
    Route::get('interoperability', [InteroperabilityController::class, 'index'])->name('interop.index');
    Route::post('interoperability/sync-eccmis', [InteroperabilityController::class, 'syncEccmis'])->name('interop.sync-eccmis');
    Route::post('interoperability/sync-procamis', [InteroperabilityController::class, 'syncProcamis'])->name('interop.sync-procamis');
    Route::post('interoperability/sync-pmis', [InteroperabilityController::class, 'syncPmis'])->name('interop.sync-pmis');

    // Audit Trail
    Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');

    // Notifications
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
});

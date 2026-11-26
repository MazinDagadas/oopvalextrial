<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BorrowTransactionController;
use App\Http\Controllers\EquipmentCategoryController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserManagementController;
use App\Http\Middleware\EnsureUserIsActive;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', EnsureUserIsActive::class])->group(function () {
    Route::redirect('/borrowing', '/borrowings')->name('borrowing.home');

    // Master data
    Route::resource('equipment', EquipmentController::class)->except('show');
    Route::resource('categories', EquipmentCategoryController::class)->only(['index', 'store', 'update', 'destroy']);

    // Transactions
    Route::get('borrowings', [BorrowTransactionController::class, 'index'])->name('borrowings.index');
    Route::get('borrowings/create', [BorrowTransactionController::class, 'create'])->name('borrowings.create');
    Route::post('borrowings', [BorrowTransactionController::class, 'store'])->name('borrowings.store');
    Route::get('borrowings/{borrowing}', [BorrowTransactionController::class, 'show'])->name('borrowings.show');
    Route::post('borrowings/{borrowing}/approve', [BorrowTransactionController::class, 'approve'])->name('borrowings.approve');
    Route::post('borrowings/{borrowing}/reject', [BorrowTransactionController::class, 'reject'])->name('borrowings.reject');
    Route::post('borrowings/{borrowing}/issue', [BorrowTransactionController::class, 'issue'])->name('borrowings.issue');
    Route::post('borrowings/{borrowing}/return', [BorrowTransactionController::class, 'processReturn'])->name('borrowings.return');
    Route::post('borrowings/{borrowing}/cancel', [BorrowTransactionController::class, 'cancel'])->name('borrowings.cancel');
    Route::post('penalties/{penalty}/pay', [BorrowTransactionController::class, 'payPenalty'])->name('penalties.pay');

    // User management (admin) and oversight
    Route::resource('users', UserManagementController::class)->except(['show', 'destroy']);
    Route::patch('users/{user}/toggle', [UserManagementController::class, 'toggle'])->name('users.toggle');
    Route::get('reports/{type}', [ReportController::class, 'show'])->whereIn('type', ['activity', 'overdue'])->name('reports.show');
    Route::get('audit-trail', [AuditLogController::class, 'index'])->name('audit.index');
});

<?php

use App\Http\Controllers\ProfileController; // Thêm dòng này
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\PlannedTransactionController;
use App\Http\Controllers\MonthlyNoteController;

// Các route xác thực do Breeze tự động thêm vào
require __DIR__.'/auth.php';

// Bọc tất cả route cần bảo vệ vào đây
Route::middleware('auth')->group(function () {
    // === CÁC ROUTE CỦA ỨNG DỤNG TÀI CHÍNH ===
    Route::get('/', [TransactionController::class, 'index'])->name('dashboard');
    Route::resource('transactions', TransactionController::class);
    Route::get('/savings', [TransactionController::class, 'savingsReport'])->name('savings.report');
    Route::post('planned_transactions/{plannedTransaction}/pay', [PlannedTransactionController::class, 'pay'])->name('planned_transactions.pay');
    Route::resource('planned_transactions', PlannedTransactionController::class);
    Route::post('monthly-notes', [MonthlyNoteController::class, 'storeOrUpdate'])->name('monthly_notes.store');
    Route::resource('categories', CategoryController::class);
    Route::resource('payment_methods', PaymentMethodController::class);
    
    // === THÊM CÁC ROUTE PROFILE VÀO ĐÂY ===
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
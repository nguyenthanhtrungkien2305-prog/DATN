<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/dashboard/books', [DashboardController::class, 'index']);
// Route để xử lý việc áp dụng giảm giá hàng loạt
Route::post('/dashboard/apply-discount', [DashboardController::class, 'applyBulkDiscount'])->name('books.applyDiscount');
// Route cập nhật tồn kho cho từng sản phẩm
Route::post('/dashboard/books/{id}/update-stock', [DashboardController::class, 'updateStock'])->name('books.updateStock');
Route::get('/books', [BookController::class, 'index'])->name('books.index');
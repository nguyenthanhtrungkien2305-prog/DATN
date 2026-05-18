<?php

use App\Http\Controllers\Api\BookController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookInventoryController;

// THÊM DÒNG NÀY (Nên đặt lên trên các route /books khác nếu có)
Route::get('/books/best-sellers', [BookController::class, 'bestSellers']);

// Các route cũ của bạn vẫn giữ nguyên ở dưới
Route::get('/books', [BookController::class, 'index']);
Route::post('/books', [BookController::class, 'store']);

Route::get('/books/low-stock', [BookInventoryController::class, 'lowStock']);

// Khai báo các API cho Books
Route::get('/books', [BookController::class, 'index']);
Route::post('/books', [BookController::class, 'store']);
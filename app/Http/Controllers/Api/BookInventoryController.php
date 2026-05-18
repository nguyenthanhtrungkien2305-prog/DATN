<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookInventoryController extends Controller
{
    /**
     * GET /api/books/low-stock: Trả về sách có tồn kho < 10
     */
    public function lowStock()
    {
        $books = Book::where('stock', '=', 0)->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Danh sách sách cần nhập thêm hàng',
            'data' => $books
        ], 200);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
   public function index(Request $request)
{
    // 1. Nhận tham số từ URL (Mặc định sẽ sắp xếp theo ID giảm dần nếu không có)
    $sortBy = $request->query('sort_by', 'id'); 
    $sortDir = $request->query('sort_dir', 'desc');

    // 2. Truy vấn Database kết hợp sắp xếp
    $books = Book::with('category')->orderBy($sortBy, $sortDir)->get();

    // 3. Logic tính giá sau khi giảm (giữ nguyên)
    $books->map(function ($book) {
        $book->final_price = $book->discount > 0 
            ? $book->price - ($book->price * $book->discount / 100) 
            : $book->price;
        return $book;
    });

    // 4. Trả về View kèm theo các biến trạng thái sắp xếp hiện tại
    return view('dashboard.books', compact('books', 'sortBy', 'sortDir'));
}

// Hàm xử lý áp dụng giảm giá cho các sản phẩm được chọn
public function applyBulkDiscount(Request $request)
{
    $request->validate([
        'discount_value' => 'required|numeric|min:0|max:100',
        'product_ids' => 'required|array'
    ]);

    // Cập nhật discount cho các ID được chọn
    Book::whereIn('id', $request->product_ids)
        ->update(['discount' => $request->discount_value]);

    return back()->with('success', 'Đã áp dụng giảm giá thành công!');
}
// Hàm xử lý cập nhật số lượng tồn kho
    public function updateStock(Request $request, $id)
    {
        // Kiểm tra dữ liệu đầu vào (phải là số nguyên và lớn hơn hoặc bằng 0)
        $request->validate([
            'stock' => 'required|integer|min:0'
        ]);

        // Tìm sách và cập nhật
        $book = Book::findOrFail($id);
        $book->update(['stock' => $request->stock]);

        return back()->with('success', 'Đã cập nhật tồn kho cho sách: ' . $book->title);
    }
}

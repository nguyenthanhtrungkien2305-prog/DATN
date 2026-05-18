<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * GET /api/books: Trả về danh sách sách kèm tên danh mục
     */
    public function index()
    {
        // Lấy toàn bộ sách cùng với thông tin category liên kết (Eager Loading)
        $books = Book::with('category')->get();

        // Tùy chỉnh dữ liệu trả về để có trường 'category_name' như yêu cầu
        $formattedBooks = $books->map(function ($book) {
            return [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'price' => $book->price,
                'image' => $book->image,
                'category_id' => $book->category_id,
                'category_name' => $book->category ? $book->category->name : null, // Lấy tên danh mục
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $formattedBooks
        ], 200);
    }

    /**
     * POST /api/books: Thêm mới một quyển sách
     */
    public function store(Request $request)
    {
        // Validate dữ liệu theo yêu cầu
        $validatedData = $request->validate([
            'title' => 'required|string|max:255', // Tiêu đề không được trống
            'price' => 'required|numeric',         // Giá phải là số
            'author' => 'required|string|max:255', // Tác giả (thường bắt buộc khi lưu DB)
            'category_id' => 'required|exists:categories,id', // Phải thuộc về 1 danh mục có thật
            'image' => 'nullable|string'
        ]);

        // Tạo sách mới
        $book = Book::create($validatedData);

        return response()->json([
            'status' => 'success',
            'message' => 'Thêm sách thành công!',
            'data' => $book
        ], 201); // 201 là HTTP status code cho việc tạo mới thành công
    }
    /**
     * GET /api/books/best-sellers: Trả về Top sách bán chạy nhất
     */
    public function bestSellers()
    {
        // Lấy Top 5 sách có lượt bán cao nhất (sắp xếp giảm dần), kèm thông tin danh mục
        $books = Book::with('category')
                     ->orderBy('sold_count', 'desc')
                     ->take(5) // Bạn có thể đổi số 5 thành 10 tùy ý
                     ->get();

        // Tùy chỉnh dữ liệu trả về cho đẹp và tính luôn giá khuyến mãi
        $formattedBooks = $books->map(function ($book) {
            return [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'price' => $book->price,
                'discount' => $book->discount,
                // Trả về luôn giá đã tính chiết khấu cho Frontend dễ hiển thị
                'final_price' => $book->price - ($book->price * $book->discount / 100), 
                'sold_count' => $book->sold_count,
                'image' => $book->image,
                'category_name' => $book->category ? $book->category->name : null,
            ];
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Top 5 sách bán chạy nhất',
            'data' => $formattedBooks
        ], 200);
    }
}

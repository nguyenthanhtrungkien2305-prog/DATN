<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class OrderController extends Controller
{
    // Hàm hiển thị giao diện đặt hàng
    public function create()
    {
        // Lấy toàn bộ danh mục và sản phẩm từ Database
        $categories = Category::all();
        $products = Product::all(); 

        // Tạm thời tạo dữ liệu Topping ảo (Do chúng ta chưa làm bảng Topping trong DB)
        $toppings = [
            (object)['id' => 1, 'name' => 'Trân Châu Trắng', 'price' => 5000, 'icon_path' => ''],
            (object)['id' => 2, 'name' => 'Thạch Phô Mai', 'price' => 10000, 'icon_path' => ''],
            (object)['id' => 3, 'name' => 'Pudding Trứng', 'price' => 8000, 'icon_path' => ''],
        ];

        // Truyền dữ liệu ra màn hình View
        return view('orders.create', compact('categories', 'products', 'toppings'));
    }

    // Hàm xử lý khi bấm nút "Thanh Toán" (Chúng ta sẽ code sau)
    public function store(Request $request)
    {
        // Logic lưu vào DB sẽ viết ở đây
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'title' => 'Lập trình Laravel 10 Thực Chiến',
                'author' => 'Nguyễn Developer',
                'price' => 250000,
                'discount' => 0,    // Không giảm giá
                'stock' => 15,      // Tồn kho an toàn
                'sold_count' => 450,
                'category_id' => 1,
                'image' => 'https://picsum.photos/200/300?random=1'
            ],
            [
                'title' => 'Clean Code - Mã Sạch',
                'author' => 'Robert C. Martin',
                'price' => 380000,
                'discount' => 10,   // Giảm giá 10%
                'stock' => 3,       // Cố tình để < 5 để test chữ ĐỎ
                'sold_count' => 890,
                'category_id' => 1,
                'image' => 'https://picsum.photos/200/300?random=2'
            ],
            [
                'title' => 'Dế Mèn Phiêu Lưu Ký',
                'author' => 'Tô Hoài',
                'price' => 85000,
                'discount' => 5,    // Giảm nhẹ 5%
                'stock' => 50,      // Tồn kho nhiều
                'sold_count' => 1200, // Bán cực chạy -> Sẽ lên đầu danh sách
                'category_id' => 3, // Giả sử id 3 là Văn học
                'image' => 'https://picsum.photos/200/300?random=3'
            ],
            [
                'title' => 'Tâm lý học tội phạm',
                'author' => 'Stanton Samenow',
                'price' => 210000,
                'discount' => 15,   // Giảm mạnh 15%
                'stock' => 25,
                'sold_count' => 340,
                'category_id' => 2, // Giả sử id 2 là Tâm lý
                'image' => 'https://picsum.photos/200/300?random=4'
            ],
            [
                'title' => 'Kinh tế học hài hước',
                'author' => 'Steven D. Levitt',
                'price' => 150000,
                'discount' => 0,
                'stock' => 1,       // Cố tình để 1 cuốn (Sắp hết hàng)
                'sold_count' => 120,
                'category_id' => 4, // Kinh tế
                'image' => 'https://picsum.photos/200/300?random=5'
            ],
             [
                'title' => 'Đắc Nhân Tâm',
                'author' => 'Dale Carnegie',
                'price' => 95000,
                'discount' => 20,
                'stock' => 0,       // Hết hàng hoàn toàn
                'sold_count' => 5000,
                'category_id' => 2,
                'image' => 'https://picsum.photos/200/300?random=6'
            ]
        ];

        // Xóa dữ liệu cũ (nếu có) để tránh trùng lặp khi chạy lại nhiều lần
        Book::truncate(); 

        // Chèn dữ liệu mới vào DB
        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
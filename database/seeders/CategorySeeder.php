<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {
    $categories = ['Lập trình', 'Kinh tế', 'Văn học', 'Kỹ năng', 'Ngoại ngữ', 'Khoa học', 'Lịch sử', 'Tâm lý', 'Nghệ thuật', 'Truyện tranh'];
    foreach ($categories as $cat) {
        \App\Models\Category::create(['name' => $cat, 'description' => 'Mô tả cho ' . $cat]);
    }
}
}

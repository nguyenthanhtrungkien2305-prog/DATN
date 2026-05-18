<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // Các cột cho phép fill data (Hãy đảm bảo có đủ các cột bạn đang dùng)
    protected $fillable = ['title', 'author', 'price', 'discount', 'stock', 'category_id', 'image'];

    // BỔ SUNG ĐOẠN NÀY: Mối quan hệ 1-N (Một sách thuộc về một danh mục)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
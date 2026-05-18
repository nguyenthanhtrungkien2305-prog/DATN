<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('books', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('author');
        $table->double('price');
        $table->string('image')->nullable();
        $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
        
        // 2 CỘT MỚI CỦA ĐỀ 3 CẦN PHẢI CÓ Ở ĐÂY:
        $table->integer('discount')->default(0); 
        $table->integer('stock')->default(0); 
        
        $table->timestamps();
    });
}
};
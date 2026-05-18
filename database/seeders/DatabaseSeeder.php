<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Gọi các Seeder mà bạn vừa tạo
        $this->call([
            CategorySeeder::class, 
            BookSeeder::class
        ]);
    }
}
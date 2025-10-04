<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        for ($i = 1; $i <= 10; $i++) {
            DB::table('news')->insert([
                'title' => $faker->sentence(6), // sinh tiêu đề 6 từ ngẫu nhiên
                'content' => $faker->paragraph(5), // sinh 5 câu thành 1 đoạn
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use function Laravel\Prompts\table;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                "name" => "Programming",
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                "name" => "AI",
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                "name" => "UI/UX",
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                "name" => "Machine Learning",
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                "name" => "Data Analyst",
                "created_at" => now(),
                "updated_at" => now()
            ],
        ];
        DB::table('categories')->insert($categories);
    }
}

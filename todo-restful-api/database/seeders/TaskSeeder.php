<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tasks = [
            [
                "title" => "Create RESTful API",
                "description" => "Tomorrow i must create RESTful API before exam.",
                "status" => "to-do",
                "category_id" => 1,
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Training Model",
                "description" => "training my new machine learning model.",
                "status" => "in-progress",
                "category_id" => 4,
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Create Album Cover",
                "description" => "Create my girlfriend album cover for her EP.",
                "status" => "done",
                "category_id" => 3,
                "created_at" => now(),
                "updated_at" => now(),
            ],
        ];

        DB::table('tasks')->insert($tasks);
    }
}

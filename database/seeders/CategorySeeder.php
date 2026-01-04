<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run()
    {
        DB::table('categories')->truncate();

        $categories = [
            ['category_name' => 'Vehicles'],
            ['category_name' => 'Clothing & Fashion'],
            ['category_name' => 'Home & Garden'],
            ['category_name' => 'Electronics'],
            ['category_name' => 'Furniture'],
            ['category_name' => 'Books & Media'],
            ['category_name' => 'Sports & Outdoors'],
            ['category_name' => 'Toys & Games'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info('Categories seeded successfully!');
    }
}
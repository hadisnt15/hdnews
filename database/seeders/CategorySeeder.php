<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Category::factory(3)->create();
        Category::create([
            'category_name' => 'Web Developer',
            'category_slug' => 'web-developer',
            'category_color' => 'red',
        ]);
        Category::create([
            'category_name' => 'Graphic Designer',
            'category_slug' => 'graphic-designer',
            'category_color' => 'green',
        ]);
        Category::create([
            'category_name' => 'Data Analyst',
            'category_slug' => 'data-analyst',
            'category_color' => 'blue',
        ]);
        Category::create([
            'category_name' => 'Machine Learning',
            'category_slug' => 'machine-learning',
            'category_color' => 'yellow',
        ]);
    }
}

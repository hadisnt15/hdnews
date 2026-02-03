<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // dipindah ke seeder
        // $hadisantoso = User::create([
        //     'name' => 'Hadi Santoso',
        //     'username' => 'hadisantoso',
        //     'email' => 'hadisantoso@gmail.com',
        //     'email_verified_at' => now(),
        //     'password' => Hash::make('password'),
        //     'remember_token' => Str::random(10)
        // ]);
        // Category::create([
        //     'category_name' => 'Fullstack Developer',
        //     'category_slug' => 'fullstack-developer',
        // ]);
        // News::create([
        //     'news_title' => 'News Number 1',
        //     'news_slug' => 'news-number-1',
        //     'news_image' => 'news-number-1.jpg',
        //     'news_author_id' => 1,
        //     'news_category_id' => 1,
        //     'news_date' => now(),
        //     'news_content' => 'Since all relationships also serve as query builders, you may add further constraints to the relationship query by calling the comments method and continuing to chain conditions onto the query'
        // ]);
        // end dipindah ke

        $this->call([CategorySeeder::class, UserSeeder::class]); //pake seeder
        News::factory(100)->recycle([
            // tanpa seeder
            // Category::factory(3)->create(),
            // $hadisantoso,
            // User::factory(5)->create()
            // end tanpa seeder
            // pake seeder
            Category::all(),
            User::all()
            // end pake seeder
        ])->create();
    }
}

<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\News;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\News>
 */
class NewsFactory extends Factory
{
    protected $model = News::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'news_title' => fake()->regexify('B0-0[0-9]{6}'),
            'news_slug' => Str::slug(fake()->sentence()),
            'news_image' => fake()->word(),
            // 'news_author' => fake()->name(),
            'news_author_id' => User::factory(),
            'news_category_id' => Category::factory(),
            'news_date' => fake()->date(),
            'news_content' => fake()->text()
        ];
    }
}


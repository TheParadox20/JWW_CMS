<?php

namespace Database\Factories;

use App\Enums\ArticleType;
use App\Models\Article;
use App\Models\Asset;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'type' => ArticleType::Article,
            'slug' => Str::slug($title),
            'title' => rtrim($title, '.'),
            'subtitle' => fake()->sentence(6),
            'deck' => null,
            'category' => Str::upper(fake()->words(2, true)),
            'running_head' => 'WAIHENYA TIDBITS / '.Str::upper(fake()->word()),
            'byline' => 'WAIHENYA TIDBITS',
            'meta_description' => fake()->sentence(),
            'excerpt' => fake()->paragraph(),
            'feature_overline' => null,
            'feature_heading' => null,
            'teaser_left' => '<p>'.fake()->paragraph().'</p>',
            'teaser_right' => '<p>'.fake()->paragraph().'</p>',
            'body_pages' => [[
                'left' => '<p>'.fake()->paragraph().'</p>',
                'right' => '<p>'.fake()->paragraph().'</p>',
            ]],
            'pdf_asset_id' => null,
            'is_featured' => false,
            'published_at' => fake()->dateTimeBetween('-1 year', '-1 day'),
        ];
    }

    public function draft(): static
    {
        return $this->state(['published_at' => null]);
    }

    public function featured(): static
    {
        return $this->state(['is_featured' => true]);
    }

    public function openLetter(): static
    {
        return $this->state([
            'type' => ArticleType::OpenLetter,
            'category' => 'OPEN LETTER',
            'byline' => 'JACQUELINE WANJIKU WAIHENYA, ADVOCATE',
            'feature_overline' => 'OPEN LETTER',
            'feature_heading' => 'An open letter,<br/><em>in full.</em>',
            'pdf_asset_id' => Asset::factory()->pdf(),
        ]);
    }
}

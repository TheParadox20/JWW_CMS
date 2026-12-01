<?php

namespace Database\Factories;

use App\Models\Asset;
use App\Models\Video;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Video>
 */
class VideoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'slug' => Str::slug($title),
            'title' => rtrim($title, '.'),
            'category' => 'WAIHENYA BRIEFS',
            'duration_label' => null,
            'description' => fake()->sentence(12),
            'video_asset_id' => Asset::factory()->video(),
            'poster_asset_id' => null,
            'accessible_label' => null,
            'sort_order' => 0,
            'is_published' => true,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(['is_published' => false]);
    }

    public function withPoster(): static
    {
        return $this->state(['poster_asset_id' => Asset::factory()->image()]);
    }
}

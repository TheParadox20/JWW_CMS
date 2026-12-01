<?php

namespace Database\Factories;

use App\Models\Asset;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Asset>
 */
class AssetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return $this->imageAttributes();
    }

    public function image(): static
    {
        return $this->state(fn (): array => $this->imageAttributes());
    }

    public function video(): static
    {
        return $this->state(fn (): array => [
            'path' => 'videos/'.fake()->unique()->slug(2).'.mp4',
            'original_name' => 'video.mp4',
            'mime_type' => 'video/mp4',
            'size' => fake()->numberBetween(1_000_000, 20_000_000),
            'width' => null,
            'height' => null,
            'alt' => null,
        ]);
    }

    public function pdf(): static
    {
        return $this->state(fn (): array => [
            'path' => 'documents/'.fake()->unique()->slug(2).'.pdf',
            'original_name' => 'document.pdf',
            'mime_type' => 'application/pdf',
            'size' => fake()->numberBetween(50_000, 2_000_000),
            'width' => null,
            'height' => null,
            'alt' => null,
        ]);
    }

    public function external(string $url = 'https://example.com/media/file.jpg'): static
    {
        return $this->state(['disk' => null, 'path' => null, 'external_url' => $url]);
    }

    /**
     * @return array<string, mixed>
     */
    private function imageAttributes(): array
    {
        return [
            'disk' => 'public',
            'path' => 'images/'.fake()->unique()->slug(2).'.webp',
            'external_url' => null,
            'original_name' => 'image.webp',
            'mime_type' => 'image/webp',
            'size' => fake()->numberBetween(20_000, 500_000),
            'width' => 1400,
            'height' => 933,
            'alt' => fake()->sentence(6),
        ];
    }
}

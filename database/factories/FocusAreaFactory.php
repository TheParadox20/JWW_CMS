<?php

namespace Database\Factories;

use App\Models\FocusArea;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FocusArea>
 */
class FocusAreaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(2, true),
            'description' => fake()->sentence(14),
            'sort_order' => 0,
        ];
    }
}

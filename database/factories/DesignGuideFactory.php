<?php

namespace Database\Factories;

use App\Models\DesignGuide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DesignGuide>
 */
class DesignGuideFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->words(2, true),
            'content' => fake()->paragraph(),
            'image' => null,
            'sort_order' => 1,
        ];
    }
}

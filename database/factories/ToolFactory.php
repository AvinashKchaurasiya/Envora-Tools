<?php

namespace Database\Factories;

use App\Models\Tool;
use App\Models\ToolCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Tool>
 */
class ToolFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tool_category_id' => ToolCategory::factory(),
            'name' => $name = fake()->unique()->words(2, true),
            'slug' => Str::slug($name),
            'icon' => strtoupper(fake()->lexify('??')),
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'menu_order' => 0,
            'is_active' => true,
            'is_featured' => false,
            'allow_search_indexing' => true,
        ];
    }
}

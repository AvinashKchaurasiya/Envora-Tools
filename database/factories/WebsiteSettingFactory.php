<?php

namespace Database\Factories;

use App\Models\WebsiteSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WebsiteSetting>
 */
class WebsiteSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'website_name' => 'Envora Tools',
            'tagline' => fake()->sentence(5),
            'default_meta_title' => 'Envora Tools',
            'default_meta_description' => fake()->sentence(12),
            'allow_search_indexing' => true,
            'contact_email' => fake()->safeEmail(),
            'footer_text' => fake()->sentence(),
        ];
    }
}

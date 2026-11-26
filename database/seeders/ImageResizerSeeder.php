<?php

namespace Database\Seeders;

use App\Models\Tool;
use App\Models\ToolCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ImageResizerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Tool::query()->where('editor', Tool::IMAGE_RESIZER)->exists()) {
            return;
        }

        $category = ToolCategory::query()->firstOrCreate(['slug' => 'image-tools'], [
            'name' => 'Image Tools',
            'description' => 'Edit and prepare images in your browser.',
            'show_in_menu' => true,
        ]);

        $slug = Tool::IMAGE_RESIZER;
        if (Tool::query()->where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower((string) Str::ulid());
        }

        Tool::query()->firstOrCreate(['editor' => Tool::IMAGE_RESIZER], [
            'slug' => $slug,
            'tool_category_id' => $category->id,
            'name' => 'Image Resizer',
            'icon' => 'RSZ',
            'short_description' => 'Resize images to an exact width and height in pixels.',
            'description' => 'Choose an image, enter a width or height, then download the resized copy. Keep the aspect ratio locked to preserve proportions or unlock it to set both dimensions independently.',
        ]);
    }
}

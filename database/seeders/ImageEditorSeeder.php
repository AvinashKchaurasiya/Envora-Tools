<?php

namespace Database\Seeders;

use App\Models\Tool;
use App\Models\ToolCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ImageEditorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Tool::query()->where('editor', Tool::IMAGE_EDITOR)->exists()) {
            return;
        }

        $category = ToolCategory::query()->firstOrCreate(['slug' => 'image-tools'], [
            'name' => 'Image Tools',
            'description' => 'Edit and prepare images in your browser.',
            'show_in_menu' => true,
        ]);

        $slug = Tool::IMAGE_EDITOR;
        if (Tool::query()->where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower((string) Str::ulid());
        }

        Tool::query()->firstOrCreate(['editor' => Tool::IMAGE_EDITOR], [
            'slug' => $slug,
            'tool_category_id' => $category->id,
            'name' => 'Cropper',
            'icon' => 'IMG',
            'short_description' => 'Crop, rotate, flip and adjust images in your browser.',
            'description' => 'Adjust brightness, contrast and saturation, then save your edited image as PNG, JPEG or WebP.',
            'is_featured' => true,
        ]);
    }
}

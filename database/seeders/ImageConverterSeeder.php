<?php

namespace Database\Seeders;

use App\Models\Tool;
use App\Models\ToolCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ImageConverterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $imageTools = ToolCategory::query()->firstOrCreate(['slug' => 'image-tools'], [
            'name' => 'Image Tools',
            'description' => 'Edit and prepare images in your browser.',
            'show_in_menu' => true,
        ]);
        $pdfTools = ToolCategory::query()->firstOrCreate(['slug' => 'pdf-tools'], [
            'name' => 'PDF Tools',
            'description' => 'Convert images and PDF pages in your browser.',
            'show_in_menu' => true,
        ]);
        $labels = config('converters.labels');

        foreach (config('converters.tools') as $converter) {
            if (Tool::query()->where('editor', $converter)->exists()) {
                continue;
            }

            [$source, $target] = explode('-to-', $converter, 2);
            $sourceName = $labels[$source] ?? strtoupper($source);
            $targetName = $labels[$target] ?? strtoupper($target);
            $category = in_array('pdf', [$source, $target], true) ? $pdfTools : $imageTools;
            $slug = Tool::query()->where('slug', $converter)->exists()
                ? $converter.'-'.Str::lower((string) Str::ulid())
                : $converter;

            Tool::query()->firstOrCreate(['editor' => $converter], [
                'slug' => $slug,
                'tool_category_id' => $category->id,
                'name' => $sourceName.' to '.$targetName,
                'icon' => $target === 'base64' ? 'B64' : ($target === 'image' ? 'IMG' : strtoupper($target)),
                'short_description' => "Convert {$sourceName} to {$targetName} in your browser.",
            ]);
        }
    }
}

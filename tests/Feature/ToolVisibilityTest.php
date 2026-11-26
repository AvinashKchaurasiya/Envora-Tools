<?php

namespace Tests\Feature;

use App\Models\Tool;
use App\Models\ToolCategory;
use Database\Seeders\ImageConverterSeeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ToolVisibilityTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seeded_converters_each_open_their_own_workspace(): void
    {
        Model::unguarded(function (): void {
            $seeder = new ImageConverterSeeder;
            $seeder->run();
            $seeder->run();
        });

        $converters = Tool::query()->whereIn('editor', config('converters.tools'))->get();
        $this->assertCount(30, $converters);

        foreach ($converters as $converter) {
            $this->get(route('tools.show', $converter))->assertOk()
                ->assertSee('data-converter="'.$converter->editor.'"', false);
        }
    }

    public function test_image_resizer_opens_from_all_tools(): void
    {
        $tool = Tool::factory()->create([
            'name' => 'Image Resizer',
            'slug' => 'image-resizer',
            'editor' => Tool::IMAGE_RESIZER,
        ]);

        $this->get(route('tools.index'))->assertOk()->assertSee(route('tools.show', $tool));
        $this->get(route('tools.show', $tool))->assertOk()
            ->assertSee('data-image-resizer', false)
            ->assertSee('Keep aspect ratio')
            ->assertSee('Download image');
    }

    public function test_all_tools_lists_published_tools_by_category_even_when_the_category_is_hidden_from_the_menu(): void
    {
        $images = ToolCategory::factory()->create(['name' => 'Image Tools', 'menu_order' => 1, 'show_in_menu' => false]);
        $documents = ToolCategory::factory()->create(['name' => 'Document Tools', 'menu_order' => 2, 'show_in_menu' => false]);
        $archived = ToolCategory::factory()->create(['is_active' => false]);
        $imageTool = Tool::factory()->for($images, 'category')->create(['name' => 'Photo Cropper']);
        Tool::factory()->for($documents, 'category')->create(['name' => 'PDF Merger', 'is_featured' => true]);
        Tool::factory()->for($documents, 'category')->create(['name' => 'Unpublished Tool', 'is_active' => false]);
        Tool::factory()->for($archived, 'category')->create(['name' => 'Archived Category Tool']);

        $this->get(route('tools.index'))
            ->assertOk()
            ->assertSeeInOrder(['Image Tools', 'Photo Cropper', 'Document Tools', 'PDF Merger'])
            ->assertSee(route('tools.show', $imageTool))
            ->assertDontSee('Unpublished Tool')
            ->assertDontSee('Archived Category Tool');
    }

    public function test_image_editor_works_with_a_custom_public_slug(): void
    {
        $tool = Tool::factory()->create(['editor' => Tool::IMAGE_EDITOR, 'slug' => 'photo-editor']);

        $this->get(route('tools.show', $tool))
            ->assertOk()
            ->assertSee('data-image-editor', false)
            ->assertSee('Download image');
    }

    public function test_active_tool_appears_on_homepage_and_category_menu(): void
    {
        $category = ToolCategory::factory()->create(['name' => 'Developer Tools', 'show_in_menu' => true]);
        $tool = Tool::factory()->for($category, 'category')->create(['name' => 'JSON Formatter', 'is_active' => true]);
        $this->get(route('home'))->assertOk()
            ->assertSeeInOrder(['class="tools-menu-panel"', 'class="tools-menu-heading"', 'Developer Tools', 'class="tools-menu-grid"', route('tools.show', $tool), 'JSON Formatter', '</details>'], false);
    }

    public function test_inactive_tool_is_hidden_from_homepage_and_public_page(): void
    {
        $tool = Tool::factory()->create(['name' => 'Hidden Tool', 'is_active' => false]);
        $this->get(route('home'))->assertOk()->assertDontSee('Hidden Tool');
        $this->get(route('tools.show', $tool))->assertNotFound();
    }

    public function test_tool_page_renders_individual_seo_metadata(): void
    {
        $tool = Tool::factory()->create(['meta_title' => 'SEO Tool Title', 'meta_description' => 'SEO description', 'meta_keywords' => 'one,two', 'allow_search_indexing' => false]);
        $this->get(route('tools.show', $tool))->assertOk()->assertSee('SEO Tool Title')->assertSee('SEO description')->assertSee('noindex,nofollow', false);
    }

    public function test_category_page_lists_only_active_tools_and_renders_seo(): void
    {
        $category = ToolCategory::factory()->create(['meta_title' => 'Developer Tools SEO']);
        Tool::factory()->for($category, 'category')->create(['name' => 'Visible Tool', 'is_active' => true]);
        Tool::factory()->for($category, 'category')->create(['name' => 'Hidden Tool', 'is_active' => false]);

        $this->get(route('tool-categories.show', $category))
            ->assertOk()
            ->assertSee('Developer Tools SEO')
            ->assertSee('Visible Tool')
            ->assertDontSee('Hidden Tool');
    }
}

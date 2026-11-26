<?php

namespace Tests\Feature\Admin;

use App\Models\Tool;
use App\Models\ToolCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ToolManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_filter_sort_and_paginate_tools(): void
    {
        $admin = User::factory()->admin()->create();
        $category = ToolCategory::factory()->create();
        for ($number = 1; $number <= 11; $number++) {
            Tool::factory()->for($category, 'category')->create([
                'name' => sprintf('Resize Tool %02d', $number),
                'is_active' => false,
            ]);
        }
        Tool::factory()->for($category, 'category')->create(['name' => 'Resize Tool Published']);
        Tool::factory()->create(['name' => 'Resize Tool Other Category', 'is_active' => false]);

        $filters = ['q' => 'Resize Tool', 'status' => '0', 'category' => $category->id, 'sort' => 'name', 'direction' => 'desc'];
        $this->actingAs($admin)->get(route('admin.tools.index', $filters))
            ->assertOk()
            ->assertSeeInOrder(['Resize Tool 11', 'Resize Tool 10'])
            ->assertDontSee('Resize Tool 01')
            ->assertDontSee('Resize Tool Published')
            ->assertDontSee('Resize Tool Other Category')
            ->assertSee(route('admin.tools.index', [...$filters, 'page' => 2]));

        $this->get(route('admin.tools.index', [...$filters, 'page' => 2]))
            ->assertOk()
            ->assertSee('Resize Tool 01')
            ->assertDontSee('Resize Tool 11');
    }

    public function test_admin_can_create_tool_with_seo_and_visibility(): void
    {
        $admin = User::factory()->admin()->create();
        $category = ToolCategory::factory()->create();
        $response = $this->actingAs($admin)->post(route('admin.tools.store'), ['tool_category_id' => $category->id, 'name' => 'JSON Formatter', 'slug' => '', 'icon' => 'JS', 'short_description' => 'Format JSON online.', 'description' => 'Detailed description', 'menu_order' => 1, 'is_active' => 1, 'is_featured' => 1, 'meta_title' => 'JSON Formatter Online', 'meta_keywords' => 'json, formatter', 'meta_description' => 'Format JSON quickly online.', 'allow_search_indexing' => 1]);
        $response->assertRedirect(route('admin.tools.index'));
        $this->assertDatabaseHas('tools', ['slug' => 'json-formatter', 'is_active' => true, 'is_featured' => true, 'meta_title' => 'JSON Formatter Online']);
    }

    public function test_tool_requires_valid_category(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->post(route('admin.tools.store'), ['tool_category_id' => 999, 'name' => 'Tool', 'short_description' => 'Description', 'menu_order' => 0, 'is_active' => 1, 'is_featured' => 0, 'allow_search_indexing' => 1])->assertSessionHasErrors('tool_category_id');
    }

    public function test_tool_content_and_faq_are_saved_and_rendered_on_the_tool_page(): void
    {
        $admin = User::factory()->admin()->create();
        $category = ToolCategory::factory()->create(['name' => 'Image Tools', 'show_in_menu' => true]);
        $blocks = [
            ['type' => 'heading', 'data' => ['text' => 'How to crop an image']],
            ['type' => 'paragraph', 'data' => ['text' => 'Use Crop, then Apply.']],
            ['type' => 'faq', 'data' => ['question' => 'Where is my image processed?', 'answer' => 'In your browser <b>locally</b>.']],
        ];

        $this->actingAs($admin)->post(route('admin.tools.store'), [
            'tool_category_id' => $category->id,
            'name' => 'Image Cropper',
            'slug' => 'image-cropper',
            'short_description' => 'Crop images.',
            'content_blocks' => json_encode($blocks),
            'meta_title' => 'Crop images online',
            'menu_order' => 0,
            'is_active' => 1,
            'is_featured' => 0,
            'allow_search_indexing' => 1,
        ])->assertRedirect(route('admin.tools.index'));

        $tool = Tool::query()->where('slug', 'image-cropper')->firstOrFail();
        $this->assertSame($blocks, $tool->content_blocks);
        $this->get(route('admin.tools.edit', $tool))->assertOk()->assertSee('data-editor-holder', false)->assertSee('Where is my image processed?');
        $this->get(route('tools.show', $tool))->assertOk()
            ->assertSeeInOrder(['How to crop an image', 'Use Crop, then Apply.', 'Where is my image processed?', 'In your browser <b>locally</b>.'])
            ->assertSee('Crop images online')
            ->assertDontSee('<b>locally</b>', false);
    }

    public function test_incomplete_faq_is_rejected_when_editing_a_tool(): void
    {
        $tool = Tool::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->put(route('admin.tools.update', $tool), [
            'tool_category_id' => $tool->tool_category_id,
            'name' => $tool->name,
            'slug' => $tool->slug,
            'short_description' => $tool->short_description,
            'content_blocks' => json_encode([['type' => 'faq', 'data' => ['question' => 'Where is my file?']]]),
            'menu_order' => 0,
            'is_active' => 1,
            'is_featured' => 0,
            'allow_search_indexing' => 1,
        ])->assertSessionHasErrors('content_blocks.0.data.answer');
    }

    public function test_admin_can_update_cropper_content_and_seo_without_changing_its_slug(): void
    {
        $admin = User::factory()->admin()->create();
        $tool = Tool::factory()->create(['slug' => 'image-editor', 'editor' => Tool::IMAGE_EDITOR]);
        $blocks = [['type' => 'paragraph', 'data' => ['text' => 'Drag the border to select the area.']]];

        $this->actingAs($admin)->put(route('admin.tools.update', $tool), [
            'tool_category_id' => $tool->tool_category_id,
            'name' => 'Cropper',
            'slug' => $tool->slug,
            'short_description' => 'Crop images in the browser.',
            'content_blocks' => json_encode($blocks),
            'meta_title' => 'Crop Images Online',
            'menu_order' => 0,
            'is_active' => 1,
            'is_featured' => 0,
            'allow_search_indexing' => 1,
        ])->assertRedirect(route('admin.tools.index'))->assertSessionHasNoErrors();

        $this->assertSame($blocks, $tool->refresh()->content_blocks);
        $this->get(route('tools.show', $tool))->assertOk()
            ->assertSee('Crop Images Online')
            ->assertSee('Drag the border to select the area.');
    }

    public function test_update_shows_a_validation_error_when_an_auto_generated_slug_is_taken(): void
    {
        $admin = User::factory()->admin()->create();
        $tool = Tool::factory()->create(['slug' => 'image-editor']);
        Tool::factory()->create(['slug' => 'cropper']);
        $editPage = route('admin.tools.edit', $tool);

        $this->actingAs($admin)->from($editPage)->put(route('admin.tools.update', $tool), [
            'tool_category_id' => $tool->tool_category_id,
            'name' => 'Cropper',
            'slug' => '',
            'short_description' => 'Crop images.',
            'menu_order' => 0,
            'is_active' => 1,
            'is_featured' => 0,
            'allow_search_indexing' => 1,
        ])->assertRedirect($editPage)->assertSessionHasErrors(['slug' => 'The slug has already been taken.']);

        $this->assertSame('image-editor', $tool->refresh()->slug);
    }
}

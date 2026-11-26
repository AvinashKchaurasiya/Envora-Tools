<?php

namespace Tests\Feature\Admin;

use App\Models\Tool;
use App\Models\ToolCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ToolCategoryManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_filter_categories_and_sort_by_tool_count(): void
    {
        $admin = User::factory()->admin()->create();
        $empty = ToolCategory::factory()->create(['name' => 'Graphics Empty', 'show_in_menu' => false]);
        $populated = ToolCategory::factory()->create(['name' => 'Graphics Populated', 'show_in_menu' => false]);
        ToolCategory::factory()->create(['name' => 'Graphics Shown', 'show_in_menu' => true]);
        Tool::factory()->for($populated, 'category')->create();

        $this->actingAs($admin)->get(route('admin.tool-categories.index', [
            'q' => 'Graphics',
            'menu' => '0',
            'sort' => 'tools_count',
            'direction' => 'desc',
        ]))->assertOk()
            ->assertSeeInOrder([$populated->name, $empty->name])
            ->assertDontSee('Graphics Shown');
    }

    public function test_admin_can_create_category_with_menu_settings(): void
    {
        $admin = User::factory()->admin()->create();
        $response = $this->actingAs($admin)->post(route('admin.tool-categories.store'), ['name' => 'Developer Tools', 'slug' => '', 'description' => 'Developer utilities', 'menu_order' => 2, 'is_active' => '1', 'show_in_menu' => '1']);
        $response->assertRedirect(route('admin.tool-categories.index'));
        $this->assertDatabaseHas('tool_categories', ['name' => 'Developer Tools', 'slug' => 'developer-tools', 'show_in_menu' => true]);
    }

    public function test_non_admin_cannot_manage_categories(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('admin.tool-categories.index'))->assertForbidden();
    }

    public function test_category_requires_unique_slug(): void
    {
        $admin = User::factory()->admin()->create();
        ToolCategory::factory()->create(['slug' => 'utilities']);
        $this->actingAs($admin)->post(route('admin.tool-categories.store'), ['name' => 'Other', 'slug' => 'utilities', 'menu_order' => 0, 'is_active' => 1, 'show_in_menu' => 1])->assertSessionHasErrors('slug');
    }
}

<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebsiteSettingTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_from_settings_to_login(): void
    {
        $this->get(route('admin.settings.edit'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_update_website_settings_and_upload_brand_assets(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->put(route('admin.settings.update'), [
            'website_name' => 'I Love Envora Tools',
            'tagline' => 'Useful tools for everyone',
            'default_meta_title' => 'Envora Online Tools',
            'default_meta_description' => 'A practical collection of online tools.',
            'allow_search_indexing' => '1',
            'contact_email' => 'hello@example.com',
            'header_logo' => UploadedFile::fake()->image('logo.png', 300, 100),
        ]);

        $response->assertRedirect(route('admin.settings.edit'))->assertSessionHas('success');
        $this->assertDatabaseHas('website_settings', [
            'website_name' => 'I Love Envora Tools',
            'contact_email' => 'hello@example.com',
            'allow_search_indexing' => true,
        ]);
        Storage::disk('public')->assertExists(WebsiteSetting::query()->firstOrFail()->header_logo);
    }

    public function test_admin_can_render_dashboard_and_settings_form(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Website control center');
        $this->actingAs($admin)->get(route('admin.settings.edit'))->assertOk()->assertSee('Save settings');
    }

    public function test_admin_can_set_the_intro_shown_below_the_all_tools_heading(): void
    {
        $admin = User::factory()->admin()->create();
        $intro = 'Find tools for working with images and documents.';
        $this->get(route('tools.index'))->assertOk()->assertDontSee($intro);

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'website_name' => 'I Love Envora Tools',
            'tools_intro' => $intro,
            'allow_search_indexing' => '1',
        ])->assertRedirect(route('admin.settings.edit'));

        $this->get(route('tools.index'))->assertOk()->assertSeeInOrder(['<h1>All Tools</h1>', '<p>'.$intro.'</p>'], false);
    }

    public function test_admin_can_change_sidebar_icons_and_other_menus_keep_their_defaults(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'website_name' => 'Envora Tools',
            'allow_search_indexing' => '1',
            'admin_menu_icons' => ['tools' => 'star'],
        ])->assertRedirect(route('admin.settings.edit'));

        $this->assertSame(['tools' => 'star'], WebsiteSetting::query()->firstOrFail()->admin_menu_icons);
        $this->get(route('admin.dashboard'))->assertOk()
            ->assertSeeInOrder(['data-sidebar-menu="tools"', '★', 'Tools'], false)
            ->assertSeeInOrder(['data-sidebar-menu="tool_categories"', '▤', 'Tool Categories'], false);
    }

    public function test_invalid_settings_are_rejected_without_persisting_changes(): void
    {
        $admin = User::factory()->admin()->create();
        WebsiteSetting::factory()->create(['website_name' => 'Original Name']);

        $this->actingAs($admin)->from(route('admin.settings.edit'))->put(route('admin.settings.update'), [
            'website_name' => '',
            'canonical_url' => 'not-a-url',
            'allow_search_indexing' => '1',
        ])->assertRedirect(route('admin.settings.edit'))->assertSessionHasErrors(['website_name', 'canonical_url']);

        $this->assertDatabaseHas('website_settings', ['website_name' => 'Original Name']);
    }
}

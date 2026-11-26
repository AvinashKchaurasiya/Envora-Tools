<?php

namespace App\Models;

use Database\Factories\WebsiteSettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'website_name',
    'tagline',
    'tools_intro',
    'header_logo',
    'footer_logo',
    'favicon',
    'default_meta_title',
    'default_meta_description',
    'meta_keywords',
    'og_image',
    'canonical_url',
    'allow_search_indexing',
    'contact_email',
    'contact_phone',
    'address',
    'facebook_url',
    'instagram_url',
    'linkedin_url',
    'youtube_url',
    'footer_text',
    'admin_menu_icons',
])]
class WebsiteSetting extends Model
{
    /** @use HasFactory<WebsiteSettingFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'allow_search_indexing' => 'boolean',
            'admin_menu_icons' => 'array',
        ];
    }
}

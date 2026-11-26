<?php

namespace App\Models;

use Database\Factories\ToolFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tool_category_id', 'name', 'slug', 'icon', 'short_description', 'description', 'content_blocks', 'external_url', 'menu_order', 'is_active', 'is_featured', 'meta_title', 'meta_keywords', 'meta_description', 'canonical_url', 'og_image', 'allow_search_indexing'])]
class Tool extends Model
{
    public const IMAGE_EDITOR = 'image-editor';

    public const IMAGE_RESIZER = 'image-resizer';

    /** @use HasFactory<ToolFactory> */
    use HasFactory;

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ToolCategory::class, 'tool_category_id');
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'is_featured' => 'boolean', 'allow_search_indexing' => 'boolean', 'content_blocks' => 'array'];
    }
}

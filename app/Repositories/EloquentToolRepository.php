<?php

namespace App\Repositories;

use App\Contracts\Repositories\ToolRepositoryInterface;
use App\Models\Tool;
use App\Models\ToolCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;

class EloquentToolRepository implements ToolRepositoryInterface
{
    public function all(): Collection
    {
        return Tool::query()->with('category')->orderBy('menu_order')->orderBy('name')->get();
    }

    public function visible(?int $limit = null): Collection
    {
        if (! Schema::hasTable('tools')) {
            return new Collection;
        }

        $query = Tool::query()->where('is_active', true)->whereHas('category', fn ($q) => $q->where('is_active', true))->with('category')->orderByDesc('is_featured')->orderBy('menu_order')->orderBy('name');
        if ($limit) {
            $query->limit($limit);
        }

        return $query->get();
    }

    public function paginate(array $filters): LengthAwarePaginator
    {
        $query = Tool::query()->with('category');
        if (isset($filters['q'])) {
            $search = '%'.$filters['q'].'%';
            $query->where(fn (Builder $match) => $match->whereLike('name', $search)->orWhereLike('slug', $search));
        }
        foreach (['status' => 'is_active', 'category' => 'tool_category_id', 'featured' => 'is_featured'] as $field => $column) {
            if (isset($filters[$field])) {
                $query->where($column, $filters[$field]);
            }
        }

        $sort = match ($filters['sort'] ?? null) {
            'category' => ToolCategory::query()->select('name')->whereColumn('tool_categories.id', 'tools.tool_category_id'),
            'name' => 'name',
            'is_active' => 'is_active',
            'is_featured' => 'is_featured',
            default => 'menu_order',
        };

        return $query->orderBy($sort, $filters['direction'] ?? 'asc')
            ->orderBy('name')->orderBy('id')
            ->paginate((int) ($filters['per_page'] ?? 10))->appends($filters);
    }

    public function create(array $attributes): Tool
    {
        return Tool::query()->create($attributes);
    }

    public function update(Tool $tool, array $attributes): Tool
    {
        $tool->update($attributes);

        return $tool->refresh();
    }

    public function delete(Tool $tool): void
    {
        $tool->delete();
    }
}

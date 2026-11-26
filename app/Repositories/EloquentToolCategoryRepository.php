<?php

namespace App\Repositories;

use App\Contracts\Repositories\ToolCategoryRepositoryInterface;
use App\Models\ToolCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentToolCategoryRepository implements ToolCategoryRepositoryInterface
{
    public function all(): Collection
    {
        return ToolCategory::query()->withCount('tools')->orderBy('menu_order')->orderBy('name')->get();
    }

    public function menuCategories(): Collection
    {
        return ToolCategory::query()->where('is_active', true)->where('show_in_menu', true)->whereHas('tools', fn ($q) => $q->where('is_active', true))->with(['tools' => fn ($q) => $q->where('is_active', true)->orderBy('menu_order')->orderBy('name')])->orderBy('menu_order')->orderBy('name')->get();
    }

    public function paginate(array $filters): LengthAwarePaginator
    {
        $query = ToolCategory::query()->withCount('tools');
        if (isset($filters['q'])) {
            $search = '%'.$filters['q'].'%';
            $query->where(fn (Builder $match) => $match->whereLike('name', $search)->orWhereLike('slug', $search));
        }
        foreach (['status' => 'is_active', 'menu' => 'show_in_menu'] as $field => $column) {
            if (isset($filters[$field])) {
                $query->where($column, $filters[$field]);
            }
        }

        $sort = match ($filters['sort'] ?? null) {
            'name' => 'name',
            'tools_count' => 'tools_count',
            'is_active' => 'is_active',
            'show_in_menu' => 'show_in_menu',
            default => 'menu_order',
        };

        return $query->orderBy($sort, $filters['direction'] ?? 'asc')
            ->orderBy('name')->orderBy('id')
            ->paginate((int) ($filters['per_page'] ?? 10))->appends($filters);
    }

    public function create(array $attributes): ToolCategory
    {
        return ToolCategory::query()->create($attributes);
    }

    public function update(ToolCategory $category, array $attributes): ToolCategory
    {
        $category->update($attributes);

        return $category->refresh();
    }

    public function delete(ToolCategory $category): void
    {
        $category->delete();
    }
}

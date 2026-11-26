<?php

namespace App\Services;

use App\Contracts\Repositories\ToolCategoryRepositoryInterface;
use App\Models\ToolCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class ToolCategoryService
{
    public function __construct(private ToolCategoryRepositoryInterface $repository) {}

    public function all(): Collection
    {
        return $this->repository->all();
    }

    public function paginate(array $filters): LengthAwarePaginator
    {
        return $this->repository->paginate($filters);
    }

    public function menuCategories(): Collection
    {
        return $this->repository->menuCategories();
    }

    public function create(array $attributes): ToolCategory
    {
        $attributes['slug'] = $attributes['slug'] ?: Str::slug($attributes['name']);

        return $this->repository->create($attributes);
    }

    public function update(ToolCategory $category, array $attributes): ToolCategory
    {
        $attributes['slug'] = $attributes['slug'] ?: Str::slug($attributes['name']);

        return $this->repository->update($category, $attributes);
    }

    public function delete(ToolCategory $category): void
    {
        $this->repository->delete($category);
    }
}

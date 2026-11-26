<?php

namespace App\Contracts\Repositories;

use App\Models\ToolCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ToolCategoryRepositoryInterface
{
    public function all(): Collection;

    public function paginate(array $filters): LengthAwarePaginator;

    public function menuCategories(): Collection;

    public function create(array $attributes): ToolCategory;

    public function update(ToolCategory $category, array $attributes): ToolCategory;

    public function delete(ToolCategory $category): void;
}

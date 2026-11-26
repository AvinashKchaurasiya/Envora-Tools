<?php

namespace App\Contracts\Repositories;

use App\Models\Tool;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ToolRepositoryInterface
{
    public function all(): Collection;

    public function paginate(array $filters): LengthAwarePaginator;

    public function visible(?int $limit = null): Collection;

    public function create(array $attributes): Tool;

    public function update(Tool $tool, array $attributes): Tool;

    public function delete(Tool $tool): void;
}

<?php

namespace App\Services;

use App\Contracts\Repositories\ToolRepositoryInterface;
use App\Models\Tool;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ToolService
{
    public function __construct(private ToolRepositoryInterface $repository) {}

    public function all(): Collection
    {
        return $this->repository->all();
    }

    public function paginate(array $filters): LengthAwarePaginator
    {
        return $this->repository->paginate($filters);
    }

    public function visible(?int $limit = null): Collection
    {
        return $this->repository->visible($limit);
    }

    public function create(array $attributes, ?UploadedFile $image = null): Tool
    {
        $attributes['slug'] = $attributes['slug'] ?: Str::slug($attributes['name']);
        if ($image) {
            $attributes['og_image'] = $image->store('tools', 'public');
        }

        return $this->repository->create($attributes);
    }

    public function update(Tool $tool, array $attributes, ?UploadedFile $image = null): Tool
    {
        $attributes['slug'] = $attributes['slug'] ?: Str::slug($attributes['name']);
        unset($attributes['og_image']);
        if ($image) {
            $path = $image->store('tools', 'public');
            if ($tool->og_image) {
                Storage::disk('public')->delete($tool->og_image);
            }
            $attributes['og_image'] = $path;
        }

        return $this->repository->update($tool, $attributes);
    }

    public function delete(Tool $tool): void
    {
        if ($tool->og_image) {
            Storage::disk('public')->delete($tool->og_image);
        }
        $this->repository->delete($tool);
    }
}

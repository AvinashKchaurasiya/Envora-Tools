<?php

namespace App\View\Composers;

use App\Services\ToolCategoryService;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ToolMenuComposer
{
    public function __construct(private ToolCategoryService $service) {}

    public function compose(View $view): void
    {
        $categories = Schema::hasTable('tool_categories')
            ? $this->service->menuCategories()
            : collect();

        $view->with('toolMenuCategories', $categories);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Tool;
use App\Models\ToolCategory;
use App\Services\ToolService;
use Illuminate\View\View;

class ToolController extends Controller
{
    public function index(ToolService $service): View
    {
        $groups = $service->visible()
            ->groupBy('tool_category_id')
            ->sortBy([['0.category.menu_order', 'asc'], ['0.category.name', 'asc']]);

        return view('tools.index', ['groups' => $groups]);
    }

    public function category(ToolCategory $toolCategory): View
    {
        abort_unless($toolCategory->is_active, 404);
        $toolCategory->load(['tools' => fn ($query) => $query->where('is_active', true)->orderBy('menu_order')->orderBy('name')]);

        return view('tools.category', ['category' => $toolCategory]);
    }

    public function show(Tool $tool): View
    {
        abort_unless($tool->is_active && $tool->category()->where('is_active', true)->exists(), 404);
        $tool->load('category');

        return view('tools.show', ['tool' => $tool]);
    }
}

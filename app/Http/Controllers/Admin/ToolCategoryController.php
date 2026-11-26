<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminListRequest;
use App\Http\Requests\Admin\StoreToolCategoryRequest;
use App\Http\Requests\Admin\UpdateToolCategoryRequest;
use App\Models\ToolCategory;
use App\Services\ToolCategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ToolCategoryController extends Controller
{
    public function __construct(private ToolCategoryService $service) {}

    public function index(AdminListRequest $request): View|RedirectResponse
    {
        $filters = $request->safe()->only(['q', 'status', 'menu', 'sort', 'direction', 'per_page']);
        $categories = $this->service->paginate($filters);
        if ($categories->currentPage() > $categories->lastPage()) {
            return redirect()->to($categories->url($categories->lastPage()));
        }

        return view('admin.tool-categories.index', ['categories' => $categories, 'filters' => $filters]);
    }

    public function create(): View
    {
        return view('admin.tool-categories.form', ['category' => new ToolCategory]);
    }

    public function store(StoreToolCategoryRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()->route('admin.tool-categories.index')->with('success', 'Tool category created.');
    }

    public function edit(ToolCategory $toolCategory): View
    {
        return view('admin.tool-categories.form', ['category' => $toolCategory]);
    }

    public function update(UpdateToolCategoryRequest $request, ToolCategory $toolCategory): RedirectResponse
    {
        $this->service->update($toolCategory, $request->validated());

        return redirect()->route('admin.tool-categories.index')->with('success', 'Tool category updated.');
    }

    public function destroy(ToolCategory $toolCategory): RedirectResponse
    {
        $this->service->delete($toolCategory);

        return back()->with('success', 'Tool category deleted.');
    }
}

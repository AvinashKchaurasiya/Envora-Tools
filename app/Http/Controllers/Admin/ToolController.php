<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminListRequest;
use App\Http\Requests\Admin\StoreToolRequest;
use App\Http\Requests\Admin\UpdateToolRequest;
use App\Models\Tool;
use App\Services\ToolCategoryService;
use App\Services\ToolService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ToolController extends Controller
{
    public function __construct(private ToolService $service, private ToolCategoryService $categories) {}

    public function index(AdminListRequest $request): View|RedirectResponse
    {
        $filters = $request->safe()->only(['q', 'status', 'category', 'featured', 'sort', 'direction', 'per_page']);
        $tools = $this->service->paginate($filters);
        if ($tools->currentPage() > $tools->lastPage()) {
            return redirect()->to($tools->url($tools->lastPage()));
        }

        return view('admin.tools.index', [
            'tools' => $tools,
            'categoryOptions' => $this->categories->all()->pluck('name', 'id')->all(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('admin.tools.form', ['tool' => new Tool, 'categories' => $this->categories->all()]);
    }

    public function store(StoreToolRequest $request): RedirectResponse
    {
        $this->service->create($request->validated(), $request->file('og_image'));

        return redirect()->route('admin.tools.index')->with('success', 'Tool created.');
    }

    public function edit(Tool $tool): View
    {
        return view('admin.tools.form', ['tool' => $tool, 'categories' => $this->categories->all()]);
    }

    public function update(UpdateToolRequest $request, Tool $tool): RedirectResponse
    {
        $this->service->update($tool, $request->validated(), $request->file('og_image'));

        return redirect()->route('admin.tools.index')->with('success', 'Tool updated.');
    }

    public function destroy(Tool $tool): RedirectResponse
    {
        $this->service->delete($tool);

        return back()->with('success', 'Tool deleted.');
    }
}

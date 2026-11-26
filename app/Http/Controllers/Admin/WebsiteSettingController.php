<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateWebsiteSettingRequest;
use App\Services\WebsiteSettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WebsiteSettingController extends Controller
{
    public function __construct(
        private WebsiteSettingService $websiteSettingService,
    ) {}

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'setting' => $this->websiteSettingService->getSettings(),
        ]);
    }

    public function update(UpdateWebsiteSettingRequest $request): RedirectResponse
    {
        $this->websiteSettingService->update($request->validated(), $request->allFiles());

        return redirect()->route('admin.settings.edit')->with('success', 'Website settings updated successfully.');
    }
}

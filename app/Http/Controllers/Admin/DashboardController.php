<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\WebsiteSettingService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private WebsiteSettingService $websiteSettingService,
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'settingsConfigured' => $this->websiteSettingService->isConfigured(),
        ]);
    }
}

<?php

namespace App\View\Composers;

use App\Contracts\Repositories\WebsiteSettingRepositoryInterface;
use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class WebsiteSettingComposer
{
    public function __construct(
        private WebsiteSettingRepositoryInterface $websiteSettingRepository,
    ) {}

    public function compose(View $view): void
    {
        $attributes = request()->attributes;
        if (! $attributes->has(WebsiteSetting::class)) {
            $setting = Schema::hasTable('website_settings')
                ? $this->websiteSettingRepository->first()
                : null;
            $attributes->set(WebsiteSetting::class, $setting);
        }

        $view->with('websiteSetting', $attributes->get(WebsiteSetting::class));
    }
}

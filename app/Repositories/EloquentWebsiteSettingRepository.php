<?php

namespace App\Repositories;

use App\Contracts\Repositories\WebsiteSettingRepositoryInterface;
use App\Models\WebsiteSetting;

class EloquentWebsiteSettingRepository implements WebsiteSettingRepositoryInterface
{
    public function first(): ?WebsiteSetting
    {
        return WebsiteSetting::query()->first();
    }

    public function firstOrCreate(): WebsiteSetting
    {
        return WebsiteSetting::query()->firstOrCreate([], [
            'website_name' => config('app.name'),
        ]);
    }

    public function exists(): bool
    {
        return WebsiteSetting::query()->exists();
    }

    public function update(WebsiteSetting $websiteSetting, array $attributes): WebsiteSetting
    {
        $websiteSetting->update($attributes);

        return $websiteSetting->refresh();
    }
}

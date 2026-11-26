<?php

namespace App\Contracts\Repositories;

use App\Models\WebsiteSetting;

interface WebsiteSettingRepositoryInterface
{
    public function first(): ?WebsiteSetting;

    public function firstOrCreate(): WebsiteSetting;

    public function exists(): bool;

    /** @param array<string, mixed> $attributes */
    public function update(WebsiteSetting $websiteSetting, array $attributes): WebsiteSetting;
}

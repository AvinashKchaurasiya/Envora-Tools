<?php

namespace App\Services;

use App\Contracts\Repositories\WebsiteSettingRepositoryInterface;
use App\Models\WebsiteSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class WebsiteSettingService
{
    private const FILE_FIELDS = ['header_logo', 'footer_logo', 'favicon', 'og_image'];

    public function __construct(
        private WebsiteSettingRepositoryInterface $websiteSettingRepository,
    ) {}

    public function getSettings(): WebsiteSetting
    {
        return $this->websiteSettingRepository->firstOrCreate();
    }

    public function isConfigured(): bool
    {
        return $this->websiteSettingRepository->exists();
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @param  array<string, UploadedFile>  $files
     */
    public function update(array $attributes, array $files): WebsiteSetting
    {
        $websiteSetting = $this->getSettings();

        foreach (self::FILE_FIELDS as $fileField) {
            unset($attributes[$fileField]);

            if (! isset($files[$fileField])) {
                continue;
            }

            $newPath = $files[$fileField]->store('website', 'public');
            $oldPath = $websiteSetting->getAttribute($fileField);
            $attributes[$fileField] = $newPath;

            if ($oldPath) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        return $this->websiteSettingRepository->update($websiteSetting, $attributes);
    }
}

<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Resources\SiteSettingResource;
use App\Models\SiteSetting;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSiteSetting extends EditRecord
{
    protected static string $resource = SiteSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * Separate image_value from value so FileUpload never wipes plain-text values on hydration.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (($data['type'] ?? null) === SiteSetting::TYPE_IMAGE) {
            $data['image_value'] = $data['value'] ?? null;
            $data['value'] = null;
        } else {
            $data['image_value'] = null;
        }

        return $data;
    }

    /**
     * Map image_value back into the database value column for image settings.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (($data['type'] ?? null) === SiteSetting::TYPE_IMAGE) {
            $data['value'] = is_string($data['image_value'] ?? null) ? $data['image_value'] : '';
        }

        unset($data['image_value']);

        return $data;
    }
}

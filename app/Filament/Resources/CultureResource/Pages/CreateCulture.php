<?php

namespace App\Filament\Resources\CultureResource\Pages;

use App\Filament\Resources\CultureResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCulture extends CreateRecord
{
    protected static string $resource = CultureResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array {
        $data["page"] = "HOME";
        $data["section"] = "OUR_CULTURE";
        return $data;
    }
}

<?php

namespace App\Filament\Resources\TextAndLinksResource\Pages;

use App\Filament\Resources\TextAndLinksResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTextAndLinks extends CreateRecord
{
    protected static string $resource = TextAndLinksResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array {
        $data["page"] = "TEXT";
        return $data;
    }
}

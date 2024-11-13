<?php

namespace App\Filament\Resources\ValuesResource\Pages;

use App\Filament\Resources\ValuesResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateValues extends CreateRecord
{
    protected static string $resource = ValuesResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array {
        $data["page"] = "HOME";
        $data["section"] = "VALUES";
        return $data;
    }
}

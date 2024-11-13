<?php

namespace App\Filament\Resources\HiringProcessResource\Pages;

use App\Filament\Resources\HiringProcessResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHiringProcess extends CreateRecord
{
    protected static string $resource = HiringProcessResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array {
        $data["page"] = "GENERAL";
        $data["section"] = "HIRING_PROCESS";
        return $data;
    }
}

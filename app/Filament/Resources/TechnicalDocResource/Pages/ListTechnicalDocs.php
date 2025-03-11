<?php

namespace App\Filament\Resources\TechnicalDocResource\Pages;

use App\Filament\Resources\TechnicalDocResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTechnicalDocs extends ListRecords
{
    protected static string $resource = TechnicalDocResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

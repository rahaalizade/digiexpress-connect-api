<?php

namespace App\Filament\Resources\TextAndLinksResource\Pages;

use App\Filament\Resources\TextAndLinksResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTextAndLinks extends ListRecords
{
    protected static string $resource = TextAndLinksResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

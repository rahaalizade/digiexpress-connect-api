<?php

namespace App\Filament\Resources\StoryItemResource\Pages;

use App\Filament\Resources\StoryItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStoryItems extends ListRecords
{
    protected static string $resource = StoryItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

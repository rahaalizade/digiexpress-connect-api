<?php

namespace App\Filament\Resources\StoryItemResource\Pages;

use App\Filament\Resources\StoryItemResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStoryItem extends EditRecord
{
    protected static string $resource = StoryItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

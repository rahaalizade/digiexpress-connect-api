<?php

namespace App\Filament\Resources\StoryItemResource\Pages;

use App\Filament\Resources\StoryItemResource;
use App\Models\Page;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateStoryItem extends CreateRecord
{
    protected static string $resource = StoryItemResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array {
        $data["page"] = Page::STORY;
        $data["section"] = "STORY_ITEM";
        return $data;
    }
}

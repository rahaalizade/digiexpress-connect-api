<?php

namespace App\Filament\Resources\TextAndLinksResource\Pages;

use App\Filament\Resources\TextAndLinksResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTextAndLinks extends EditRecord
{
    protected static string $resource = TextAndLinksResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

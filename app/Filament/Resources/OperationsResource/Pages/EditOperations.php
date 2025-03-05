<?php

namespace App\Filament\Resources\OperationsResource\Pages;

use App\Filament\Resources\OperationsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOperations extends EditRecord
{
    protected static string $resource = OperationsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

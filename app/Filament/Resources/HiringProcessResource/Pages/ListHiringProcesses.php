<?php

namespace App\Filament\Resources\HiringProcessResource\Pages;

use App\Filament\Resources\HiringProcessResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHiringProcesses extends ListRecords
{
    protected static string $resource = HiringProcessResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

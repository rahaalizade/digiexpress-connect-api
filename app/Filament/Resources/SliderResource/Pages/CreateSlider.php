<?php

namespace App\Filament\Resources\SliderResource\Pages;

use App\Filament\Resources\SliderResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Livewire\WithFileUploads;

class CreateSlider extends CreateRecord
{
    use WithFileUploads;

    protected static string $resource = SliderResource::class;

    //    protected function mutateFormDataBeforeCreate(array $data): array {
//        return $data;
//    }
}

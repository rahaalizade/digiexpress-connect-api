<?php

namespace App\Filament\Resources\BenefitResource\Pages;

use App\Filament\Resources\BenefitResource;
use App\Models\Page;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateBenefit extends CreateRecord
{
    protected static string $resource = BenefitResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array {
        $data["page"] = Page::GENERAL;
        $data["section"] = "BENEFITS";
        return $data;
    }
}

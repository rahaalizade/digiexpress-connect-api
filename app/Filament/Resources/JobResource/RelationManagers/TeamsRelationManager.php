<?php

namespace App\Filament\Resources\JobResource\RelationManagers;

use App\Filament\Resources\JobResource;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class TeamsRelationManager extends RelationManager
{
    protected static string $relationship = 'jobs';

    public function form(Form $form): Form
    {
        return JobResource::form($form);
    }

    public function table(Table $table): Table
    {
        return JobResource::table($table);
    }
}

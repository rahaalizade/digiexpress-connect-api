<?php

namespace App\Filament\Resources\TeamsResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SubTeamsRelationManager extends RelationManager
{
    protected static string $relationship = 'sub_teams';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Fieldset::make("Team Information")->schema([
                    Forms\Components\Split::make([
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\TextInput::make("name")->required(),
                            Forms\Components\TextInput::make("name_en")->required(),
                            Forms\Components\Textarea::make("description")->required(),
                        ]),
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\TextInput::make("manager_name"),
                            Forms\Components\TextInput::make("manager_position")->default("مدیر ارشد"),
                        ])
                    ]),
                ])->columns(1),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('id'),
                Tables\Columns\TextColumn::make('name'),
                Tables\Columns\TextColumn::make('name_en'),
                Tables\Columns\TextColumn::make('description')->limit(10),
                Tables\Columns\TextColumn::make('manager_name'),
                Tables\Columns\TextColumn::make('manager_position'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeamsResource\Pages;
use App\Filament\Resources\TeamsResource\RelationManagers;
use App\Filament\Resources\TeamsResource\RelationManagers\SubTeamsRelationManager;
use App\Models\Team;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TeamsResource extends Resource
{
    protected static ?string $model = Team::class;
    protected static ?string $navigationGroup = 'Homepage & General';

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Fieldset::make("Team Information")->schema([
                    Forms\Components\Split::make([
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\TextInput::make("name")->required(),
                            Forms\Components\RichEditor::make("description")->required(),
                        ]),
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\FileUpload::make("cover")
                                ->visibility("private")
                                ->disk("s3")
                                ->required(),
                            Forms\Components\FileUpload::make("chart")
                                ->visibility("private")
                                ->disk("s3"),
                        ])
                    ]),
                ])->columns(1),
                Forms\Components\Fieldset::make("Team Information")->schema([
                    Forms\Components\TextInput::make("manager_name"),
                    Forms\Components\TextInput::make("manager_position"),
                    Forms\Components\TextInput::make("priority")
                        ->default(0)
                        ->required()
                        ->prefixIcon("heroicon-o-bars-arrow-down")
                        ->hint("Lower priority will be shown first")
                        ->numeric(),
                    Forms\Components\FileUpload::make("manager_image")
                        ->visibility("private")->disk("s3"),
                ]),
                Forms\Components\Toggle::make("visible")->label("Visible to users")
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make("name"),
                Tables\Columns\TextColumn::make("description")->html(),
                Tables\Columns\ImageColumn::make("cover")->visibility("private")->disk("s3"),
                Tables\Columns\TextColumn::make("manager_name"),
                Tables\Columns\TextColumn::make("manager_position"),
                Tables\Columns\ImageColumn::make("manager_image")->visibility("private")->disk("s3"),
                Tables\Columns\TextInputColumn::make("priority"),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            SubTeamsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTeams::route('/'),
            'create' => Pages\CreateTeams::route('/create'),
            'edit' => Pages\EditTeams::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OperationsResource\Pages;
use App\Filament\Resources\OperationsResource\RelationManagers;
use App\Models\Operation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OperationsResource extends Resource
{
    protected static ?string $model = Operation::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Fieldset::make("Title & Description")->schema([
                    Forms\Components\Split::make([
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\TextInput::make("title")->required(),
                            Forms\Components\RichEditor::make("description")->required(),
                        ]),
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\Repeater::make('buttons')
                                ->schema([
                                    Forms\Components\TextInput::make('name')->required(),
                                    Forms\Components\TextInput::make('link')->required()->default("#"),
                                    Forms\Components\Select::make('type')
                                        ->options([
                                            'filled' => 'Filled (Primary)',
                                            'outline' => 'Outline (Bordered)',
                                        ])
                                        ->default('filled')
                                        ->searchable()
                                        ->required(),
                                ])
                                ->columns(2),
                            Forms\Components\Repeater::make('extra')
                                ->label("FAQ")
                                ->schema([
                                    Forms\Components\TextInput::make('title')->required(),
                                    Forms\Components\Textarea::make('description')->required(),
                                ])
                                ->columns(1)
                        ]),
                    ]),
                ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOperations::route('/'),
            'create' => Pages\CreateOperations::route('/create'),
            'edit' => Pages\EditOperations::route('/{record}/edit'),
        ];
    }
}

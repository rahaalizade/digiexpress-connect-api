<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaperResource\Pages;
use App\Filament\Resources\PaperResource\RelationManagers;
use App\Models\Paper;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class PaperResource extends Resource
{
    protected static ?string $model = Paper::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-arrow-down';
    protected static ?string $navigationGroup = 'Information';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Fieldset::make("Content & operation")->schema([
                    Forms\Components\Split::make([
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\Select::make('categories')
                                ->relationship('categories', 'name')
                                ->preload()
                                ->multiple()
                                ->required(),
                            Forms\Components\TextInput::make("priority")
                                ->prefixIcon("heroicon-o-bars-arrow-down")
                                ->default(0)
                                ->hint("Lower priority will be shown first")
                                ->numeric(),
                            Forms\Components\TextInput::make("name")->required(),
                            Forms\Components\TextInput::make("about"),
                        ]),
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\FileUpload::make("file")
                                ->disk("s3")
                                ->visibility("private")
                                ->required(),
                            Forms\Components\Toggle::make("active")->default(true),
                            Forms\Components\Toggle::make("visible")->default(true),
                        ]),
                    ]),
                ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make("name"),
                Tables\Columns\TextColumn::make("about"),
                Tables\Columns\BooleanColumn::make("active"),
                Tables\Columns\BooleanColumn::make("visible"),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPapers::route('/'),
            'create' => Pages\CreatePaper::route('/create'),
            'edit' => Pages\EditPaper::route('/{record}/edit'),
        ];
    }
}

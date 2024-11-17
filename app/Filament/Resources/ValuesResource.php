<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ValuesResource\Pages;
use App\Filament\Resources\ValuesResource\RelationManagers;
use App\Models\Dynamic;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ValuesResource extends Resource
{
    protected static ?string $model = Dynamic::class;

    protected static ?string $navigationIcon = 'heroicon-o-cake';
    protected static ?string $modelLabel = 'Corporate Values';
    protected static ?string $navigationGroup = 'Homepage & General';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Fieldset::make("Title & Description")->schema([
                    Forms\Components\Split::make([
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\TextInput::make("title")->required(),
                            Forms\Components\Textarea::make("description")->required(),
                        ]),
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\FileUpload::make("image")->visibility("private")->disk("s3")->required(),
                        ]),
                    ]),
                ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(function () {
                return Dynamic::query()
                    ->where('page', 'HOME')
                    ->where('section', 'VALUES');
            })
            ->columns([
                Tables\Columns\TextColumn::make("title"),
                Tables\Columns\TextColumn::make("description"),
                Tables\Columns\ImageColumn::make("image")->visibility("private")->disk("s3"),
            ])
            ->filters([])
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
            'index' => Pages\ListValues::route('/'),
            'create' => Pages\CreateValues::route('/create'),
            'edit' => Pages\EditValues::route('/{record}/edit'),
        ];
    }
}

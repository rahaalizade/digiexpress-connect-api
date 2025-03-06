<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServicesResource\Pages;
use App\Filament\Resources\ServicesResource\RelationManagers;
use App\Models\Dynamic;
use App\Models\Page;
use App\Models\Services;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ServicesResource extends Resource
{
    protected static ?string $model = Dynamic::class;
    protected static ?string $navigationIcon = 'heroicon-o-arrow-top-right-on-square';
    protected static ?string $modelLabel = 'Services';
    protected static ?string $navigationGroup = 'Homepage & General';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Fieldset::make("Title & Description")->schema([
                    Forms\Components\Split::make([
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\TextInput::make("title")->required(),
                            Forms\Components\TextInput::make("link")->default("#")
                            ->hint("use /sample for internal links, and https://www.digikala.com for external links!"),
                            Forms\Components\TextInput::make("priority")
                                ->prefixIcon("heroicon-o-bars-arrow-down")
                                ->hint("Lower priority will be shown first")
                                ->default(1)
                                ->numeric(),
                        ]),
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\FileUpload::make("image")
                                ->hint("1:1 and 40px * 40px preferred.")
                                ->visibility("private")->disk("s3")->required(),
                            Forms\Components\ColorPicker::make("color")->default("#223F99"),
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
                    ->where('page', Page::HOME)
                    ->where('section', 'SERVICES');
            })
            ->columns([
                Tables\Columns\TextColumn::make("title"),
                Tables\Columns\TextColumn::make("link"),
                Tables\Columns\ColorColumn::make("color"),
                Tables\Columns\ImageColumn::make("image")->visibility("private")->disk("s3"),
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
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateServices::route('/create'),
            'edit' => Pages\EditServices::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HiringProcessResource\Pages;
use App\Filament\Resources\HiringProcessResource\RelationManagers;
use App\Models\Dynamic;
use App\Models\HiringProcess;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HiringProcessResource extends Resource
{
    protected static ?string $model = Dynamic::class;
    protected static ?string $navigationIcon = 'heroicon-o-map';
    protected static ?string $modelLabel = 'Hiring Process';
    protected static ?string $navigationGroup = 'Homepage & General';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Fieldset::make("Title & Description")->schema([
                    Forms\Components\Split::make([
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\TextInput::make("title")->required(),
                            Forms\Components\TextInput::make("priority")->numeric(true)->default(0)->required(),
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
                    ->where('page', Page::GENERAL)
                    ->where('section', 'HIRING_PROCESS');
            })
            ->columns([
                Tables\Columns\TextColumn::make("title"),
                Tables\Columns\TextInputColumn::make("priority"),
                Tables\Columns\ImageColumn::make("image")->visibility("private")->disk("s3"),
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
            'index' => Pages\ListHiringProcesses::route('/'),
            'create' => Pages\CreateHiringProcess::route('/create'),
            'edit' => Pages\EditHiringProcess::route('/{record}/edit'),
        ];
    }
}

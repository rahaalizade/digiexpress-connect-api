<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StoryItemResource\Pages;
use App\Filament\Resources\StoryItemResource\RelationManagers;
use App\Models\Dynamic;
use App\Models\Page;
use App\Models\StoryItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StoryItemResource extends Resource
{
    protected static ?string $model = Dynamic::class;

    protected static ?string $navigationIcon = 'heroicon-o-face-smile';

    protected static ?string $modelLabel = 'Story';

    protected static ?string $navigationGroup = 'Story';
    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Fieldset::make("Title & Description")->schema([
                    Forms\Components\Split::make([
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\TextInput::make("title")->required(),
                            Forms\Components\RichEditor::make("description")->required(),
                            Forms\Components\TextInput::make("priority")->numeric(true)->default(0)->required(),
                        ]),
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\TextInput::make("additional")->label("When")->helperText("For ex: فروردین ۱۳۴۲")->required(),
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
                    ->where('page', Page::STORY)
                    ->where('section', 'STORY_ITEM');
            })
            ->columns([
                Tables\Columns\TextColumn::make("title"),
                Tables\Columns\TextColumn::make("description")->html(),
                Tables\Columns\TextColumn::make("additional"),
                Tables\Columns\TextColumn::make("priority"),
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
            'index' => Pages\ListStoryItems::route('/'),
            'create' => Pages\CreateStoryItem::route('/create'),
            'edit' => Pages\EditStoryItem::route('/{record}/edit'),
        ];
    }
}

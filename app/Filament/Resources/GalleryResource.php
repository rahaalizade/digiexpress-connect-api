<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryResource\Pages;
use App\Filament\Resources\GalleryResource\RelationManagers;
use App\Models\Gallery;
use App\Models\Team;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class GalleryResource extends Resource
{
    protected static ?string $model = Gallery::class;
    protected static ?string $navigationGroup = 'Media';
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Fieldset::make("Team Information")->schema([
                    Forms\Components\Split::make([
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\TextInput::make("title")->required()
                                ->helperText("Title of picture in gallery"),
                            Forms\Components\Textarea::make("description")->required(),
                        ]),
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\Select::make("team_id")->label("Team")
                                ->options(Team::all()->pluck('name', 'id'))->required()->searchable()
                        ]),
                    ]),
                ])->columns(1),

                Forms\Components\Select::make("type")->options([
                    "image" => "Image",
                    "video" => "Video",
                ])->default("image")->required(),
                Forms\Components\FileUpload::make("image")
                    ->image()
                    ->imageEditor()
                    ->imageEditorAspectRatios([
                        '1:1',
                    ])
                    ->visibility("private")
                    ->disk("s3")
                    ->required(),
                Forms\Components\FileUpload::make("cover")
                    ->image()
                    ->imageEditor()
                    ->imageEditorAspectRatios([
                        '1:1',
                    ])
                    ->visibility("private")
                    ->disk("s3"),
                Forms\Components\Select::make("ratio")->options([
                    "16:6",
                ])->helperText("it's not required"),
                Forms\Components\TextInput::make("link")->default("#"),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make("team.name"),
                Tables\Columns\TextColumn::make("title"),
                Tables\Columns\TextColumn::make("description")->html(),
                Tables\Columns\ImageColumn::make("image")->visibility("private")->disk("s3"),
                Tables\Columns\TextColumn::make("title"),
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
            'index' => Pages\ListGalleries::route('/'),
            'create' => Pages\CreateGallery::route('/create'),
            'edit' => Pages\EditGallery::route('/{record}/edit'),
        ];
    }
}

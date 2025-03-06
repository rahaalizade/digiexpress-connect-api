<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Filament\Resources\BannerResource\RelationManagers;
use App\Models\Banner;
use App\Models\Page;
use App\Models\Section;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static ?string $navigationIcon = 'heroicon-o-square-2-stack';
    protected static ?string $navigationGroup = 'Media';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make("Positions")->columns(2)->schema([
                    Forms\Components\Select::make("page")
                        ->options(Page::PAGES)
                        ->native(false)
                        ->searchable()->live(true),
                    Forms\Components\Select::make("section")
                        ->options(fn(Forms\Get $get) => $get('page') ? Section::ALL_SECTIONS[$get('page')] : Section::ALL_SECTIONS)
                        ->native(false)
                        ->searchable(),
                ]),
                Forms\Components\Section::make("Banner")->columns(2)->schema([
                    Forms\Components\FileUpload::make("image")->visibility("private")->disk("s3"),
                    Forms\Components\FileUpload::make("image_mobile")->visibility("private")->disk("s3"),
                    Forms\Components\Select::make("type")
                        ->options(Banner::TYPES)
                        ->native(false)
                        ->default("C")
                        ->searchable(),
                ]),
                Forms\Components\TextInput::make("link")
                    ->default("#")
                    ->helperText("For internal links use: /link/to and for external ones: https://****")
                ,
                Forms\Components\Toggle::make("active")
                    ->helperText("Banner is visible only when it's in active mode"),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make("page"),
                Tables\Columns\TextColumn::make("section"),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->getStateUsing(fn(Banner $record): string => $record->active ? 'Published' : 'Draft')
                    ->colors([
                        'success' => 'Published',
                    ])->toggleable(),
                Tables\Columns\TextColumn::make("type"),
                Tables\Columns\ImageColumn::make("image")->disk("s3"),
                Tables\Columns\ImageColumn::make("image_mobile")->disk("s3"),
                Tables\Columns\TextColumn::make("link"),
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
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }
}

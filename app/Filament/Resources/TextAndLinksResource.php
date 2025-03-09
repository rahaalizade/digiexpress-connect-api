<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TextAndLinksResource\Pages;
use App\Filament\Resources\TextAndLinksResource\RelationManagers;
use App\Models\Dynamic;
use App\Models\Page;
use App\Models\Section;
use App\Models\TextAndLinks;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TextAndLinksResource extends Resource
{
    protected static ?string $model = Dynamic::class;
    protected static ?string $navigationIcon = 'heroicon-o-link';
    protected static ?string $navigationGroup = 'Homepage & General';
    protected static ?string $modelLabel = 'Dynamic Information';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make("Positions")->columns(2)->schema([
                    Forms\Components\Select::make("section")
                        ->options(Section::ALL_SECTIONS[Page::TEXT])
                        ->native(false)
                        ->required()
                        ->searchable(),
                ]),

                Forms\Components\Fieldset::make("Title & Description")->schema([
                    Forms\Components\Split::make([
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\TextInput::make("title")->required(),
                            Forms\Components\Textarea::make("description"),
                        ]),
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\TextInput::make("link")->default("#"),
                            Forms\Components\FileUpload::make("image")->visibility("private")->disk("s3"),
                        ]),
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\FileUpload::make("video")->visibility("private")->disk("s3"),
                            Forms\Components\FileUpload::make("video_thumbnail")->visibility("private")->disk("s3"),
                        ]),
                    ]),
                    Forms\Components\Split::make([
                        Forms\Components\TextInput::make("priority")
                            ->default(0)
                            ->prefixIcon("heroicon-o-bars-arrow-down")
                            ->hint("Lower priority will be shown first")
                            ->numeric(),
                    ]),
                ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(function () {
                return Dynamic::query()
                    ->where('page', Page::TEXT)
                    ->whereIn('section', array_keys(Section::ALL_SECTIONS[Page::TEXT]));
            })
            ->columns([
                Tables\Columns\TextColumn::make("section")->badge()->color('success'),
                Tables\Columns\TextColumn::make("title"),
                Tables\Columns\TextColumn::make("description")
                    ->limit(50)
                    ->html(),
                Tables\Columns\TextColumn::make("link"),
                Tables\Columns\TextInputColumn::make("priority"),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('section')
                    ->options(Section::ALL_SECTIONS[Page::TEXT])
                    ->label('Section'),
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
            'index' => Pages\ListTextAndLinks::route('/'),
            'create' => Pages\CreateTextAndLinks::route('/create'),
            'edit' => Pages\EditTextAndLinks::route('/{record}/edit'),
        ];
    }
}

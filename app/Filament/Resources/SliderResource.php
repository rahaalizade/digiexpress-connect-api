<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SliderResource\Pages;
use App\Filament\Resources\SliderResource\RelationManagers;
use App\Models\Page;
use App\Models\Section;
use App\Models\Slider;
use App\Models\Team;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Concerns\InteractsWithFormActions;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Livewire\WithFileUploads;

class SliderResource extends Resource
{
    protected static ?string $model = Slider::class;
    protected static ?string $navigationGroup = 'Media';
    protected static ?string $navigationIcon = 'heroicon-o-code-bracket-square';

    use WithFileUploads;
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
                Forms\Components\Fieldset::make("Slide Information")->schema([
                    Forms\Components\FileUpload::make("image")
                        ->preserveFilenames()
                        ->placeholder('Image')
                        ->disk("s3")
                        ->visibility("private")
                        ->directory('photos'),
                    Forms\Components\FileUpload::make("image_mobile")
                        ->preserveFilenames()
                        ->placeholder('Image')
                        ->disk("s3")
                        ->visibility("private")
                        ->directory('photos'),
                    Forms\Components\TextInput::make("alt"),
                    Forms\Components\TextInput::make("link")->default("#"),
                ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make("page"),
                Tables\Columns\TextColumn::make("section"),
                Tables\Columns\ImageColumn::make("image")->visibility("private")->disk("s3"),
                Tables\Columns\TextColumn::make("alt"),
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
            'index' => Pages\ListSliders::route('/'),
            'create' => Pages\CreateSlider::route('/create'),
            'edit' => Pages\EditSlider::route('/{record}/edit'),
        ];
    }
}

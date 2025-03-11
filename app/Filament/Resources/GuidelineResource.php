<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GuidelineResource\Pages;
use App\Filament\Resources\GuidelineResource\RelationManagers;
use App\Models\Guideline;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class GuidelineResource extends Resource
{
    protected static ?string $model = Guideline::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = "Information";

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Fieldset::make("General Information")->schema([
                    Forms\Components\TextInput::make("title")->required(),
                    Forms\Components\TextInput::make("slug")
                        ->default(Str::random(20))
                        ->hint("This will be used in the URL to access the form")
                        ->required(),
                    Forms\Components\Textarea::make("description"),
                ]),
                Forms\Components\Fieldset::make("Content & operation")->schema([
                    Forms\Components\Repeater::make('content')
                        ->label("Sections")
                        ->columns(2)
                        ->schema([
                            Forms\Components\TextInput::make('id')
                                ->default(Str::random(20))
                                ->required(),
                            Forms\Components\TextInput::make('title')->required(),
                            Forms\Components\FileUpload::make('icon')
                                ->disk("s3")
                                ->visibility("private"),
                            Forms\Components\Repeater::make('sub_sections')
                                ->inlineLabel()
                                ->collapsible()
                                ->columnSpan(2)
                                ->itemLabel(fn(array $state): ?string => $state['title'] ?? null)                                ->hint('Add sub sections to this section')
                                ->schema([
                                    Forms\Components\TextInput::make('id')
                                        ->default(Str::random(20))
                                        ->required(),
                                    Forms\Components\TextInput::make('title')->required(),
                                    Forms\Components\RichEditor::make('content')->required(),
                                    Forms\Components\FileUpload::make('video')
                                        ->disk("s3")
                                        ->visibility("private"),
                                    Forms\Components\FileUpload::make('video_cover')
                                        ->disk("s3")
                                        ->visibility("private"),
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
                                        ->columns(3),
                                ]),
                        ]),
                ])->columns(1),
            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make("title")->searchable(),
                Tables\Columns\TextColumn::make("description")->searchable(),
                Tables\Columns\TextColumn::make("slug")->badge()->searchable(),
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
            'index' => Pages\ListGuidelines::route('/'),
            'create' => Pages\CreateGuideline::route('/create'),
            'edit' => Pages\EditGuideline::route('/{record}/edit'),
        ];
    }
}

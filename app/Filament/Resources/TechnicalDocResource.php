<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TechnicalDocResource\Pages;
use App\Filament\Resources\TechnicalDocResource\RelationManagers;
use App\Models\TechnicalDoc;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class TechnicalDocResource extends Resource
{
    protected static ?string $model = TechnicalDoc::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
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
                        ->collapsible()
                        ->label("Topics")
                        ->columns(2)
                        ->schema([
                            Forms\Components\TextInput::make('id')
                                ->default(Str::random(20))
                                ->required(),
                            Forms\Components\TextInput::make('title')->required(),
                            Forms\Components\Repeater::make('sub_topics')
                                ->inlineLabel()
                                ->collapsible()
                                ->columnSpan(2)
                                ->itemLabel(fn(array $state): ?string => $state['title'] ?? null)                                ->hint('Add sub sections to this section')
                                ->schema([
                                    Forms\Components\TextInput::make('id')
                                        ->default(Str::random(20))
                                        ->required(),
                                    Forms\Components\FileUpload::make('icon')
                                        ->disk("s3")
                                        ->visibility("private"),
                                    Forms\Components\TextInput::make('title')->required(),
                                    Forms\Components\RichEditor::make('content')->required(),
                                    Forms\Components\Repeater::make('sections')
                                        ->schema([
                                            Forms\Components\TextInput::make('title')->required(),
                                            Forms\Components\RichEditor::make('content')->required(),
                                        ])
                                        ->columns(1),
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
            'index' => Pages\ListTechnicalDocs::route('/'),
            'create' => Pages\CreateTechnicalDoc::route('/create'),
            'edit' => Pages\EditTechnicalDoc::route('/{record}/edit'),
        ];
    }
}

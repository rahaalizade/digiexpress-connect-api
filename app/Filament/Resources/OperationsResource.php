<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OperationsResource\Pages;
use App\Filament\Resources\OperationsResource\RelationManagers;
use App\Models\Operation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class OperationsResource extends Resource
{
    protected static ?string $model = Operation::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-path-rounded-square';
    protected static ?string $navigationGroup = 'Information';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Fieldset::make("Content & operation")->schema([
                    Forms\Components\Split::make([
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\Select::make('categories')
                                ->relationship('categories', 'name')
                                ->preload()
                                ->multiple()
                                ->required(),
                            Forms\Components\TextInput::make("priority")
                                ->prefixIcon("heroicon-o-bars-arrow-down")
                                ->hint("Lower priority will be shown first")
                                ->numeric(),
                            Forms\Components\TextInput::make("title")->required(),
                            Forms\Components\RichEditor::make("description")
                                ->fileAttachmentsDisk('s3')
                                ->fileAttachmentsVisibility('private')
                                ->required(),
                            Forms\Components\TextInput::make('slug')
                                ->default(Str::random(10))
                                ->hint("This will be used in the URL to access the form")
                                ->required(),
                            Forms\Components\FileUpload::make("video")->visibility("private")->disk("s3"),
                        ]),
                        Forms\Components\Grid::make(1)->schema([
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
                                    Forms\Components\FileUpload::make('icon')->visibility("private")->disk("s3"),
                                ])
                                ->columns(2),
                            Forms\Components\Repeater::make('extra')
                                ->label("FAQ")
                                ->schema([
                                    Forms\Components\TextInput::make('title')->required(),
                                    Forms\Components\Textarea::make('description')->required(),
                                ])
                                ->columns(1)
                        ]),
                    ]),
                ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make("title")->searchable(),
                Tables\Columns\TextColumn::make("description")->html()->limit(20)->searchable(),
                Tables\Columns\TextColumn::make("slug")->badge(),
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
            'index' => Pages\ListOperations::route('/'),
            'create' => Pages\CreateOperations::route('/create'),
            'edit' => Pages\EditOperations::route('/{record}/edit'),
        ];
    }
}

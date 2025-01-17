<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FormResource\Pages;
use App\Filament\Resources\FormResource\RelationManagers;
use App\Filament\Resources\SubmissionResource\Pages\EditSubmission;
use App\Filament\Resources\SubmissionResource\Pages\ListSubmissions;
use App\Models\Form;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form as FilamentForm;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class FormResource extends Resource
{
    protected static ?string $model = Form::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup = 'Forms';

    public static function form(FilamentForm $form): FilamentForm
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Form Information')->columns(2)->schema([
                    Forms\Components\FileUpload::make('image')
                        ->image()
                        ->required()
                        ->visibility("private")
                        ->disk("s3"),
                    Forms\Components\TextInput::make('title')->required(),
                    Forms\Components\TextInput::make('subtitle')->required(),
                    Forms\Components\TextInput::make('slug')
                        ->default(Str::random(10))
                        ->hint("This will be used in the URL to access the form")
                        ->required(),
                    Forms\Components\TextInput::make('description_title')->required(),
                    Forms\Components\Textarea::make('description'),
                ]),
                Forms\Components\Section::make('Form Schema')->columns(1)->schema([
                    Forms\Components\Repeater::make("schema")
                        ->columns(2)
                        ->schema([
                        Forms\Components\TextInput::make('name')->hint("ENGLISH ONLY")->required(),
                        Forms\Components\TextInput::make('label')->required(),
                        Forms\Components\TextInput::make('placeholder'),
                        Forms\Components\TextInput::make('hint'),
                        Forms\Components\Select::make('type')->options([
                            'text' => 'Text',
                            'textarea' => 'Textarea',
                            'select' => 'Select',
                            'checkbox' => 'Checkbox',
                            'radio' => 'Radio',
                            'file' => 'File',
                            'date' => 'Date',
                        ])->required()->live(),
                        Forms\Components\TextInput::make('options')
                            ->hidden(fn (Forms\Get $get) => ! in_array($get('type'), ['select', 'checkbox', 'radio']))
                            ->live()
                            ->hint("Comma separated values for select, radio, and checkbox types"),
                        Forms\Components\Checkbox::make('required')->columnSpan(1)->hint("This field is required"),
                    ])
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('subtitle')->searchable(),
                Tables\Columns\TextColumn::make('slug')->searchable(),
                Tables\Columns\TextColumn::make('description_title')->searchable(),
                Tables\Columns\TextColumn::make('description')->searchable(),
                Tables\Columns\TextColumn::make('count_of_submissions')->badge()->searchable(),
                Tables\Columns\TextColumn::make('created_at')->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('submissions')
                    ->label('Submissions')
                    ->link()
                    ->url(
                        fn($record) => ListSubmissions::getUrl(['form' => $record->id])
                    )->icon('heroicon-o-paper-airplane'),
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
            RelationManagers\SubmissionsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListForms::route('/'),
            'create' => Pages\CreateForm::route('/create'),
            'edit' => Pages\EditForm::route('/{record}/edit'),
        ];
    }
}

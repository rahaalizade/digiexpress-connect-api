<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubmissionResource\Pages;
use App\Filament\Resources\SubmissionResource\RelationManagers;
use App\Models\Submission;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Storage;

class SubmissionResource extends Resource
{
    protected static ?string $model = Submission::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document';
    protected static ?string $navigationGroup = 'Forms';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Submission Information')->columns(2)->schema([
                    Forms\Components\TextInput::make('created_at'),
                    Forms\Components\Repeater::make('data')
                        ->columns(1)
                        ->schema([
                            Forms\Components\TextInput::make('name'),
                            Forms\Components\TextInput::make('type')->live(),
                            Forms\Components\TextInput::make('value')
                                ->hidden(fn(Forms\Get $get)=>$get('type') === 'file')
                                ->live(),
//                            Forms\Components\Actions::make([
//                                Action::make('Download')
//                                    ->link()
//                                    ->url(Storage::disk('s3')->get($form->schema['value'])),
//                            ])->hidden(fn(Forms\Get $get)=>$get('type') !== 'file'),
                            Forms\Components\FileUpload::make('value')
                                ->hidden(fn(Forms\Get $get)=>$get('type') !== 'file')
                                ->image()
                                ->visibility('private')
                                ->disk('s3')
                                ->live(),
                        ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('form.title')->searchable(),
                Tables\Columns\TextColumn::make('form.slug')
                    ->badge()
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->searchable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('form_id')->options(\App\Models\Form::all()->pluck('title', 'id')->toArray()),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSubmissions::route('/'),
            'create' => Pages\CreateSubmission::route('/create'),
            'edit' => Pages\EditSubmission::route('/{record}/edit'),
        ];
    }
}

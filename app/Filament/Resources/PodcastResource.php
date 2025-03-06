<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PodcastResource\Pages;
use App\Filament\Resources\PodcastResource\RelationManagers;
use App\Models\Podcast;
use App\Models\Post;
use App\Models\Team;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PodcastResource extends Resource
{
    protected static ?string $model = Podcast::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Media';
    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Split::make([
                    Forms\Components\Section::make("Podcast Information")->schema([
                        Forms\Components\FileUpload::make("cover")
                            ->visibility("private")
                            ->disk("s3"),
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\TextInput::make('title')
                                ->label('Title')
                                ->required()
                                ->placeholder('Enter the title of the post'),
                            Forms\Components\RichEditor::make('body')
                                ->label('Content')
                                ->required()
                                ->placeholder('Enter the content of the post'),
                            Forms\Components\RichEditor::make('summary')
                                ->hint("Max 400 characters")
                                ->maxLength(400)
                                ->label('Overview (Summary)')
                                ->required()
                                ->placeholder('A summary of the podcast to show on the lists'),
                            Forms\Components\Textarea::make("embed")
                                ->label("Embed")
                                ->hint("Paste PodBean embed code here")
                                ->required(),
                        ]),
                    ])->columnSpan(5),
                    Forms\Components\Grid::make()->schema([
                        Forms\Components\Section::make("Publish Information")->schema([
                            Forms\Components\Toggle::make("published")->label("Published"),
                            Forms\Components\Select::make("team_id")->label("Team")
                                ->options(Team::all()->pluck('name', 'id'))->required()->searchable(),
                            Forms\Components\TextInput::make("likes")->default(0)->numeric(),
                            Forms\Components\TextInput::make("views")->default(0)->numeric()
                        ]),
                    ])->grow(false)
                ])->columns(5)->columnSpan("2")
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('cover')->label('Cover'),
                Tables\Columns\TextColumn::make("title")->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->getStateUsing(fn(Podcast $record): string => $record->published ? 'Published' : 'Draft')
                    ->colors([
                        'success' => 'Published',
                        'warning' => 'Draft',
                    ])->toggleable(),
                Tables\Columns\TextColumn::make('team.name')->label('Team'),
                Tables\Columns\TextColumn::make('likes')->label('Likes'),
                Tables\Columns\TextColumn::make('views')->label('Views'),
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
            'index' => Pages\ListPodcasts::route('/'),
            'create' => Pages\CreatePodcast::route('/create'),
            'edit' => Pages\EditPodcast::route('/{record}/edit'),
        ];
    }
}

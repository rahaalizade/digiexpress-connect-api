<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Filament\Resources\PostResource\RelationManagers;
use App\Models\Post;
use App\Models\Team;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationGroup = 'Media';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Split::make([
                    Forms\Components\Section::make("Post Information")->schema([
                        Forms\Components\Split::make([
                            Forms\Components\FileUpload::make("cover")
                                ->visibility("private")
                                ->disk("s3")
                                ->hint("Recommended ratio: 20 : 7"),
                            Forms\Components\FileUpload::make("secondary_cover")
                                ->visibility("private")
                                ->disk("s3")
                                ->hint("Recommended ratio: 25 : 14"),
                        ]),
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
                                ->placeholder('A summary of the post to show on the lists'),
                        ]),
                    ])->columnSpan(5),
                    Forms\Components\Grid::make()->schema([
                        Forms\Components\Section::make("Publish Information")->schema([
                            Forms\Components\Toggle::make("published")->label("Published"),
                            Forms\Components\Select::make('categories')
                                ->relationship('categories', 'name')
                                ->preload()
                                ->multiple()
                                ->required(),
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
                    ->getStateUsing(fn(Post $record): string => $record->published ? 'Published' : 'Draft')
                    ->colors([
                        'success' => 'Published',
                        'warning' => 'Draft',
                    ])->toggleable(),
                Tables\Columns\TextColumn::make("summary")->html()->limit(30)->searchable(),
                Tables\Columns\TextColumn::make("team.name")->label("Team"),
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
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}

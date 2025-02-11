<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JobResource\Pages;
use App\Filament\Resources\JobResource\Widgets\StatsOverview;
use App\Models\JobPosition;
use App\Models\Team;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class JobResource extends Resource
{
    protected static ?string $model = JobPosition::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Fieldset::make("Team Information")->schema([
                    Forms\Components\Split::make([
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\TextInput::make("name")->required()
                                ->helperText("Please write down position name in persian"),
                            Forms\Components\TextInput::make("name_en")
                                ->label("Name in english")
                                ->helperText("Please write down position name in english")
                                ->required(),
                            Forms\Components\Textarea::make("description")->required(),
                            Forms\Components\RichEditor::make("body")->required(),
                        ]),
                        Forms\Components\Grid::make(1)->schema([
                            Forms\Components\FileUpload::make("cover")
                                ->visibility("private")
                                ->disk("s3"),
                            Forms\Components\Select::make("team_id")->label("Team")
                                ->options(Team::all()->pluck('name', 'id'))->required()->searchable(),
                            Forms\Components\TextInput::make("cando_url")->label("Cando Link")->required()
                                ->helperText("Please write down position name in persian"),

                        ]),
                    ]),
                ])->columns(1),
                Forms\Components\Fieldset::make("Position Special Information")->schema([
                    Forms\Components\TextInput::make("location")->required(),
                    Forms\Components\TextInput::make("working_days")->required(),
                    Forms\Components\TextInput::make("level")->required(),
                    Forms\Components\TextInput::make("age")->required(),
                    Forms\Components\Select::make("gender")->options([
                        "mis" => "خانم",
                        "mr" => "آقا",
                        "both" => "مهم نیست",
                    ])->default("both")->required(),
                ]),
                Forms\Components\Fieldset::make("Position Special Information")->schema([
                    Forms\Components\TextInput::make("priority")
                        ->prefixIcon("heroicon-o-bars-arrow-down")
                        ->hint("Higher priority will be shown first")
                        ->numeric(),
                    Forms\Components\Toggle::make("active")->label("Is this position active?"),
                    Forms\Components\Toggle::make("visible")->label("Visible to users")
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make("name"),
                Tables\Columns\TextColumn::make("team.name")->label("Team"),
                Tables\Columns\TextColumn::make("name_en"),
                Tables\Columns\TextColumn::make("level"),
                Tables\Columns\TextInputColumn::make("priority"),
                Tables\Columns\ToggleColumn::make("active"),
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
            'index' => Pages\ListJobs::route('/'),
            'create' => Pages\CreateJob::route('/create'),
            'edit' => Pages\EditJob::route('/{record}/edit'),
        ];
    }

    public static function getWidgets(): array
    {
        return [
            StatsOverview::make()
        ];
    }
}

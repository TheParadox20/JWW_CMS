<?php

namespace App\Filament\Resources\Videos;

use App\Enums\AssetKind;
use App\Filament\Resources\Assets\Components\AssetPicker;
use App\Filament\Resources\Videos\Pages\ManageVideos;
use App\Models\Video;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use UnitEnum;

class VideoResource extends Resource
{
    protected static ?string $model = Video::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFilm;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?string $navigationLabel = 'Videos (Waihenya Briefs)';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set, ?string $state): void {
                        if (blank($get('slug'))) {
                            $set('slug', Str::slug((string) $state));
                        }
                    }),
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->alphaDash()
                    ->unique(ignoreRecord: true)
                    ->helperText('Used to link the comment thread to this video.'),
                Grid::make(2)->schema([
                    TextInput::make('category')
                        ->required()
                        ->maxLength(255)
                        ->default('WAIHENYA BRIEFS')
                        ->helperText('Shown in capitals above the title, e.g. INTRODUCTION.'),
                    TextInput::make('duration_label')
                        ->label('Duration')
                        ->maxLength(255)
                        ->placeholder('1 MIN 47 SEC'),
                ])->columnSpanFull(),
                Textarea::make('description')
                    ->rows(3)
                    ->columnSpanFull(),
                AssetPicker::make('video_asset_id', 'videoAsset', AssetKind::Video)
                    ->label('Video file')
                    ->required()
                    ->columnSpanFull(),
                AssetPicker::make('poster_asset_id', 'posterAsset', AssetKind::Image)
                    ->label('Poster image')
                    ->helperText('Shown before the video plays. Optional.')
                    ->columnSpanFull(),
                TextInput::make('accessible_label')
                    ->label('Screen reader label')
                    ->maxLength(255)
                    ->helperText('Leave empty to use the title.')
                    ->columnSpanFull(),
                Toggle::make('is_published')
                    ->label('Show on the site')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('posterAsset')->withCount('comments'))
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('poster')
                    ->state(fn (Video $record): ?string => $record->posterAsset?->url)
                    ->imageHeight(48)
                    ->imageWidth(80),
                TextColumn::make('title')
                    ->description(fn (Video $record): string => collect([$record->category, $record->duration_label])->filter()->implode(' · '))
                    ->searchable(['title', 'category', 'description']),
                TextColumn::make('comments_count')
                    ->label('Comments')
                    ->badge(),
                ToggleColumn::make('is_published')
                    ->label('Published'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageVideos::route('/'),
        ];
    }
}

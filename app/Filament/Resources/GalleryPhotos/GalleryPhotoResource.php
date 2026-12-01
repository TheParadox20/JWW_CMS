<?php

namespace App\Filament\Resources\GalleryPhotos;

use App\Enums\AssetKind;
use App\Filament\Resources\Assets\Components\AssetPicker;
use App\Filament\Resources\GalleryPhotos\Pages\ManageGalleryPhotos;
use App\Models\GalleryPhoto;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class GalleryPhotoResource extends Resource
{
    protected static ?string $model = GalleryPhoto::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?string $navigationLabel = 'Photo gallery';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'caption';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                AssetPicker::make('image_asset_id', 'imageAsset', AssetKind::Image)
                    ->label('Photo')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('caption')
                    ->required()
                    ->maxLength(255)
                    ->helperText('Shown under the photo, after its number.')
                    ->columnSpanFull(),
                TextInput::make('alt')
                    ->label('Alt text')
                    ->maxLength(255)
                    ->helperText("Describe the photo for screen readers. Leave empty to use the photo's default alt text.")
                    ->columnSpanFull(),
                Toggle::make('is_published')
                    ->label('Show on the site')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('imageAsset'))
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('sort_order')
                    ->label('#')
                    ->formatStateUsing(fn (int $state): string => str_pad((string) $state, 2, '0', STR_PAD_LEFT)),
                ImageColumn::make('photo')
                    ->state(fn (GalleryPhoto $record): ?string => $record->imageAsset?->url)
                    ->imageHeight(56)
                    ->imageWidth(80),
                TextColumn::make('caption')
                    ->description(fn (GalleryPhoto $record): ?string => $record->alt ?? $record->imageAsset?->alt)
                    ->searchable(['caption', 'alt'])
                    ->wrap(),
                ToggleColumn::make('is_published')
                    ->label('Published'),
            ])
            ->filters([
                TernaryFilter::make('is_published')->label('Published'),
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
            'index' => ManageGalleryPhotos::route('/'),
        ];
    }
}

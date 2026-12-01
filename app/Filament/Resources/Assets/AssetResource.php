<?php

namespace App\Filament\Resources\Assets;

use App\Enums\AssetKind;
use App\Filament\Resources\Assets\Pages\ManageAssets;
use App\Filament\Resources\Assets\Schemas\AssetForm;
use App\Models\Asset;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Number;
use UnitEnum;

class AssetResource extends Resource
{
    protected static ?string $model = Asset::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    protected static string|UnitEnum|null $navigationGroup = 'Media';

    protected static ?string $navigationLabel = 'Media library';

    protected static ?string $recordTitleAttribute = 'original_name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components(AssetForm::components());
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withCount(Asset::USAGE_RELATIONS))
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('preview')
                    ->state(fn (Asset $record): ?string => $record->isImage() ? $record->url : null)
                    ->imageHeight(48)
                    ->imageWidth(64),
                TextColumn::make('original_name')
                    ->label('Name')
                    ->description(fn (Asset $record): ?string => $record->path ?? $record->external_url)
                    ->searchable(['original_name', 'path', 'external_url', 'alt'])
                    ->wrap(),
                TextColumn::make('mime_type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => AssetKind::fromMimeType($state)?->getLabel() ?? ($state ?? 'Unknown')),
                TextColumn::make('size')
                    ->formatStateUsing(fn (?int $state): ?string => $state ? Number::fileSize($state, precision: 1) : null)
                    ->sortable(),
                TextColumn::make('dimensions')
                    ->state(fn (Asset $record): ?string => $record->width ? "{$record->width} × {$record->height}" : null),
                TextColumn::make('usage')
                    ->label('Used by')
                    ->state(fn (Asset $record): int => collect(Asset::USAGE_RELATIONS)->sum(fn (string $relation): int => $record->{str($relation)->snake().'_count'}))
                    ->formatStateUsing(fn (int $state): string => $state === 0 ? 'Unused' : trans_choice(':count record|:count records', $state))
                    ->badge()
                    ->color(fn (int $state): string => $state === 0 ? 'gray' : 'success'),
                TextColumn::make('created_at')
                    ->label('Uploaded')
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('kind')
                    ->options(AssetKind::class)
                    ->query(fn (Builder $query, array $data): Builder => match (AssetKind::tryFrom((string) $data['value'])) {
                        AssetKind::Image => $query->images(),
                        AssetKind::Video => $query->videos(),
                        AssetKind::Document => $query->documents(),
                        null => $query,
                    }),
            ])
            ->recordActions([
                Action::make('open')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (Asset $record): ?string => $record->url)
                    ->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make()
                    ->disabled(fn (Asset $record): bool => $record->isInUse())
                    ->tooltip(fn (Asset $record): ?string => $record->isInUse() ? 'Remove it from the records that use it before deleting.' : null),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAssets::route('/'),
        ];
    }
}

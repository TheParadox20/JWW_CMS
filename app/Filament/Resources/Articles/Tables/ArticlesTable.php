<?php

namespace App\Filament\Resources\Articles\Tables;

use App\Enums\ArticleType;
use App\Models\Article;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ArticlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withCount('comments'))
            ->defaultSort('published_at', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->description(fn (Article $record): string => $record->subtitle)
                    ->searchable(['title', 'subtitle', 'category'])
                    ->wrap(),
                TextColumn::make('type')
                    ->badge(),
                TextColumn::make('category')
                    ->toggleable(),
                TextColumn::make('status')
                    ->state(fn (Article $record): string => match (true) {
                        $record->published_at === null => 'Draft',
                        $record->published_at->isFuture() => 'Scheduled',
                        default => 'Published',
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Draft' => 'gray',
                        'Scheduled' => 'warning',
                        default => 'success',
                    }),
                TextColumn::make('published_at')
                    ->label('Publish date')
                    ->date()
                    ->sortable(),
                IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean(),
                TextColumn::make('comments_count')
                    ->label('Comments')
                    ->badge()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('type')->options(ArticleType::class),
                TernaryFilter::make('published_at')
                    ->label('Published')
                    ->nullable()
                    ->queries(
                        true: fn (Builder $query): Builder => $query->published(),
                        false: fn (Builder $query): Builder => $query->where(fn (Builder $query) => $query->whereNull('published_at')->orWhere('published_at', '>', now())),
                    ),
                TernaryFilter::make('is_featured')->label('Featured'),
            ])
            ->recordActions([
                Action::make('view')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (Article $record): string => route('blog.show', $record))
                    ->openUrlInNewTab()
                    ->visible(fn (Article $record): bool => $record->isPublished()),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

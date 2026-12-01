<?php

namespace App\Filament\Resources\Comments;

use App\Filament\Resources\Comments\Pages\ManageComments;
use App\Models\Article;
use App\Models\Comment;
use App\Models\Video;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use UnitEnum;

class CommentResource extends Resource
{
    protected static ?string $model = Comment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|UnitEnum|null $navigationGroup = 'Community';

    protected static ?string $recordTitleAttribute = 'author_name';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $pending = Comment::query()->where('is_approved', false)->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Awaiting approval';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('author_name')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('body')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),
                Toggle::make('is_approved')
                    ->label('Approved and shown on the site'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['commentable', 'parent']))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('author_name')
                    ->label('Author')
                    ->description(fn (Comment $record): ?string => $record->parent ? "Reply to {$record->parent->author_name}" : null)
                    ->searchable(),
                TextColumn::make('body')
                    ->wrap()
                    ->limit(140)
                    ->searchable(),
                TextColumn::make('commentable')
                    ->label('On')
                    ->state(fn (Comment $record): ?string => $record->commentable?->title)
                    ->description(fn (Comment $record): string => match (true) {
                        $record->commentable instanceof Article => 'Article',
                        $record->commentable instanceof Video => 'Video',
                        default => '',
                    })
                    ->url(fn (Comment $record): ?string => match (true) {
                        $record->commentable instanceof Article => route('blog.show', $record->commentable),
                        $record->commentable instanceof Video => route('videos').'#discussion-'.$record->commentable->slug,
                        default => null,
                    })
                    ->openUrlInNewTab(),
                IconColumn::make('is_approved')
                    ->label('Approved')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Posted')
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_approved')
                    ->label('Approved'),
                SelectFilter::make('commentable_type')
                    ->label('On')
                    ->options(['article' => 'Articles', 'video' => 'Videos']),
            ])
            ->recordActions([
                Action::make('approve')
                    ->icon(Heroicon::OutlinedCheck)
                    ->color('success')
                    ->visible(fn (Comment $record): bool => ! $record->is_approved)
                    ->action(fn (Comment $record) => $record->update(['is_approved' => true])),
                Action::make('hide')
                    ->icon(Heroicon::OutlinedEyeSlash)
                    ->color('gray')
                    ->visible(fn (Comment $record): bool => $record->is_approved)
                    ->action(fn (Comment $record) => $record->update(['is_approved' => false])),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('approve')
                        ->icon(Heroicon::OutlinedCheck)
                        ->action(fn (Collection $records) => Comment::whereKey($records->modelKeys())->update(['is_approved' => true]))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('hide')
                        ->icon(Heroicon::OutlinedEyeSlash)
                        ->action(fn (Collection $records) => Comment::whereKey($records->modelKeys())->update(['is_approved' => false]))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageComments::route('/'),
        ];
    }
}

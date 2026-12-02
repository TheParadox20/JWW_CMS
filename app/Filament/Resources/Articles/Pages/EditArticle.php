<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditArticle extends EditRecord
{
    protected static string $resource = ArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')
                ->label('View on site')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(fn (): string => route('blog.show', $this->getRecord()))
                ->openUrlInNewTab()
                ->visible(fn (): bool => $this->getRecord()->isPublished()),
            Action::make('publishNow')
                ->label('Publish now')
                ->icon(Heroicon::OutlinedRocketLaunch)
                ->tooltip('Saves your changes and publishes the article immediately.')
                ->visible(fn (): bool => ! $this->getRecord()->isPublished())
                ->action(fn () => $this->saveWithPublishDate(now()->toDateTimeString())),
            Action::make('unpublish')
                ->label('Unpublish')
                ->icon(Heroicon::OutlinedEyeSlash)
                ->color('gray')
                ->requiresConfirmation()
                ->modalDescription('The article will be hidden from the site and kept as a draft. Your other changes will be saved too.')
                ->visible(fn (): bool => $this->getRecord()->isPublished())
                ->action(fn () => $this->saveWithPublishDate(null)),
            DeleteAction::make(),
        ];
    }

    /**
     * Saves the form with the given publish date; null returns the article to draft.
     */
    private function saveWithPublishDate(?string $publishedAt): void
    {
        $this->data['published_at'] = $publishedAt;
        $this->save(shouldRedirect: false);
    }
}

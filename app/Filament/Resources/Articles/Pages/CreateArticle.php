<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;

class CreateArticle extends CreateRecord
{
    protected static string $resource = ArticleResource::class;

    protected function getFormActions(): array
    {
        return [
            $this->getCreateAndPublishFormAction(),
            $this->getCreateFormAction()->color('gray'),
            ...($this->canCreateAnother() ? [$this->getCreateAnotherFormAction()] : []),
            $this->getCancelFormAction(),
        ];
    }

    /**
     * Creates the article with its publish date set to the current time, so it goes live immediately.
     */
    protected function getCreateAndPublishFormAction(): Action
    {
        return Action::make('createAndPublish')
            ->label('Create & publish now')
            ->icon(Heroicon::OutlinedRocketLaunch)
            ->action(function (): void {
                $this->data['published_at'] = now()->toDateTimeString();
                $this->create();
            });
    }
}

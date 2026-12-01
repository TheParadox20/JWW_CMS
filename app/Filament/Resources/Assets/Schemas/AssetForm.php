<?php

namespace App\Filament\Resources\Assets\Schemas;

use App\Enums\AssetKind;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;

class AssetForm
{
    /**
     * Upload fields shared by the asset library and the inline "upload new" forms.
     *
     * @param  list<AssetKind>|null  $kinds  Limit accepted file types; null accepts every kind.
     * @return array<int, mixed>
     */
    public static function components(?array $kinds = null): array
    {
        $kinds ??= AssetKind::cases();
        $acceptsImages = in_array(AssetKind::Image, $kinds, true);

        return [
            Hidden::make('disk')
                ->default('public')
                ->dehydrateStateUsing(fn (?string $state, Get $get): ?string => filled($get('path')) ? ($state ?? 'public') : null),
            FileUpload::make('path')
                ->label('File')
                ->disk('public')
                ->directory(fn (): string => count($kinds) === 1 ? $kinds[0]->directory() : 'uploads')
                ->visibility('public')
                ->acceptedFileTypes(collect($kinds)->flatMap->acceptedMimeTypes()->all())
                ->maxSize(204800)
                ->storeFileNamesIn('original_name')
                ->previewable()
                ->downloadable()
                ->requiredWithout('external_url')
                ->columnSpanFull(),
            TextInput::make('external_url')
                ->label('Or link to a file hosted elsewhere')
                ->url()
                ->maxLength(2048)
                ->helperText('Leave empty when uploading a file. Used for files on YouTube, Vimeo or another site.')
                ->columnSpanFull(),
            TextInput::make('alt')
                ->label('Default alt text')
                ->helperText('Describes the image for screen readers. Pages can override it where the image is used.')
                ->maxLength(255)
                ->visible($acceptsImages)
                ->columnSpanFull(),
            TextInput::make('original_name')
                ->label('Name')
                ->maxLength(255)
                ->helperText('Used to find this file in the library. Filled in from the uploaded file name.')
                ->columnSpanFull(),
        ];
    }
}

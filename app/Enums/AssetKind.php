<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum AssetKind: string implements HasLabel
{
    case Image = 'image';
    case Video = 'video';
    case Document = 'document';

    public function getLabel(): string
    {
        return match ($this) {
            self::Image => 'Image',
            self::Video => 'Video',
            self::Document => 'PDF',
        };
    }

    /**
     * @return list<string>
     */
    public function acceptedMimeTypes(): array
    {
        return match ($this) {
            self::Image => ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'],
            self::Video => ['video/mp4', 'video/webm', 'video/quicktime'],
            self::Document => ['application/pdf'],
        };
    }

    /**
     * Directory on the disk that new uploads of this kind are stored in.
     */
    public function directory(): string
    {
        return match ($this) {
            self::Image => 'images',
            self::Video => 'videos',
            self::Document => 'documents',
        };
    }

    public static function fromMimeType(?string $mimeType): ?self
    {
        return collect(self::cases())->first(fn (self $kind): bool => in_array($mimeType, $kind->acceptedMimeTypes(), true));
    }
}

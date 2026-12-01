<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ArticleType: string implements HasColor, HasLabel
{
    case Article = 'article';
    case OpenLetter = 'open_letter';

    public function getLabel(): string
    {
        return match ($this) {
            self::Article => 'Article',
            self::OpenLetter => 'Open letter',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Article => 'gray',
            self::OpenLetter => 'primary',
        };
    }

    /**
     * The site name appended to the browser title for this kind of article.
     */
    public function titleSuffix(): string
    {
        return match ($this) {
            self::Article => 'Waihenya Tidbits',
            self::OpenLetter => 'Jacqueline Wanjiku Waihenya',
        };
    }

    /**
     * The name printed in the footer of each article page.
     */
    public function footerLabel(): string
    {
        return match ($this) {
            self::Article => 'WAIHENYA TIDBITS',
            self::OpenLetter => 'JACQUELINE WANJIKU WAIHENYA',
        };
    }
}

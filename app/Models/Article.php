<?php

namespace App\Models;

use App\Enums\ArticleType;
use App\Models\Concerns\HasComments;
use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'type', 'slug', 'title', 'subtitle', 'deck', 'category', 'running_head', 'byline', 'meta_description',
    'excerpt', 'feature_overline', 'feature_heading', 'teaser_left', 'teaser_right', 'body_pages', 'pdf_asset_id',
    'is_featured', 'published_at',
])]
class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use HasComments, HasFactory;

    /**
     * @return BelongsTo<Asset, $this>
     */
    public function pdfAsset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'pdf_asset_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    /**
     * Matches the published() scope: live from the moment its publish date is reached.
     */
    public function isPublished(): bool
    {
        return $this->published_at !== null && ! $this->published_at->isFuture();
    }

    public function isOpenLetter(): bool
    {
        return $this->type === ArticleType::OpenLetter;
    }

    protected function pageTitle(): Attribute
    {
        return Attribute::get(fn (): string => "{$this->title} | {$this->type->titleSuffix()}");
    }

    protected function casts(): array
    {
        return [
            'type' => ArticleType::class,
            'body_pages' => 'array',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }
}

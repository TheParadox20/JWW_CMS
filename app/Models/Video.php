<?php

namespace App\Models;

use App\Models\Concerns\HasComments;
use App\Models\Concerns\HasSortOrder;
use Database\Factories\VideoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'slug', 'title', 'category', 'duration_label', 'description', 'video_asset_id', 'poster_asset_id',
    'accessible_label', 'sort_order', 'is_published',
])]
class Video extends Model
{
    /** @use HasFactory<VideoFactory> */
    use HasComments, HasFactory, HasSortOrder;

    /**
     * @return BelongsTo<Asset, $this>
     */
    public function videoAsset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'video_asset_id');
    }

    /**
     * @return BelongsTo<Asset, $this>
     */
    public function posterAsset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'poster_asset_id');
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true);
    }

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }
}

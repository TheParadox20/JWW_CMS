<?php

namespace App\Models;

use App\Enums\AssetKind;
use Database\Factories\AssetFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Mime\MimeTypes;

/**
 * A file the site serves: either stored on a filesystem disk (disk + path)
 * or hosted elsewhere (external_url). URLs are derived, never stored, so
 * moving between disks or changing a bucket's domain needs no data rewrite.
 */
#[Fillable(['disk', 'path', 'external_url', 'original_name', 'mime_type', 'size', 'width', 'height', 'alt'])]
class Asset extends Model
{
    /** @use HasFactory<AssetFactory> */
    use HasFactory;

    /**
     * Relationships that reference this asset, used to report and guard usage.
     *
     * @var list<string>
     */
    public const USAGE_RELATIONS = ['galleryPhotos', 'videoFiles', 'videoPosters', 'articlePdfs'];

    protected static function booted(): void
    {
        static::saving(function (Asset $asset): void {
            if ($asset->isStored() && $asset->isDirty(['disk', 'path'])) {
                $asset->fillMetadataFromFile();
            }

            if (! $asset->isStored() && $asset->external_url && $asset->isDirty('external_url')) {
                $extension = pathinfo((string) parse_url($asset->external_url, PHP_URL_PATH), PATHINFO_EXTENSION);
                $candidates = MimeTypes::getDefault()->getMimeTypes(strtolower($extension));
                $supported = collect(AssetKind::cases())->flatMap->acceptedMimeTypes();
                $asset->mime_type = collect($candidates)->first(fn (string $type): bool => $supported->contains($type)) ?? $candidates[0] ?? null;
                $asset->size = $asset->width = $asset->height = null;
            }
        });

        static::updated(function (Asset $asset): void {
            $previousDisk = $asset->getRawOriginal('disk');
            $previousPath = $asset->getRawOriginal('path');

            if ($asset->wasChanged(['disk', 'path']) && $previousDisk && $previousPath) {
                Storage::disk($previousDisk)->delete($previousPath);
            }
        });

        static::deleted(function (Asset $asset): void {
            if ($asset->isStored()) {
                Storage::disk($asset->disk)->delete($asset->path);
            }
        });
    }

    /**
     * @return HasMany<GalleryPhoto, $this>
     */
    public function galleryPhotos(): HasMany
    {
        return $this->hasMany(GalleryPhoto::class, 'image_asset_id');
    }

    /**
     * @return HasMany<Video, $this>
     */
    public function videoFiles(): HasMany
    {
        return $this->hasMany(Video::class, 'video_asset_id');
    }

    /**
     * @return HasMany<Video, $this>
     */
    public function videoPosters(): HasMany
    {
        return $this->hasMany(Video::class, 'poster_asset_id');
    }

    /**
     * @return HasMany<Article, $this>
     */
    public function articlePdfs(): HasMany
    {
        return $this->hasMany(Article::class, 'pdf_asset_id');
    }

    public function isStored(): bool
    {
        return $this->disk !== null && $this->path !== null;
    }

    public function isImage(): bool
    {
        return Str::startsWith((string) $this->mime_type, 'image/');
    }

    public function isVideo(): bool
    {
        return Str::startsWith((string) $this->mime_type, 'video/');
    }

    /**
     * Uses counts loaded with withCount(self::USAGE_RELATIONS) when present, querying otherwise.
     */
    public function isInUse(): bool
    {
        return collect(self::USAGE_RELATIONS)->contains(function (string $relation): bool {
            $count = $this->getAttribute(Str::snake($relation).'_count');

            return $count !== null ? $count > 0 : $this->{$relation}()->exists();
        });
    }

    /**
     * Read MIME type, size and (for images) pixel dimensions from the stored file.
     */
    public function fillMetadataFromFile(): void
    {
        $disk = Storage::disk($this->disk);

        if (! $disk->exists($this->path)) {
            return;
        }

        $this->mime_type = $disk->mimeType($this->path) ?: null;
        $this->size = $disk->size($this->path);
        $this->original_name ??= basename($this->path);

        $dimensions = $this->isImage() ? @getimagesizefromstring($disk->get($this->path)) : false;
        $this->width = $dimensions ? $dimensions[0] : null;
        $this->height = $dimensions ? $dimensions[1] : null;
    }

    #[Scope]
    protected function images(Builder $query): void
    {
        $query->where('mime_type', 'like', 'image/%');
    }

    #[Scope]
    protected function videos(Builder $query): void
    {
        $query->where('mime_type', 'like', 'video/%');
    }

    #[Scope]
    protected function documents(Builder $query): void
    {
        $query->where('mime_type', 'application/pdf');
    }

    protected function url(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->external_url
            ?? ($this->isStored() ? Storage::disk($this->disk)->url($this->path) : null));
    }

    protected function casts(): array
    {
        return [
            'size' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
        ];
    }
}

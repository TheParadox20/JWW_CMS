<?php

namespace Database\Seeders\Concerns;

use App\Models\Asset;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;

trait SeedsContent
{
    /**
     * @return list<array<string, mixed>>
     */
    protected function seedData(string $name): array
    {
        return json_decode(file_get_contents(database_path("seeders/data/{$name}.json")), true, flags: JSON_THROW_ON_ERROR);
    }

    /**
     * Copy a bundled media file onto the public disk and record it as an asset.
     * Re-running reuses the existing asset for the same disk and path.
     */
    protected function seedAsset(string $filename, string $directory, ?string $alt = null): Asset
    {
        $source = new File(database_path("seeders/media/{$filename}"));
        $path = "{$directory}/{$filename}";

        if (! Storage::disk('public')->exists($path)) {
            Storage::disk('public')->putFileAs($directory, $source, $filename);
        }

        [$width, $height] = str_starts_with((string) $source->getMimeType(), 'image/')
            ? getimagesize($source->getPathname())
            : [null, null];

        return Asset::updateOrCreate(
            ['disk' => 'public', 'path' => $path],
            [
                'original_name' => $filename,
                'mime_type' => $source->getMimeType(),
                'size' => $source->getSize(),
                'width' => $width,
                'height' => $height,
                'alt' => $alt,
            ],
        );
    }

    /**
     * Create the comment thread for a model, keeping the relative "Today" and "Yesterday" timing.
     *
     * @param  list<array{author_name: string, body: string, days_ago: int, replies: list<array<string, mixed>>}>  $comments
     */
    protected function seedComments(Model $commentable, array $comments, ?int $parentId = null): void
    {
        foreach ($comments as $comment) {
            $postedAt = now()->subDays($comment['days_ago']);

            $created = $commentable->comments()->forceCreate([
                'parent_id' => $parentId,
                'author_name' => $comment['author_name'],
                'body' => $comment['body'],
                'is_approved' => true,
                'created_at' => $postedAt,
                'updated_at' => $postedAt,
            ]);

            $this->seedComments($commentable, $comment['replies'], $created->id);
        }
    }
}

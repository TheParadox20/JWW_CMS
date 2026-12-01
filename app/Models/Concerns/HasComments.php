<?php

namespace App\Models\Concerns;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasComments
{
    /**
     * @return MorphMany<Comment, $this>
     */
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    /**
     * Identifies this record's comment thread in forms, anchors and flashed status messages.
     */
    public function discussionKey(): string
    {
        return $this->getMorphClass().'-'.$this->getKey();
    }

    /**
     * Approved top-level comments, oldest first, with their approved replies.
     *
     * @return MorphMany<Comment, $this>
     */
    public function commentThreads(): MorphMany
    {
        return $this->comments()
            ->approved()
            ->whereNull('parent_id')
            ->oldest()
            ->oldest('id')
            ->with(['replies' => fn ($query) => $query->approved()->oldest()->oldest('id')]);
    }
}

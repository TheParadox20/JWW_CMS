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

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Article;
use App\Models\Comment;
use App\Models\Video;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function storeOnArticle(StoreCommentRequest $request, Article $article): RedirectResponse
    {
        abort_unless($article->isPublished(), 404);

        return $this->store($request, $article, route('blog.show', $article));
    }

    public function storeOnVideo(StoreCommentRequest $request, Video $video): RedirectResponse
    {
        abort_unless($video->is_published, 404);

        return $this->store($request, $video, route('videos'));
    }

    /**
     * Comments are published immediately. Replies to a reply join the top-level
     * thread, keeping discussions one level deep as the design shows.
     */
    private function store(StoreCommentRequest $request, Model $commentable, string $redirectTo): RedirectResponse
    {
        $parent = $request->filled('parent_id') ? Comment::find($request->integer('parent_id')) : null;

        $comment = $commentable->comments()->create([
            'parent_id' => $parent?->parent_id ?? $parent?->id,
            'author_name' => $request->string('author_name')->trim()->toString(),
            'body' => $request->string('body')->trim()->toString(),
        ]);

        return redirect()->to("{$redirectTo}#comment-{$comment->id}")
            ->with('comment_posted_on', $commentable->discussionKey());
    }
}

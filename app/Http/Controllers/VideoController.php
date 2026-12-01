<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;

class VideoController extends Controller
{
    public function index(): View
    {
        return view('pages.videos', ['videos' => $this->publishedVideos()]);
    }

    /**
     * A shareable address for one video: the same collection page, with link-preview
     * metadata for that video and the page scrolled to it.
     */
    public function show(Video $video): View
    {
        abort_unless($video->is_published, 404);

        $videos = $this->publishedVideos();

        return view('pages.videos', [
            'videos' => $videos,
            'sharedVideo' => $videos->firstWhere('id', $video->id),
        ]);
    }

    /**
     * @return Collection<int, Video>
     */
    private function publishedVideos(): Collection
    {
        return Video::published()
            ->ordered()
            ->with(['videoAsset', 'posterAsset', 'commentThreads'])
            ->withCount(['comments as approved_comments_count' => fn ($query) => $query->approved()])
            ->get();
    }
}

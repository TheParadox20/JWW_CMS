<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\View\View;

class VideoController extends Controller
{
    public function index(): View
    {
        return view('pages.videos', [
            'videos' => Video::published()
                ->ordered()
                ->with(['videoAsset', 'posterAsset', 'commentThreads'])
                ->withCount(['comments as approved_comments_count' => fn ($query) => $query->approved()])
                ->get(),
        ]);
    }
}

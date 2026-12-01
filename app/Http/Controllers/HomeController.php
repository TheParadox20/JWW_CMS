<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\FocusArea;
use App\Models\GalleryPhoto;
use App\Models\Video;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.home', [
            'galleryPhotos' => GalleryPhoto::published()->ordered()->with('imageAsset')->get(),
            'focusAreas' => FocusArea::ordered()->get(),
            'articles' => Article::published()->latest('published_at')->limit(5)->get(),
            'videos' => Video::published()->ordered()->with(['videoAsset', 'posterAsset'])->get(),
        ]);
    }
}

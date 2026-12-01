<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::published()->latest('published_at')->get();
        $featured = $articles->firstWhere('is_featured', true) ?? $articles->first();

        return view('articles.index', [
            'featured' => $featured,
            'articles' => $articles->reject(fn (Article $article): bool => $article->is($featured))->values(),
            'total' => $articles->count(),
        ]);
    }

    public function show(Article $article): View
    {
        abort_unless($article->isPublished(), 404);

        $article->load(['pdfAsset', 'commentThreads'])->loadCount([
            'comments as approved_comments_count' => fn ($query) => $query->approved(),
        ]);

        return view('articles.show', ['article' => $article]);
    }
}

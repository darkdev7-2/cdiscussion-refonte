<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::where('status', 'published')
            ->latest('published_at')
            ->paginate(10);

        return view('articles.index', compact('articles'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        if ($article->status !== 'published') {
            abort(404);
        }

        return view('articles.show', compact('article'));
    }
}

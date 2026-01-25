<?php

namespace App\Http\Controllers;

use App\Models\ForumCategory;
use App\Models\ForumThread;
use Illuminate\Http\Request;

class ForumController extends Controller
{
    /**
     * Display the forum index (list of categories).
     */
    public function index()
    {
        $categories = ForumCategory::withCount('threads')->orderBy('order')->get();
        // Load recent threads for a sidebar or widget if needed
        $recentThreads = ForumThread::with('author', 'category')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('forum.index', compact('categories', 'recentThreads'));
    }

    /**
     * Display a specific category and its threads.
     */
    public function category(ForumCategory $category)
    {
        $threads = $category->threads()
            ->with('author')
            ->withCount('posts')
            ->orderBy('is_pinned', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('forum.category', compact('category', 'threads'));
    }
}

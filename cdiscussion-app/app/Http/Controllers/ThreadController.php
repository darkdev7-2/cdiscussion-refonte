<?php

namespace App\Http\Controllers;

use App\Models\ForumCategory;
use App\Models\ForumThread;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ThreadController extends Controller
{
    /**
     * Show the form for creating a new thread.
     */
    public function create()
    {
        $categories = ForumCategory::orderBy('order')->get();
        return view('forum.threads.create', compact('categories'));
    }

    /**
     * Store a newly created thread in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'forum_category_id' => 'required|exists:forum_categories,id',
            'content' => 'required|string',
        ]);

        $slug = Str::slug($request->title);
        if (ForumThread::where('slug', $slug)->exists()) {
            $slug .= '-' . uniqid();
        }

        $thread = ForumThread::create([
            'forum_category_id' => $request->forum_category_id,
            'user_id' => Auth::id(),
            'title' => $request->title,
            'slug' => $slug,
        ]);

        // Create the first post content
        $thread->posts()->create([
            'user_id' => Auth::id(),
            'content' => $request->content,
        ]);

        return redirect()->route('forum.threads.show', [$thread->category->slug, $thread->slug])
            ->with('success', 'Thread created successfully.');
    }

    /**
     * Display the specified thread.
     */
    public function show(ForumCategory $category, ForumThread $thread)
    {
        // Increment views
        $thread->increment('views_count');

        $posts = $thread->posts()
            ->with('author')
            ->oldest()
            ->paginate(20);

        return view('forum.threads.show', compact('category', 'thread', 'posts'));
    }
}

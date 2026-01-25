<?php

namespace App\Http\Controllers;

use App\Models\ForumPost;
use App\Models\ForumThread;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, ForumThread $thread)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        if ($thread->is_locked) {
            return back()->with('error', 'This thread is locked.');
        }

        $thread->posts()->create([
            'user_id' => Auth::id(),
            'content' => $request->content,
        ]);

        return back()->with('success', 'Reply posted successfully.');
    }

    public function destroy(ForumPost $post)
    {
        // Authorization check (Author or Admin)
        if (Auth::id() !== $post->user_id && !Auth::user()->hasRole('admin')) {
            abort(403);
        }

        $post->delete();

        return back()->with('success', 'Post deleted.');
    }
}

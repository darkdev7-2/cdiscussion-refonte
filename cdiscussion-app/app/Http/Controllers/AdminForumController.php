<?php

namespace App\Http\Controllers;

use App\Models\ForumCategory;
use App\Models\ForumThread;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminForumController extends Controller
{
    // --- Categories Management ---

    public function categories()
    {
        $categories = ForumCategory::withCount('threads')->orderBy('order')->get();
        return view('admin.forum.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'required|string|max:7', // Hex code
            'order' => 'required|integer',
        ]);

        ForumCategory::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
            'color' => $request->color,
            'order' => $request->order,
        ]);

        return back()->with('success', 'Category created successfully.');
    }

    public function editCategory(ForumCategory $category)
    {
        return view('admin.forum.categories.edit', compact('category'));
    }

    public function updateCategory(Request $request, ForumCategory $category)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'required|string|max:7',
            'order' => 'required|integer',
        ]);

        $category->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title), // Optional: Update slug or keep separate
            'description' => $request->description,
            'color' => $request->color,
            'order' => $request->order,
        ]);

        return redirect()->route('admin.forum.categories')->with('success', 'Category updated successfully.');
    }

    public function destroyCategory(ForumCategory $category)
    {
        // Check if has threads? Optional safety check before delete
        if ($category->threads()->exists()) {
            return back()->with('error', 'Cannot delete category with existing threads. Move or delete threads first.');
        }

        $category->delete();
        return back()->with('success', 'Category deleted.');
    }

    // --- Threads Moderation ---

    public function threads(Request $request)
    {
        $query = ForumThread::with(['author', 'category'])->withCount('posts');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%");
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('forum_category_id', $request->category);
        }

        $threads = $query->latest()->paginate(20);
        $categories = ForumCategory::orderBy('order')->get();

        return view('admin.forum.threads.index', compact('threads', 'categories'));
    }

    public function toggleLock(ForumThread $thread)
    {
        $thread->update(['is_locked' => !$thread->is_locked]);
        return back()->with('success', 'Thread lock status updated.');
    }

    public function togglePin(ForumThread $thread)
    {
        $thread->update(['is_pinned' => !$thread->is_pinned]);
        return back()->with('success', 'Thread pin status updated.');
    }

    public function destroyThread(ForumThread $thread)
    {
        $thread->delete();
        return back()->with('success', 'Thread deleted.');
    }
}

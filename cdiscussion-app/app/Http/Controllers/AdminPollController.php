<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\PollOption;
use Illuminate\Http\Request;

class AdminPollController extends Controller
{
    public function index()
    {
        $polls = Poll::withSum('options', 'votes_count')->latest()->paginate(10);
        return view('admin.polls.index', compact('polls'));
    }

    public function create()
    {
        return view('admin.polls.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string|distinct',
            'end_date' => 'nullable|date|after:today',
        ]);

        $poll = Poll::create([
            'question' => $request->question,
            'start_date' => now(),
            'end_date' => $request->end_date,
            'is_active' => true,
        ]);

        foreach ($request->options as $label) {
            $poll->options()->create(['label' => $label]);
        }

        // Deactivate other polls if needed? Or allow multiple active polls. 
        // For simplicity, let's keep it as is. 

        return redirect()->route('admin.polls.index')->with('success', 'Poll created successfully.');
    }

    public function destroy(Poll $poll)
    {
        $poll->delete();
        return back()->with('success', 'Poll deleted.');
    }

    public function toggleActive(Poll $poll)
    {
        $poll->update(['is_active' => !$poll->is_active]);
        return back()->with('success', 'Poll status updated.');
    }
}

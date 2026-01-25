<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PollController extends Controller
{
    public function vote(Request $request, Poll $poll)
    {
        $request->validate([
            'poll_option_id' => 'required|exists:poll_options,id'
        ]);

        if (!$poll->is_active) {
            return back()->with('error', 'This poll is closed.');
        }

        // Check if user already voted (by User ID or IP)
        $userId = Auth::id();
        $ip = $request->ip();

        $query = PollVote::where('poll_id', $poll->id);
        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            // Basic IP check for guests, can be improved with cookies
            $query->where('ip_address', $ip);
        }

        if ($query->exists()) {
            return back()->with('error', 'You have already voted on this poll.');
        }

        // Record Vote
        PollVote::create([
            'poll_id' => $poll->id,
            'poll_option_id' => $request->poll_option_id,
            'user_id' => $userId,
            'ip_address' => $ip,
        ]);

        // Increment count
        $option = PollOption::find($request->poll_option_id);
        $option->increment('votes_count');

        return back()->with('success', 'Vote recorded. Thank you!');
    }
}

<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

use App\Models\Poll;
use App\Models\PollVote;
use Illuminate\Support\Facades\Auth;

class PollWidget extends Component
{
    public $poll;
    public $hasVoted = false;

    public function __construct()
    {
        $this->poll = Poll::with(['options'])
            ->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', now());
            })
            ->latest()
            ->first();

        if ($this->poll) {
            $userId = Auth::id();
            $ip = request()->ip();

            $query = PollVote::where('poll_id', $this->poll->id);
            if ($userId) {
                $query->where('user_id', $userId);
            } else {
                $query->where('ip_address', $ip);
            }
            $this->hasVoted = $query->exists();
        }
    }

    public function render()
    {
        return view('components.poll-widget');
    }
}

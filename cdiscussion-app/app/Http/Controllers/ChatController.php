<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        // Get recent contacts
        $userId = Auth::id();
        $recentMessages = Message::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->latest()
            ->get()
            ->unique(function ($msg) use ($userId) {
                return $msg->sender_id == $userId ? $msg->receiver_id : $msg->sender_id;
            });

        $contacts = collect();
        foreach ($recentMessages as $msg) {
            $contactId = $msg->sender_id == $userId ? $msg->receiver_id : $msg->sender_id;
            $contacts->push(User::find($contactId));
        }

        return view('chat.index', compact('contacts'));
    }

    public function show(User $user)
    {
        // Load contacts for sidebar
        $userId = Auth::id();
        $recentMessages = Message::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->latest()
            ->get()
            ->unique(function ($msg) use ($userId) {
                return $msg->sender_id == $userId ? $msg->receiver_id : $msg->sender_id;
            });

        $contacts = collect();
        foreach ($recentMessages as $msg) {
            $contactId = $msg->sender_id == $userId ? $msg->receiver_id : $msg->sender_id;
            $contacts->push(User::find($contactId));
        }

        // Add current user if not in list
        if (!$contacts->contains('id', $user->id)) {
            $contacts->prepend($user);
        }

        // Load conversation
        $messages = Message::where(function ($q) use ($userId, $user) {
            $q->where('sender_id', $userId)->where('receiver_id', $user->id);
        })
            ->orWhere(function ($q) use ($userId, $user) {
                $q->where('sender_id', $user->id)->where('receiver_id', $userId);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark as read
        Message::where('sender_id', $user->id)
            ->where('receiver_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('chat.show', compact('contacts', 'user', 'messages'));
    }

    public function sendMessage(Request $request, User $user)
    {
        $request->validate(['content' => 'required|string']);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $user->id,
            'content' => $request->content,
        ]);

        return response()->json([
            'success' => true,
            'message' => $message,
            'html' => view('chat.message-bubble', ['message' => $message, 'isMe' => true])->render()
        ]);
    }

    public function fetchMessages(Request $request, User $user)
    {
        $userId = Auth::id();

        // Fetch messages newer than last_id if provided
        $query = Message::where(function ($q) use ($userId, $user) {
            $q->where('sender_id', $userId)->where('receiver_id', $user->id);
        })
            ->orWhere(function ($q) use ($userId, $user) {
                $q->where('sender_id', $user->id)->where('receiver_id', $userId);
            });

        if ($request->last_id) {
            $query->where('id', '>', $request->last_id);
        } else {
            // Limit polling to recent if no ID (prevent heavy load just in case)
            // Actually, usually we want only *new* messages, so if no last_id, maybe returned nothing or all?
            // Let's assume frontend always sends last_id after initial load. 
            // If not, fetch new unread?
            $query->where('read_at', null)->where('receiver_id', $userId);
        }

        $messages = $query->orderBy('created_at', 'asc')->get();

        $html = '';
        foreach ($messages as $message) {
            // Mark as read if receiving
            if ($message->receiver_id == $userId && !$message->read_at) {
                $message->update(['read_at' => now()]);
            }
            $html .= view('chat.message-bubble', ['message' => $message, 'isMe' => $message->sender_id == $userId])->render();
        }

        return response()->json([
            'count' => $messages->count(),
            'html' => $html,
            'last_id' => $messages->last() ? $messages->last()->id : $request->last_id
        ]);
    }
}

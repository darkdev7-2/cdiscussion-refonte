<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $subscriber = NewsletterSubscriber::firstOrCreate(
            ['email' => $request->email],
            ['is_subscribed' => true]
        );

        if (!$subscriber->is_subscribed) {
            $subscriber->update(['is_subscribed' => true]);
        }

        return back()->with('success', 'You have successfully subscribed to our newsletter!');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class MessageController extends Controller
{
    // STORE NEW MESSAGE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        Message::create($validated);

        return back()->with(
            'message_success',
            'Your message has been sent successfully!'
        );
    }

    // MARK MESSAGE AS READ
    public function markAsRead(Message $message)
    {
        $message->update([
            'is_read' => true,
        ]);

        return back()->with('success', 'Message marked as read.');
    }

    // DELETE MESSAGE
    public function destroy(Message $message)
    {
        $message->delete();

        return back()->with('success', 'Message deleted successfully.');
    }
}

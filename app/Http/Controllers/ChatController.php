<?php

namespace App\Http\Controllers;

use App\Models\StudyGroup;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    // Render the chat view
    public function show(StudyGroup $group)
    {
        return view('chat.show', compact('group'));
    }

    // API: Fetch messages for polling
    public function getMessages(StudyGroup $group)
    {
        $messages = $group->messages()->with('user')->orderBy('created_at', 'asc')->get();
        
        return response()->json($messages);
    }

    public function store(Request $request, StudyGroup $group)
    {
        $request->validate([
            'body' => [
                'required', 
                'string', 
                'max:1000',
                function ($attribute, $value, $fail) {
                    $badWords = [
                        'fuck', 'shit', 'bitch', 'asshole', 'bastard', 'dick', 'pussy', 'slut', 'whore',
                        'chutiya', 'madarchod', 'mc', 'bhenchod', 'bc', 'randi', 'bhosdike', 'harami',
                        'kutta', 'kamine', 'kamina', 'lund', 'choot', 'gandu', 'gaandu', 'suar', 'bsdk',
                        'sala', 'saala', 'bkl', 'bachod', 'bakchod', 'bakhchod', 'fuddu', 'fuddi', 'maa ki', 'bhen ki'
                    ];
                    
                    $lowercaseValue = strtolower($value);
                    // Remove special characters and spaces for strict checking
                    $cleanValue = preg_replace('/[^a-z]/', '', $lowercaseValue);
                    
                    foreach ($badWords as $word) {
                        // Check exact word match in normal string
                        if (preg_match('/\b' . preg_quote($word, '/') . '\b/i', $value)) {
                            $fail('Inappropriate language (slang/abuse) is not allowed in Study Groups.');
                            return;
                        }
                        // Check if they tried to hide it by removing spaces
                        if (str_contains($cleanValue, $word) && strlen($word) > 3) {
                            $fail('Inappropriate language (slang/abuse) is not allowed in Study Groups.');
                            return;
                        }
                    }
                }
            ]
        ]);

        $message = $group->messages()->create([
            'user_id' => auth()->id(),
            'body' => $request->input('body')
        ]);

        $message->load('user'); // Load user for the frontend

        return response()->json($message, 201);
    }

    // API: Delete a message
    public function destroy(\App\Models\Message $message)
    {
        // Only allow the owner or admin to delete
        if ($message->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized to delete this message.'], 403);
        }

        $message->delete();

        return response()->json(['message' => 'Message deleted successfully.'], 200);
    }
}

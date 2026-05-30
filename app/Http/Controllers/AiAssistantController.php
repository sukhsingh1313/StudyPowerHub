<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiAssistantController extends Controller
{
    public function index()
    {
        if (!auth()->user()->isPremium()) {
            return redirect()->route('subscription.index')->with('error', 'AI Assistant is a Premium feature. Upgrade to unlock!');
        }
        return view('ai-assistant');
    }

    public function ask(Request $request)
    {
        if (!auth()->user()->isPremium()) {
            return redirect()->route('subscription.index')->with('error', 'AI Assistant is a Premium feature. Upgrade to unlock!');
        }

        $request->validate([
            'prompt' => 'required|string|max:2000',
        ]);

        $prompt = $request->input('prompt');
        $apiKey = env('GEMINI_API_KEY');
        
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}";

        try {
            $response = Http::post($url, [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => "You are a helpful, encouraging AI study assistant for a student platform called StudyPowerHub. Keep answers concise, clear, and well-structured using markdown. Student's question: " . $prompt
                            ]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $answer = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'Sorry, I could not generate an answer at this time.';
                
                if ($request->expectsJson()) {
                    return response()->json(['answer' => $answer, 'prompt' => $prompt]);
                }

                return view('ai-assistant', [
                    'prompt' => $prompt,
                    'answer' => $answer
                ]);
            }

            if ($request->expectsJson()) {
                return response()->json(['error' => "Failed to connect to the Gemini API. Response status: {$response->status()}"], 500);
            }

            return view('ai-assistant', [
                'prompt' => $prompt,
                'error' => "Failed to connect to the Gemini API. Response status: {$response->status()}"
            ]);

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'An error occurred while connecting: ' . $e->getMessage()], 500);
            }

            return view('ai-assistant', [
                'prompt' => $prompt,
                'error' => 'An error occurred while connecting: ' . $e->getMessage()
            ]);
        }
    }

    public function generateFlashcards(\App\Models\Note $note)
    {
        if (!auth()->user()->isPremium()) {
            return response()->json(['error' => 'Premium feature. Please upgrade.'], 403);
        }
        $apiKey = env('GEMINI_API_KEY');
        if (!$apiKey) {
            return response()->json(['error' => 'AI Assistant not configured properly.'], 500);
        }

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}";

        $prompt = "Generate exactly 5 flashcards for a study note titled '{$note->title}' which is about '{$note->subject}'. Return the response STRICTLY as a JSON array where each object has a 'question' and an 'answer'. Example: [{\"question\": \"What is X?\", \"answer\": \"Y\"}]";

        try {
            $response = \Illuminate\Support\Facades\Http::post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
                
                // Clean markdown code blocks if Gemini returns them
                $text = str_replace(['```json', '```'], '', $text);
                
                $flashcards = json_decode(trim($text), true);

                if (json_last_error() === JSON_ERROR_NONE && is_array($flashcards)) {
                    return response()->json(['flashcards' => $flashcards]);
                } else {
                    return response()->json(['error' => 'Failed to parse AI response.', 'raw' => $text], 500);
                }
            }

            return response()->json(['error' => 'Failed to connect to the Gemini API.'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred while connecting: ' . $e->getMessage()], 500);
        }
    }
}

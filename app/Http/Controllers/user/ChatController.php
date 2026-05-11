<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function chat()
    {
        return view('user.chat');
    }

    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required'
        ]);

        $message = $request->message;
        $apiKey = env('OPENROUTER_API_KEY');

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])->post('https://openrouter.ai/api/v1/chat/completions', [
            'model' => 'openai/gpt-4o-mini',

            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are EduZone AI assistant. Give short, clear, direct answers. No long explanations. No outdated responses. Be natural like ChatGPT.'
                ],
                [
                    'role' => 'user',
                    'content' => $message
                ]
            ],

            'temperature' => 0.7,
            'max_tokens' => 300
        ]);

        $data = $response->json();

        if (!$response->successful() || isset($data['error'])) {
            return response()->json([
                'reply' => $data['error']['message'] ?? 'API Error'
            ], 500);
        }

        return response()->json([
            'reply' => $data['choices'][0]['message']['content'] ?? 'No response'
        ]);
    }
}
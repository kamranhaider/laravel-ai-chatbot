<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function index()
    {
        return view('chat');
    }

    public function ask(Request $request)
    {
        $request->validate([
            'question' => 'required'
        ]);

        // Call OpenAI chat completion
        $response = Http::withToken(env('OPENAI_API_KEY'))
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    [
                        'role'    => 'user',
                        'content' => $request->question
                    ]
                ]
            ])->json();

        $answer = $response['choices'][0]['message']['content'] ?? 'No answer';

        return back()
            ->withInput()
            ->with('answer', $answer);
    }
}
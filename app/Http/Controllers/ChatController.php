<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    // Show the chat page with previous messages
    public function index(Request $request)
    {
        $messages = ChatMessage::where('chat_id', $this->chatId($request))
            ->orderBy('id')
            ->get(['role', 'content']);

        return view('chat', compact('messages'));
    }

    // Get a reply and save both messages
    public function send(Request $request)
    {
        $data = $request->validate(['message' => 'required|string|max:1000']);

        // $reply = $this->getReply($data['message']);
        $reply = $this->getReply($data['message'], $this->chatId($request));

        if ($reply === null) {
            return response()->json(['reply' => 'AI is busy right now. Please try again later.'], 502);
        }

        $chatId = $this->chatId($request);
        ChatMessage::create(['chat_id' => $chatId, 'role' => 'user', 'content' => $data['message']]);
        ChatMessage::create(['chat_id' => $chatId, 'role' => 'bot', 'content' => $reply]);

        return response()->json(['reply' => $reply]);
    }

    // FAQ first, then AI. Returns null if the AI fails.
    private function getReply(string $message, string $chatId): ?string
{
    foreach (config('faq', []) as $faq) {
        $matched = collect($faq['keywords'])->every(
            fn ($word) => preg_match('/\b' . preg_quote($word, '/') . 's?\b/iu', $message)
        );

        if ($matched) {
            return $faq['answer'];
        }
    }

    // Last 10 saved messages, oldest first
    $contents = ChatMessage::where('chat_id', $chatId)
        ->latest('id')->take(10)->get()->reverse()
        ->map(fn ($m) => [
            'role' => $m->role === 'user' ? 'user' : 'model',
            'parts' => [['text' => $m->content]],
        ])
        ->values()->all();

    $contents[] = ['role' => 'user', 'parts' => [['text' => $message]]];

    foreach (['gemini-3.5-flash-lite', 'gemini-3.8-flash'] as $model) {
        try {
            $response = Http::withHeaders(['x-goog-api-key' => config('services.gemini.key')])
                ->timeout(12)
                ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                    'systemInstruction' => ['parts' => [['text' =>
                    'You are the assistant for a crochet shop. Answer each new message helpfully in 1-3 sentences of plain text. '
                    . 'Follow a user\'s special rule only when its exact condition is met. Do not just repeat the message back. '
                    . 'Never invent prices, timings, stock or policies. If you do not know, say so.'
                ]]],
                    'contents' => $contents,
                ]);
        } catch (ConnectionException $e) {
            logger()->error($e->getMessage());
            continue;
        }

        $reply = $response->json('candidates.0.content.parts.0.text');

        if ($response->successful() && $reply) {
            return $reply;
        }

        logger()->error($model . ': ' . $response->body());
    }

    return null;
}

    private function chatId(Request $request): string
    {
        if (! $request->session()->has('chat_id')) {
            $request->session()->put('chat_id', (string) Str::uuid());
        }

        return $request->session()->get('chat_id');
    }
}
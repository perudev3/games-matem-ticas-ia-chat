<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AiConversation;
use App\Services\GeminiService;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(['data' => $request->user()->conversations()->latest()->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['title' => ['nullable','string','max:120']]);
        $conversation = $request->user()->conversations()->create($data);
        return response()->json(['data' => $conversation], 201);
    }

    public function messages(Request $request, AiConversation $conversation)
    {
        abort_unless($conversation->user_id === $request->user()->id, 404);
        return response()->json(['data' => $conversation->messages()->oldest()->get()]);
    }

    public function send(Request $request, AiConversation $conversation, GeminiService $gemini)
    {
        abort_unless($conversation->user_id === $request->user()->id, 404);
        $data = $request->validate(['message' => ['required','string','min:1','max:5000']]);
        $history = $conversation->messages()->latest('id')->limit(30)->get(['sender','message'])->reverse()->values()->toArray();
        $conversation->messages()->create(['sender' => 'user', 'message' => trim($data['message'])]);
        $answer = $gemini->reply($history, trim($data['message']));
        $saved = $conversation->messages()->create(['sender' => 'ai', 'message' => $answer]);
        if (!$conversation->title) $conversation->update(['title' => mb_substr(trim($data['message']), 0, 100)]);
        return response()->json(['data' => $saved]);
    }
}

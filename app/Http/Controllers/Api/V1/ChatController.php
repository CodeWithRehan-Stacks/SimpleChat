<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Chatbot;
use App\Models\Conversation;
use App\Services\GeminiService;

class ChatController extends Controller
{
    public function handle(Request $request, GeminiService $gemini)
    {
        $request->validate([
            'api_key' => 'required|string',
            'session_uuid' => 'required|uuid',
            'message' => 'required|string',
            'device_info' => 'nullable|string',
        ]);

        $chatbot = Chatbot::where('api_key', $request->api_key)->first();

        if (!$chatbot) {
            return response()->json(['message' => 'Invalid API Key'], 401);
        }

        // Update telemetry
        $chatbot->update([
            'current_device' => $request->device_info ?? 'Unknown Device',
            'connection_status' => true,
        ]);

        // Find or create conversation session
        $conversation = $chatbot->conversations()->firstOrCreate(
            ['session_uuid' => $request->session_uuid],
            ['status' => 'active']
        );

        // Save user message
        $conversation->messages()->create([
            'sender_type' => 'user',
            'content' => $request->message,
        ]);

        // Fetch history
        $history = $conversation->messages()->orderBy('created_at', 'asc')->get()->toArray();

        // Call Gemini API
        $reply = $gemini->generateReply(
            $chatbot->system_instructions,
            $history,
            $chatbot->tone
        );

        // Save AI reply
        $conversation->messages()->create([
            'sender_type' => 'ai',
            'content' => $reply,
        ]);

        return response()->json([
            'reply' => $reply
        ]);
    }
}

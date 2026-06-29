<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    protected string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key');
    }

    public function generateReply(string $systemInstructions, array $chatHistory, string $tone)
    {
        if (empty($this->apiKey)) {
            return "Gemini API key is not configured.";
        }

        // Format history for Gemini API
        $contents = [];
        foreach ($chatHistory as $msg) {
            $role = $msg['sender_type'] === 'user' ? 'user' : 'model';
            $contents[] = [
                'role' => $role,
                'parts' => [['text' => $msg['content']]]
            ];
        }

        $systemPrompt = "You are a customer support agent. Tone: {$tone}. Instructions: {$systemInstructions}";

        $response = Http::post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$this->apiKey}", [
            'systemInstruction' => [
                'parts' => [['text' => $systemPrompt]]
            ],
            'contents' => $contents,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            return $data['candidates'][0]['content']['parts'][0]['text'] ?? "Sorry, I couldn't understand that.";
        }

        \Illuminate\Support\Facades\Log::error('Gemini API Error', ['response' => $response->body()]);
        return "Sorry, I'm having trouble connecting to my brain right now.";
    }
}

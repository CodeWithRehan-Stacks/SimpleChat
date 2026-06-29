<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Chatbot;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public function index(Request $request)
    {
        $business = $request->user()->businesses()->first();
        if (!$business) {
            return response()->json(['message' => 'No business found for user'], 404);
        }

        return response()->json($business->chatbots);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'tone' => 'required|string|in:Professional,Casual,Friendly',
            'system_instructions' => 'required|string',
        ]);

        $business = $request->user()->businesses()->firstOrCreate([
            'name' => $request->user()->name . "'s Business"
        ]);

        $validated['api_key'] = Str::random(64);
        $chatbot = $business->chatbots()->create($validated);

        return response()->json($chatbot, 201);
    }

    public function show(Request $request, string $id)
    {
        $business = $request->user()->businesses()->first();
        $chatbot = $business->chatbots()->findOrFail($id);
        
        return response()->json($chatbot);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'tone' => 'sometimes|string|in:Professional,Casual,Friendly',
            'system_instructions' => 'sometimes|string',
        ]);

        $business = $request->user()->businesses()->first();
        $chatbot = $business->chatbots()->findOrFail($id);
        
        $chatbot->update($validated);

        return response()->json($chatbot);
    }

    public function destroy(Request $request, string $id)
    {
        $business = $request->user()->businesses()->first();
        $chatbot = $business->chatbots()->findOrFail($id);
        $chatbot->delete();

        return response()->json(null, 204);
    }
}

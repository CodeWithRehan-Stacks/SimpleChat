<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $business = $user->businesses()->first();
        
        $chatbotsCount = $business ? $business->chatbots()->count() : 0;
        
        // Sum of all conversations and active devices
        $conversationsCount = 0;
        $activeDevicesCount = 0;
        $recentConversations = collect();

        if ($business) {
            $chatbots = $business->chatbots()->withCount('conversations')->get();
            $conversationsCount = $chatbots->sum('conversations_count');
            $activeDevicesCount = $chatbots->where('connection_status', true)->count();
            
            $recentConversations = \App\Models\Conversation::whereIn('chatbot_id', $chatbots->pluck('id'))
                                    ->with('chatbot')
                                    ->orderByDesc('updated_at')
                                    ->take(5)
                                    ->get();
        }

        return view('dashboard.index', compact('chatbotsCount', 'conversationsCount', 'activeDevicesCount', 'recentConversations'));
    }

    public function chatbots()
    {
        return view('dashboard.chatbots.index');
    }

    public function createChatbot()
    {
        return view('dashboard.chatbots.create');
    }

    public function logs()
    {
        return view('dashboard.logs.index');
    }

    public function settings()
    {
        return view('dashboard.settings');
    }
}

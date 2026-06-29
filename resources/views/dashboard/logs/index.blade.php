@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-end">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Live Logs & Telemetry</h1>
        <p class="mt-1 text-slate-500 text-sm">Monitor active conversations and device telemetry in real-time.</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Sessions List (Sidebar) -->
    <div class="lg:col-span-1 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col h-[700px]">
        <div class="px-4 py-3 border-b border-slate-200 bg-slate-50">
            <h3 class="text-sm font-bold text-slate-800">Active Sessions</h3>
        </div>
        <div class="flex-1 overflow-y-auto divide-y divide-slate-100">
            @php
                $business = auth()->user()->businesses()->first();
                $conversations = $business ? \App\Models\Conversation::whereIn('chatbot_id', $business->chatbots->pluck('id'))->with(['chatbot', 'messages'])->orderBy('updated_at', 'desc')->get() : collect();
            @endphp
            
            @forelse($conversations as $convo)
            <a href="#" class="block p-4 hover:bg-blue-50 transition border-l-4 {{ $loop->first ? 'border-blue-500 bg-blue-50' : 'border-transparent' }}">
                <div class="flex justify-between items-start mb-1">
                    <span class="text-sm font-bold text-slate-900">{{ $convo->chatbot->name }}</span>
                    <span class="text-[10px] font-medium text-slate-400">{{ $convo->updated_at->diffForHumans() }}</span>
                </div>
                <div class="text-xs text-slate-500 flex items-center mt-1">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    {{ $convo->chatbot->current_device ?? 'Unknown Device' }}
                </div>
            </a>
            @empty
            <div class="p-6 text-center text-sm text-slate-500">No sessions found.</div>
            @endforelse
        </div>
    </div>

    <!-- Chat History Viewer (Main) -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col h-[700px]">
        @if($conversations->count() > 0)
            @php $activeConvo = $conversations->first(); @endphp
            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex justify-between items-center">
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Session #{{ substr($activeConvo->session_uuid, 0, 8) }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Chatbot: {{ $activeConvo->chatbot->name }}</p>
                </div>
                <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-1.5 animate-pulse"></span>
                    Live
                </span>
            </div>
            
            <div class="flex-1 overflow-y-auto p-6 space-y-4 bg-slate-50/50">
                @foreach($activeConvo->messages as $msg)
                    @if($msg->sender_type == 'user')
                        <div class="flex items-start gap-3 justify-end">
                            <div class="flex-1 max-w-[80%] bg-blue-600 text-white rounded-2xl rounded-tr-sm p-3.5 text-sm shadow-sm">
                                {{ $msg->content }}
                            </div>
                            <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-600 text-[10px] font-bold shadow-sm">U</div>
                        </div>
                    @else
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-slate-900 flex items-center justify-center text-white text-[10px] font-bold shadow-sm">AI</div>
                            <div class="flex-1 max-w-[80%] bg-white border border-slate-200 rounded-2xl rounded-tl-sm p-3.5 text-sm text-slate-700 shadow-sm">
                                {{ $msg->content }}
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <div class="flex-1 flex flex-col items-center justify-center p-12 text-center">
                <svg class="w-16 h-16 text-slate-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                <h4 class="text-slate-900 font-medium">Select a conversation</h4>
                <p class="text-sm text-slate-500 mt-1">Click on a session from the sidebar to view the transcript.</p>
            </div>
        @endif
    </div>
</div>
@endsection

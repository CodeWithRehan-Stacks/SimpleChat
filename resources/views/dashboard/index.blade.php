@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-end">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Welcome back, {{ auth()->user()->name ?? 'Admin' }}!</h1>
        <p class="mt-1 text-slate-500 text-sm">Here's what's happening with your chatbots today.</p>
    </div>
    <a href="{{ route('dashboard.chatbots.create') }}" class="btn-primary inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition-all">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
        New Chatbot
    </a>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-medium text-slate-500 uppercase tracking-wider">Active Chatbots</h3>
            <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
            </div>
        </div>
        <p class="mt-4 text-3xl font-extrabold text-slate-900">{{ $chatbotsCount ?? 0 }}</p>
    </div>
    
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-medium text-slate-500 uppercase tracking-wider">Total Conversations</h3>
            <div class="w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" /></svg>
            </div>
        </div>
        <p class="mt-4 text-3xl font-extrabold text-slate-900">{{ $conversationsCount ?? 0 }}</p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-medium text-slate-500 uppercase tracking-wider">Active Devices (DCP eyes)</h3>
            <div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center text-green-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
            </div>
        </div>
        <p class="mt-4 text-3xl font-extrabold text-slate-900">{{ $activeDevicesCount ?? 0 }}</p>
    </div>
</div>

<!-- Recent Logs Panel -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-200 flex justify-between items-center">
        <h3 class="text-lg font-bold text-slate-900">Recent Chat Sessions</h3>
        <a href="{{ route('dashboard.logs') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">View All</a>
    </div>
    <div class="divide-y divide-slate-100">
        @if(isset($recentConversations) && $recentConversations->count() > 0)
            @foreach($recentConversations as $convo)
                <div class="p-6 hover:bg-slate-50 transition flex justify-between items-center">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 font-medium">
                            #{{ substr($convo->session_uuid, 0, 4) }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-900">{{ $convo->chatbot->name ?? 'Unknown Bot' }}</p>
                            <p class="text-xs text-slate-500">{{ $convo->messages()->count() }} messages · {{ $convo->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center rounded-full bg-{{ $convo->status == 'active' ? 'green' : 'slate' }}-100 px-2.5 py-0.5 text-xs font-medium text-{{ $convo->status == 'active' ? 'green' : 'slate' }}-800">
                        {{ ucfirst($convo->status) }}
                    </span>
                </div>
            @endforeach
        @else
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <h4 class="text-slate-900 font-medium">No conversations yet</h4>
                <p class="text-sm text-slate-500 mt-1">Deploy your chatbot widget to start receiving messages.</p>
            </div>
        @endif
    </div>
</div>
@endsection

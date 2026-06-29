@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-end">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">My Chatbots</h1>
        <p class="mt-1 text-slate-500 text-sm">Manage and deploy your AI agents.</p>
    </div>
    <a href="{{ route('dashboard.chatbots.create') }}" class="btn-primary inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition-all">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
        Create New
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Chatbot Details</th>
                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tone</th>
                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status & Device</th>
                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Integration Key</th>
                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-slate-200">
            @php
                $chatbots = auth()->user()->businesses()->first()?->chatbots ?? collect();
            @endphp
            
            @forelse($chatbots as $bot)
            <tr class="hover:bg-slate-50 transition-colors">
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold">
                            {{ substr($bot->name, 0, 1) }}
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-bold text-slate-900">{{ $bot->name }}</div>
                            <div class="text-xs text-slate-500">Created {{ $bot->created_at->format('M j, Y') }}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800">
                        {{ $bot->tone }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($bot->connection_status)
                        <div class="flex items-center text-sm text-slate-900">
                            <span class="w-2 h-2 rounded-full bg-green-500 mr-2 animate-pulse"></span>
                            Connected
                        </div>
                        <div class="text-xs text-slate-500 mt-1 flex items-center">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            {{ $bot->current_device ?? 'Unknown' }}
                        </div>
                    @else
                        <div class="flex items-center text-sm text-slate-500">
                            <span class="w-2 h-2 rounded-full bg-slate-300 mr-2"></span>
                            Offline
                        </div>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center" x-data="{ copy() { navigator.clipboard.writeText('<script src=\'{{ url('/widget.js') }}\' data-api-key=\'{{ $bot->api_key }}\' defer></script>'); alert('Widget Script Copied!'); } }">
                        <code class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded border border-slate-200">
                            &lt;script src="..."&gt;&lt;/script&gt;
                        </code>
                        <button @click="copy" class="ml-2 text-blue-600 hover:text-blue-800 focus:outline-none" title="Copy Integration Script">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </button>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <a href="#" class="text-slate-400 hover:text-blue-600 mr-3">Edit</a>
                    <a href="#" class="text-slate-400 hover:text-red-600">Delete</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center">
                    <svg class="w-12 h-12 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    <p class="text-slate-500">You haven't created any chatbots yet.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="mb-8">
    <a href="{{ route('dashboard.chatbots.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800 flex items-center mb-4">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        Back to Chatbots
    </a>
    <h1 class="text-2xl font-bold text-slate-900">Create New Chatbot</h1>
    <p class="mt-1 text-slate-500 text-sm">Configure your AI agent's personality and knowledge.</p>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden max-w-3xl">
    <form action="#" method="POST" class="p-6 md:p-8 space-y-6">
        @csrf
        
        <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2" for="name">Bot Name</label>
            <input type="text" id="name" name="name" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm" placeholder="e.g. Sales Assistant" />
            <p class="mt-2 text-xs text-slate-500">This is for internal use and will not be shown to your users.</p>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2" for="tone">Personality Tone</label>
            <div class="relative">
                <select id="tone" name="tone" class="appearance-none w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm bg-white">
                    <option value="Professional">Professional & Helpful</option>
                    <option value="Casual">Casual & Friendly</option>
                    <option value="Friendly">Energetic & Enthusiastic</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2" for="system_instructions">System Instructions / Knowledge Base</label>
            <textarea id="system_instructions" name="system_instructions" rows="6" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm" placeholder="You are a customer support agent for our shoe store. We offer free shipping on orders over $50. Our return policy is 30 days..."></textarea>
            <p class="mt-2 text-xs text-slate-500">Provide the context, rules, and facts the AI should use to answer user queries.</p>
        </div>

        <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
            <a href="{{ route('dashboard.chatbots.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">Cancel</a>
            <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition-all">Save & Generate Key</button>
        </div>
    </form>
</div>
@endsection

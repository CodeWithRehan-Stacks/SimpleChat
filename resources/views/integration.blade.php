@extends('layouts.public')

@section('title', 'Integration Guide - Simple Chat')

@section('content')
<section class="py-16 md:py-24 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight">Integration <span class="text-blue-600">Guide</span></h1>
            <p class="mt-4 text-xl text-slate-600">Deploy your chatbot anywhere in seconds.</p>
        </div>

        <div class="bg-white rounded-2xl p-8 md:p-12 shadow-sm border border-slate-200">
            <div class="space-y-12">
                
                <!-- Step 1 -->
                <div class="flex gap-6">
                    <div class="flex-shrink-0 mt-1">
                        <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-lg shadow-md">1</div>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-slate-900">Create Your Bot</h3>
                        <p class="mt-2 text-slate-600 leading-relaxed">Navigate to your Simple Chat dashboard and click "Create New". Use our intuitive editor to define your bot's personality and upload any context it needs to know.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="flex gap-6">
                    <div class="flex-shrink-0 mt-1">
                        <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-lg shadow-md">2</div>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-slate-900">Copy the Integration Snippet</h3>
                        <p class="mt-2 text-slate-600 leading-relaxed">Once your bot is created, go to the <strong>My Chatbots</strong> list. Click the "Copy Integration Script" button next to your bot. This script already contains your unique API key.</p>
                        
                        <div class="mt-4 bg-slate-900 rounded-xl p-4 overflow-x-auto border border-slate-700">
                            <code class="text-sm text-green-400 font-mono">
                                &lt;!-- Paste this right before the closing &lt;/body&gt; tag --&gt;<br>
                                &lt;script src="https://simplechat.ai/widget.js" data-api-key="YOUR_API_KEY_HERE" defer&gt;&lt;/script&gt;
                            </code>
                        </div>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="flex gap-6">
                    <div class="flex-shrink-0 mt-1">
                        <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-lg shadow-md">3</div>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-slate-900">Go Live & Monitor</h3>
                        <p class="mt-2 text-slate-600 leading-relaxed">Paste the snippet into your website's HTML. The widget will instantly appear! You can return to the dashboard at any time to monitor live chats, track devices, and view resolution analytics.</p>
                    </div>
                </div>

            </div>
            
            <div class="mt-12 pt-8 border-t border-slate-100 text-center">
                <a href="{{ route('login') }}" class="btn-primary inline-flex items-center justify-center px-8 py-3.5 text-base font-semibold text-white rounded-xl shadow-lg">
                    Build your first bot now
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
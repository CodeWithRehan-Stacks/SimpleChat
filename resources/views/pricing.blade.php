@extends('layouts.public')

@section('title', 'Pricing - Simple Chat')

@section('content')
<section class="py-16 md:py-24 bg-slate-50 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-full h-full overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-40 -left-40 w-96 h-96 rounded-full bg-blue-200 opacity-20 blur-3xl"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight">Simple, transparent <span class="text-blue-600">pricing</span></h1>
            <p class="mt-4 text-xl text-slate-600">Start for free. Scale when you're ready. No hidden fees.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <!-- Free Tier -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-200 flex flex-col">
                <h3 class="text-xl font-bold text-slate-900">Starter</h3>
                <p class="mt-2 text-sm text-slate-500">Perfect for small projects and testing.</p>
                <div class="mt-6 mb-8">
                    <span class="text-4xl font-extrabold text-slate-900">$0</span>
                    <span class="text-slate-500 font-medium">/month</span>
                </div>
                <ul class="space-y-4 mb-8 flex-1">
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-slate-600">1 Chatbot</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-slate-600">1,000 messages / mo</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-slate-600">Standard AI model</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-slate-600">Basic Telemetry</span>
                    </li>
                </ul>
                <a href="{{ route('login') }}" class="w-full py-3 px-4 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold rounded-xl text-center transition">Get Started</a>
            </div>

            <!-- Pro Tier -->
            <div class="bg-slate-900 rounded-3xl p-8 shadow-xl border border-blue-600 transform md:-translate-y-4 flex flex-col relative">
                <div class="absolute top-0 right-8 transform -translate-y-1/2">
                    <span class="bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">Most Popular</span>
                </div>
                <h3 class="text-xl font-bold text-white">Professional</h3>
                <p class="mt-2 text-sm text-slate-400">For growing businesses needing scale.</p>
                <div class="mt-6 mb-8">
                    <span class="text-4xl font-extrabold text-white">$29</span>
                    <span class="text-slate-400 font-medium">/month</span>
                </div>
                <ul class="space-y-4 mb-8 flex-1">
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-blue-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-slate-300">Up to 5 Chatbots</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-blue-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-slate-300">Unlimited messages</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-blue-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-slate-300">Advanced AI (Gemini Pro)</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-blue-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-slate-300">Full DCP Eyes Telemetry</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-blue-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-slate-300">Remove branding</span>
                    </li>
                </ul>
                <a href="{{ route('login') }}" class="w-full py-3 px-4 btn-primary text-white font-bold rounded-xl text-center shadow-lg transition">Start 14-Day Free Trial</a>
            </div>

            <!-- Enterprise Tier -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-200 flex flex-col">
                <h3 class="text-xl font-bold text-slate-900">Enterprise</h3>
                <p class="mt-2 text-sm text-slate-500">Custom solutions for large volumes.</p>
                <div class="mt-6 mb-8">
                    <span class="text-4xl font-extrabold text-slate-900">Custom</span>
                </div>
                <ul class="space-y-4 mb-8 flex-1">
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-slate-600">Unlimited Chatbots</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-slate-600">Custom Integrations</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-slate-600">Dedicated Account Manager</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-slate-600">SLA Guarantee</span>
                    </li>
                </ul>
                <a href="/contact" class="w-full py-3 px-4 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold rounded-xl text-center transition">Contact Sales</a>
            </div>
        </div>
    </div>
</section>
@endsection

@extends('layouts.public')

@section('content')
    <!-- ===== HERO SECTION ===== -->
    <section class="relative overflow-hidden bg-slate-50 pt-16 pb-20 md:pt-24 md:pb-32">
        <!-- Abstract Background Shapes -->
        <div class="absolute top-0 inset-x-0 h-full overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-blue-400 opacity-20 blur-3xl"></div>
            <div class="absolute top-40 -left-20 w-72 h-72 rounded-full bg-indigo-400 opacity-20 blur-3xl"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

                <!-- Left: Text + CTA -->
                <div class="space-y-6 md:space-y-8">
                    <div class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700 ring-1 ring-blue-600/10 ring-inset">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600 mr-2 animate-pulse"></span>
                        AI Customer Support
                    </div>

                    <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold tracking-tight text-slate-900 leading-[1.1]">
                        Deploy Your AI Chatbot in <span class="text-blue-600">3 Simple Steps</span>
                    </h1>

                    <p class="text-lg sm:text-xl text-slate-600 max-w-lg leading-relaxed">
                        No coding required. Build, train, and deploy intelligent customer support chatbots in minutes — then integrate with your existing stack via our powerful API.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 pt-2">
                        <a href="{{ route('login') }}" class="btn-primary inline-flex items-center justify-center px-7 py-3.5 text-base font-semibold text-white rounded-xl shadow-lg shadow-blue-600/20">
                            Start Free Trial
                            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                        </a>
                        <a href="#features" class="inline-flex items-center justify-center px-7 py-3.5 text-base font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
                            Learn More
                        </a>
                    </div>

                    <div class="flex items-center gap-6 pt-2 text-sm text-slate-500">
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                            <span>No credit card required</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                            <span>14-day free trial</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Dashboard preview card -->
                <div class="relative mt-8 lg:mt-0 z-10">
                    <div class="dashboard-preview rounded-2xl p-4 sm:p-6">
                        <div class="dashboard-preview-inner rounded-xl p-4 sm:p-6 shadow-sm">
                            <div class="flex items-center justify-between border-b border-slate-200 pb-4 mb-5">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center text-white text-xs font-bold">SC</div>
                                    <div>
                                        <div class="text-sm font-semibold text-slate-900">Chatbot Dashboard</div>
                                        <div class="text-xs text-slate-500">Live · 2 active sessions</div>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-1.5"></span>
                                        Online
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-3 mb-5">
                                <div class="bg-slate-50 rounded-lg p-3 text-center">
                                    <div class="text-lg font-bold text-slate-900">1.2k</div>
                                    <div class="text-[10px] text-slate-500 uppercase tracking-wide">Conversations</div>
                                </div>
                                <div class="bg-slate-50 rounded-lg p-3 text-center">
                                    <div class="text-lg font-bold text-slate-900">94%</div>
                                    <div class="text-[10px] text-slate-500 uppercase tracking-wide">Resolution</div>
                                </div>
                                <div class="bg-slate-50 rounded-lg p-3 text-center">
                                    <div class="text-lg font-bold text-slate-900">8s</div>
                                    <div class="text-[10px] text-slate-500 uppercase tracking-wide">Avg. reply</div>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <div class="flex items-start gap-3">
                                    <div class="w-7 h-7 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-[10px] font-bold">AI</div>
                                    <div class="flex-1 bg-slate-50 rounded-lg p-3 text-sm text-slate-700">Hi there! How can I help you today?</div>
                                </div>
                                <div class="flex items-start gap-3 justify-end">
                                    <div class="flex-1 bg-blue-50 rounded-lg p-3 text-sm text-slate-700">I need help with my order #12345.</div>
                                    <div class="w-7 h-7 rounded-full bg-slate-200 flex items-center justify-center text-slate-500 text-[10px] font-bold">U</div>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-t border-slate-200 flex items-center gap-2">
                                <div class="flex-1 bg-slate-50 rounded-full px-4 py-2 text-sm text-slate-400">Type a message…</div>
                                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FEATURES GRID ===== -->
    <section id="features" class="bg-slate-50 py-16 md:py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14 md:mb-16">
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900">Built for <span class="text-blue-600">non-technical</span> teams</h2>
                <p class="mt-4 text-lg text-slate-600">Everything you need to deploy intelligent customer support — without writing a single line of code.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-10">
                <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition-all duration-300 border border-slate-200/50 hover:-translate-y-1">
                    <div class="feature-icon-bg w-14 h-14 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" /></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">No-Code Prompt Setup</h3>
                    <p class="mt-3 text-slate-600 leading-relaxed">Design your chatbot's personality and knowledge base using a simple, intuitive editor. No technical skills needed.</p>
                </div>

                <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition-all duration-300 border border-slate-200/50 hover:-translate-y-1">
                    <div class="feature-icon-bg w-14 h-14 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" /></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">Instant API Integration</h3>
                    <p class="mt-3 text-slate-600 leading-relaxed">Deploy your chatbot anywhere with a single API call. Works with your website, mobile app, or custom tools.</p>
                </div>

                <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition-all duration-300 border border-slate-200/50 hover:-translate-y-1">
                    <div class="feature-icon-bg w-14 h-14 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">Live Telemetry</h3>
                    <p class="mt-3 text-slate-600 leading-relaxed">Monitor conversations in real time. See device types, session durations, and user behavior instantly.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CTA SECTION ===== -->
    <section class="bg-slate-900 py-16 md:py-20 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI4IiBoZWlnaHQ9IjgiPgo8cmVjdCB3aWR0aD0iOCIgaGVpZ2h0PSI4IiBmaWxsPSIjZmZmIiBmaWxsLW9wYWNpdHk9IjAuMDUiLz4KPHBhdGggZD0iTTAgMGg4djhIMHoiIGZpbGw9Im5vbmUiLz4KPC9zdmc+')]"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h2 class="text-3xl md:text-4xl font-extrabold text-white">Ready to <span class="text-blue-400">transform</span> your customer support?</h2>
            <p class="mt-4 text-lg text-slate-300 max-w-2xl mx-auto">
                Join thousands of businesses using Simple Chat to automate support, delight customers, and save hours every week.
            </p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('login') }}" class="cta-gradient inline-flex items-center justify-center px-8 py-3.5 text-base font-semibold text-white rounded-xl shadow-lg shadow-blue-500/20 hover:shadow-blue-500/30 transition-all duration-200">
                    Create Free Account
                    <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                </a>
                <a href="/integration" class="inline-flex items-center justify-center px-8 py-3.5 text-base font-medium text-white border border-slate-600 hover:border-slate-400 rounded-xl transition-colors">
                    View Integration Guide
                </a>
            </div>
            <p class="mt-5 text-sm text-slate-400">No credit card required · 14-day free trial · Cancel anytime</p>
        </div>
    </section>
@endsection
@extends('layouts.public')

@section('title', 'Contact Us - Simple Chat')

@section('content')
<section class="py-16 md:py-24 bg-white relative overflow-hidden">
    <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-blue-50 opacity-50 blur-3xl pointer-events-none"></div>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight">Get in <span class="text-blue-600">Touch</span></h1>
            <p class="mt-4 text-lg text-slate-600">Have questions about Simple Chat? We'd love to hear from you.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-8 md:p-10">
            <form action="#" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="first_name" class="block text-sm font-semibold text-slate-700 mb-2">First Name</label>
                        <input type="text" id="first_name" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm" placeholder="John" required>
                    </div>
                    <div>
                        <label for="last_name" class="block text-sm font-semibold text-slate-700 mb-2">Last Name</label>
                        <input type="text" id="last_name" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm" placeholder="Doe" required>
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                    <input type="email" id="email" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm" placeholder="john@company.com" required>
                </div>

                <div>
                    <label for="message" class="block text-sm font-semibold text-slate-700 mb-2">How can we help?</label>
                    <textarea id="message" rows="5" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm" placeholder="Tell us about your project or question..." required></textarea>
                </div>

                <button type="submit" class="w-full btn-primary py-3.5 px-4 rounded-xl text-white font-bold text-lg shadow-md transition-all">
                    Send Message
                </button>
            </form>
        </div>

        <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-6 text-center">
            <div class="p-6 bg-slate-50 rounded-2xl">
                <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="font-bold text-slate-900">Email Support</h3>
                <p class="mt-1 text-sm text-slate-500">support@simplechat.ai</p>
            </div>
            <div class="p-6 bg-slate-50 rounded-2xl">
                <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path></svg>
                </div>
                <h3 class="font-bold text-slate-900">Community</h3>
                <p class="mt-1 text-sm text-slate-500">Join our Discord server</p>
            </div>
        </div>
    </div>
</section>
@endsection

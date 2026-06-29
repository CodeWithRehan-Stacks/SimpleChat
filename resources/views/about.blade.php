@extends('layouts.public')

@section('title', 'About Us - Simple Chat')

@section('content')
<section class="py-16 md:py-24 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight">About <span class="text-blue-600">Simple Chat</span></h1>
            <p class="mt-4 text-xl text-slate-600">Democratizing AI for businesses of all sizes.</p>
        </div>

        <div class="prose prose-lg prose-blue mx-auto text-slate-600">
            <p>
                At Simple Chat, we believe that powerful AI shouldn't be restricted to massive tech companies with teams of engineers. We started this project with a single goal: to make AI-driven customer support accessible to the non-technical business owner.
            </p>
            <p class="mt-4">
                Whether you run a local bakery, an emerging e-commerce brand, or a growing SaaS platform, your customers demand instant, accurate support. Simple Chat empowers you to deliver exactly that, in just 3 simple steps, without writing a single line of code.
            </p>
            
            <h2 class="text-2xl font-bold text-slate-900 mt-12 mb-4">Our Mission</h2>
            <div class="bg-blue-50 border border-blue-100 rounded-2xl p-8 mb-8">
                <p class="text-blue-900 font-medium text-lg italic">
                    "To build intuitive, powerful, and privacy-first AI tools that let founders focus on what they do best: building their business."
                </p>
            </div>

            <h2 class="text-2xl font-bold text-slate-900 mt-12 mb-4">Why We Built This</h2>
            <p>
                We saw too many founders struggling with complex bot builders, managing bloated API integrations, and trying to parse confusing telemetry. Simple Chat strips away the noise. You get a simple text editor to define your bot, and a beautiful dashboard to monitor the results. That's it.
            </p>
        </div>
    </div>
</section>
@endsection

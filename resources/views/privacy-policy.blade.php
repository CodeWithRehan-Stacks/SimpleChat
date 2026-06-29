@extends('layouts.public')

@section('title', 'Privacy Policy - Simple Chat')

@section('content')
<section class="py-16 md:py-24 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl md:text-5xl font-extrabold text-slate-900 tracking-tight mb-8">Privacy Policy</h1>
        
        <div class="prose prose-blue prose-lg text-slate-600">
            <p class="text-sm text-slate-500 mb-8">Last Updated: {{ date('F j, Y') }}</p>

            <h3>1. Introduction</h3>
            <p>At Simple Chat, your privacy is our priority. This Privacy Policy outlines how we collect, use, and protect your information when you use our SaaS platform and embeddable chat widgets.</p>

            <h3>2. Information We Collect</h3>
            <p>We may collect the following types of information:</p>
            <ul>
                <li><strong>Account Information:</strong> Name, email address, and billing details when you create an account.</li>
                <li><strong>Chat Data:</strong> The transcripts of conversations between your users and the chatbots hosted on our platform.</li>
                <li><strong>Telemetry Data ("DCP eyes"):</strong> Device types (e.g., iOS Mobile, Desktop Web), general location data based on IP addresses, and session durations to help you monitor chatbot performance.</li>
            </ul>

            <h3>3. How We Use Your Information</h3>
            <p>We use the collected information to:</p>
            <ul>
                <li>Provide, operate, and maintain the Simple Chat service.</li>
                <li>Improve our AI models and chatbot routing algorithms.</li>
                <li>Provide analytics and telemetry via your user dashboard.</li>
                <li>Communicate with you regarding updates, security alerts, and support.</li>
            </ul>

            <h3>4. Data Security</h3>
            <p>We implement industry-standard security measures to protect your data. All communication between our widgets and servers is encrypted using SSL/TLS. We do not sell your personal data or your customers' chat transcripts to third parties.</p>

            <h3>5. Contact Us</h3>
            <p>If you have any questions about this Privacy Policy, please contact us at privacy@simplechat.ai.</p>
        </div>
    </div>
</section>
@endsection

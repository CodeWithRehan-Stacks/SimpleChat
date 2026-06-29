@extends('layouts.public')

@section('title', 'Terms of Service - Simple Chat')

@section('content')
<section class="py-16 md:py-24 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl md:text-5xl font-extrabold text-slate-900 tracking-tight mb-8">Terms of Service</h1>
        
        <div class="prose prose-blue prose-lg text-slate-600">
            <p class="text-sm text-slate-500 mb-8">Last Updated: {{ date('F j, Y') }}</p>

            <h3>1. Acceptance of Terms</h3>
            <p>By accessing or using Simple Chat ("Service"), you agree to be bound by these Terms of Service. If you do not agree to these terms, you may not use the Service.</p>

            <h3>2. Use of Service</h3>
            <p>You may use the Service strictly in accordance with these Terms. You are responsible for ensuring that the integration of the Simple Chat widget on your website complies with your local laws and regulations, including but not limited to GDPR and CCPA.</p>

            <h3>3. Prohibited Conduct</h3>
            <p>You agree not to:</p>
            <ul>
                <li>Use the Service to generate or distribute malicious, illegal, or abusive content.</li>
                <li>Attempt to reverse engineer, decompile, or hack the Service.</li>
                <li>Use the Service in any manner that could disable, overburden, or impair the platform infrastructure.</li>
            </ul>

            <h3>4. Subscription and Billing</h3>
            <p>Certain features of the Service are billed on a subscription basis. You will be billed in advance on a recurring, periodic basis. All fees are non-refundable unless required by law.</p>

            <h3>5. Limitation of Liability</h3>
            <p>In no event shall Simple Chat, nor its directors, employees, or agents, be liable for any indirect, incidental, special, consequential, or punitive damages, including loss of profits, data, or goodwill, arising out of your use of the Service.</p>

            <h3>6. Changes to Terms</h3>
            <p>We reserve the right to modify or replace these Terms at any time. We will notify you of any material changes by posting the new Terms on this site.</p>
        </div>
    </div>
</section>
@endsection

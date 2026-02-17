@extends('layouts.app')
@section('title', 'Privacy Policy')
@section('content')
    <section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <p class="text-xs uppercase tracking-[0.2em] text-gold-500 font-medium mb-3">Legal</p>
        <h1 class="font-serif text-3xl text-navy-500 mb-8">Privacy Policy</h1>

        <div class="space-y-6 text-sm text-slate-600 leading-relaxed">
            <p>Alden Blake Coaching ("we," "our," or "us") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, and safeguard your personal information.</p>

            <h2 class="font-serif text-lg text-navy-500 pt-4">Information We Collect</h2>
            <p>We collect information you provide directly: name, email address, company, and any details shared through our contact forms or booking system. We also collect standard web analytics data including IP address, browser type, and pages visited.</p>

            <h2 class="font-serif text-lg text-navy-500 pt-4">How We Use Your Information</h2>
            <p>We use your information to: respond to inquiries, schedule and deliver coaching sessions, process payments, send occasional updates about our services (with your consent), and improve our website.</p>

            <h2 class="font-serif text-lg text-navy-500 pt-4">Confidentiality of Coaching</h2>
            <p>All coaching conversations are strictly confidential. We do not share, publish, or disclose any information discussed during coaching sessions without explicit written consent. This is a foundational principle of our practice.</p>

            <h2 class="font-serif text-lg text-navy-500 pt-4">Data Security</h2>
            <p>We implement appropriate technical and organizational measures to protect your personal data against unauthorized access, alteration, disclosure, or destruction.</p>

            <h2 class="font-serif text-lg text-navy-500 pt-4">Contact</h2>
            <p>For questions about this Privacy Policy, please contact us at <a href="{{ route('contact') }}" class="text-gold-600 hover:text-gold-700 transition">our contact page</a>.</p>

            <p class="text-xs text-slate-400 pt-6">Last updated: February 2026</p>
        </div>
    </section>
@endsection

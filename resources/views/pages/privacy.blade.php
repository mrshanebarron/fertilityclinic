@extends('layouts.app')
@section('title', 'Privacy Policy')
@section('content')
    <section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <h1 class="font-serif text-4xl text-slate-900 mb-4">Privacy Policy</h1>
        <p class="text-sm text-slate-800/40 mb-10">Last updated: February 2026</p>

        <div class="space-y-8 text-sm text-slate-800/70 leading-relaxed">
            <div>
                <h2 class="font-serif text-xl text-slate-900 mb-3">1. Data Controller</h2>
                <p>Dr. Vassilis Sarafis ("we", "us") is the data controller for personal information collected through this website and our services. We are based in Larisa, Thessaly, Greece, and operate under EU data protection regulations (GDPR).</p>
            </div>

            <div>
                <h2 class="font-serif text-xl text-slate-900 mb-3">2. Information We Collect</h2>
                <p class="mb-3">We collect information you provide directly:</p>
                <ul class="list-disc list-inside space-y-1 ml-2">
                    <li>Contact information (name, email, phone number)</li>
                    <li>Medical records and health information you submit for consultations</li>
                    <li>Payment information (processed securely via Stripe)</li>
                    <li>Newsletter subscription preferences</li>
                    <li>App usage data (Safari Fertility App)</li>
                </ul>
            </div>

            <div>
                <h2 class="font-serif text-xl text-slate-900 mb-3">3. How We Use Your Information</h2>
                <p>Your data is used to provide fertility consultation services, process payments, send appointment reminders, deliver purchased content, and — with your consent — send newsletter updates. Health data is processed under GDPR Article 9(2)(h) for medical purposes.</p>
            </div>

            <div>
                <h2 class="font-serif text-xl text-slate-900 mb-3">4. Data Sharing</h2>
                <p>We do not sell your data. We share information only with: Stripe (payment processing), MailerLite (email marketing, with consent), and Google Analytics (anonymised usage statistics). All processors are GDPR-compliant.</p>
            </div>

            <div>
                <h2 class="font-serif text-xl text-slate-900 mb-3">5. Data Retention</h2>
                <p>Medical records are retained for 10 years as required by Greek medical law. Payment records are retained for 7 years for tax compliance. Marketing preferences can be updated or withdrawn at any time.</p>
            </div>

            <div>
                <h2 class="font-serif text-xl text-slate-900 mb-3">6. Your Rights</h2>
                <p>Under GDPR, you have the right to access, rectify, erase, restrict processing, port your data, and object to processing. To exercise these rights, contact us at info@drsarafis.com.</p>
            </div>

            <div>
                <h2 class="font-serif text-xl text-slate-900 mb-3">7. Cookies</h2>
                <p>We use essential cookies for website functionality and analytics cookies (Google Analytics) with your consent. You can manage preferences through the cookie consent banner.</p>
            </div>

            <div>
                <h2 class="font-serif text-xl text-slate-900 mb-3">8. Contact</h2>
                <p>For privacy-related enquiries: info@drsarafis.com or write to Dr. Vassilis Sarafis, University Hospital of Larisa, Fertility Department, Larisa 41334, Greece.</p>
            </div>
        </div>
    </section>
@endsection

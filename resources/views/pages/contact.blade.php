@extends('layouts.app')
@section('title', 'Contact')
@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid lg:grid-cols-2 gap-20">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-teal-600 mb-3">Contact</p>
                <h1 class="font-serif text-4xl text-slate-900 mb-6">Get in touch</h1>
                <p class="text-slate-800/60 leading-relaxed mb-10">Whether you have a question about consultations, IVF treatment, or anything else — I'm here to help. Send a message and I'll respond within one business day.</p>
                <form class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-slate-800/40 mb-2">Full Name</label>
                            <input type="text" class="w-full px-4 py-3 bg-white border border-cream-200 rounded-lg text-sm focus:border-teal-500 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-slate-800/40 mb-2">Email</label>
                            <input type="email" class="w-full px-4 py-3 bg-white border border-cream-200 rounded-lg text-sm focus:border-teal-500 outline-none transition">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-slate-800/40 mb-2">Subject</label>
                        <select class="w-full px-4 py-3 bg-white border border-cream-200 rounded-lg text-sm text-slate-800/60 focus:border-teal-500 outline-none transition">
                            <option>General Enquiry</option>
                            <option>Online Consultation</option>
                            <option>IVF in Greece</option>
                            <option>The Fertility Navigator (Book)</option>
                            <option>Safari App</option>
                            <option>Press & Media</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-slate-800/40 mb-2">Message</label>
                        <textarea rows="5" class="w-full px-4 py-3 bg-white border border-cream-200 rounded-lg text-sm focus:border-teal-500 outline-none transition resize-none"></textarea>
                    </div>
                    <button type="submit" class="px-8 py-3.5 bg-teal-500 text-white text-sm font-medium rounded-lg hover:bg-teal-600 transition">Send Message</button>
                </form>
            </div>
            <div class="space-y-10 lg:pt-16">
                <div>
                    <h3 class="text-xs uppercase tracking-wider text-teal-600 mb-3">Clinic</h3>
                    <p class="text-sm text-slate-800/70 leading-relaxed">University Hospital of Larisa<br>Fertility Department<br>Larisa, 41334<br>Thessaly, Greece</p>
                </div>
                <div>
                    <h3 class="text-xs uppercase tracking-wider text-teal-600 mb-3">Direct</h3>
                    <div class="space-y-1 text-sm text-slate-800/70">
                        <p>info@drsarafis.com</p>
                        <p>+30 241 000 0000</p>
                    </div>
                </div>
                <div>
                    <h3 class="text-xs uppercase tracking-wider text-teal-600 mb-3">Online Consultations</h3>
                    <p class="text-sm text-slate-800/60 leading-relaxed mb-3">Available Monday–Friday, 9:00–18:00 EET. Evening and weekend slots available by request.</p>
                    <a href="{{ route('consultations') }}" class="text-sm text-teal-600 hover:text-teal-700 transition font-medium">Book a Consultation &rarr;</a>
                </div>
                <div class="bg-teal-50 rounded-xl border border-teal-100 p-6">
                    <p class="text-sm text-slate-800/60 leading-relaxed"><strong class="text-slate-800">Response time:</strong> I personally respond to all enquiries within one business day. For urgent medical concerns, please contact your local healthcare provider.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

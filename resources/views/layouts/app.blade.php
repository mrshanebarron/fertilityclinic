<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Dr. Vassilis Sarafis | Fertility Specialist</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        teal: { 50: '#F0FAFA', 100: '#D8F4F2', 200: '#B0E9E5', 300: '#7DD8D0', 400: '#5ABCB2', 500: '#3FA89C', 600: '#2F8A80', 700: '#276E67', 800: '#235854', 900: '#1F4945' },
                        amber: { 400: '#E8985F', 500: '#D98548', 600: '#C4713A' },
                        slate: { 800: '#333333', 900: '#1A1A1A' },
                        cream: { 50: '#FDFCFA', 100: '#FAF7F2', 200: '#F2ECE2' },
                    },
                    fontFamily: {
                        serif: ['Lora', 'Georgia', 'serif'],
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>
</head>
<body class="bg-cream-50 text-slate-800 font-sans antialiased">
    <div class="bg-teal-500 text-white text-center py-2 text-xs tracking-wide">
        <span class="opacity-90">Online fertility consultations available worldwide</span>
        <span class="mx-2 opacity-50">|</span>
        <a href="{{ route('consultations') }}" class="underline underline-offset-2 hover:opacity-80 transition">Book Now &rarr;</a>
    </div>

    <header class="bg-white/95 backdrop-blur-sm border-b border-cream-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-teal-500 rounded-full flex items-center justify-center">
                        <span class="font-serif text-white font-bold text-lg">VS</span>
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-slate-900 leading-tight">Dr. Vassilis Sarafis</div>
                        <div class="text-[11px] text-teal-600 tracking-wide">Fertility Specialist</div>
                    </div>
                </a>
                <nav class="hidden lg:flex items-center gap-7">
                    <a href="{{ route('consultations') }}" class="text-sm text-slate-800/70 hover:text-teal-600 transition">Consultations</a>
                    <a href="{{ route('ivf') }}" class="text-sm text-slate-800/70 hover:text-teal-600 transition">IVF in Greece</a>
                    <a href="{{ route('book') }}" class="text-sm text-slate-800/70 hover:text-teal-600 transition">Book</a>
                    <a href="{{ route('app') }}" class="text-sm text-slate-800/70 hover:text-teal-600 transition">Safari App</a>
                    <a href="{{ route('about') }}" class="text-sm text-slate-800/70 hover:text-teal-600 transition">About</a>
                    <a href="{{ route('blog.index') }}" class="text-sm text-slate-800/70 hover:text-teal-600 transition">Resources</a>
                    <a href="{{ route('consultations') }}" class="px-5 py-2.5 bg-teal-500 text-white text-sm font-medium rounded-lg hover:bg-teal-600 transition">Book Consultation</a>
                </nav>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-slate-900 text-cream-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid md:grid-cols-4 gap-12">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-9 h-9 bg-teal-500 rounded-full flex items-center justify-center">
                            <span class="font-serif text-white font-bold">VS</span>
                        </div>
                        <div class="text-sm font-semibold text-white">Dr. Vassilis Sarafis</div>
                    </div>
                    <p class="text-sm text-cream-200/50 leading-relaxed">Board-certified reproductive specialist offering fertility consultations worldwide and IVF treatment in Greece.</p>
                </div>
                <div>
                    <h4 class="text-xs uppercase tracking-wider text-cream-200/30 mb-4">Services</h4>
                    <ul class="space-y-2 text-sm text-cream-200/50">
                        <li><a href="{{ route('consultations') }}" class="hover:text-teal-400 transition">Consultations</a></li>
                        <li><a href="{{ route('ivf') }}" class="hover:text-teal-400 transition">IVF in Greece</a></li>
                        <li><a href="{{ route('book') }}" class="hover:text-teal-400 transition">The Fertility Navigator</a></li>
                        <li><a href="{{ route('app') }}" class="hover:text-teal-400 transition">Safari App</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs uppercase tracking-wider text-cream-200/30 mb-4">Learn</h4>
                    <ul class="space-y-2 text-sm text-cream-200/50">
                        <li><a href="{{ route('blog.index') }}" class="hover:text-teal-400 transition">Resources & Blog</a></li>
                        <li><a href="{{ route('faq') }}" class="hover:text-teal-400 transition">FAQ</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-teal-400 transition">About Dr. Sarafis</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-teal-400 transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs uppercase tracking-wider text-cream-200/30 mb-4">Contact</h4>
                    <div class="space-y-2 text-sm text-cream-200/50">
                        <p>Larisa, Thessaly, Greece</p>
                        <p>info@drsarafis.com</p>
                        <p>+30 241 000 0000</p>
                        <p class="pt-2"><a href="{{ route('contact') }}" class="text-teal-400 hover:text-teal-300 transition">Send a Message &rarr;</a></p>
                    </div>
                </div>
            </div>
            <div class="border-t border-white/10 mt-12 pt-8 flex flex-col sm:flex-row justify-between gap-4">
                <p class="text-xs text-cream-200/30">&copy; {{ date('Y') }} Dr. Vassilis Sarafis. All rights reserved.</p>
                <div class="flex gap-6 text-xs text-cream-200/30">
                    <a href="{{ route('privacy') }}" class="hover:text-cream-200/50 transition">Privacy Policy</a>
                    <a href="{{ route('contact') }}" class="hover:text-cream-200/50 transition">Contact</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>

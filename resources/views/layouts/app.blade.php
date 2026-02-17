<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — Alden Blake</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: { 50: '#f0f3f8', 100: '#d8e0ed', 200: '#b1c1db', 300: '#7e98be', 400: '#506f9e', 500: '#1B2432', 600: '#18202d', 700: '#141b26', 800: '#0f141d', 900: '#0a0e14' },
                        gold: { 50: '#fdf9f0', 100: '#f9efd5', 200: '#f0dba6', 300: '#e5c577', 400: '#d9ae4d', 500: '#C9A96E', 600: '#b08e4e', 700: '#8c6f3a', 800: '#6b5429', 900: '#4a3a1b' },
                        cream: { 50: '#FDFCFA', 100: '#F8F6F2', 200: '#F0EDE6', 300: '#E5E0D6', 400: '#D4CEC0' },
                        slate: { 50: '#f8fafc', 100: '#f1f5f9', 200: '#e2e8f0', 300: '#cbd5e1', 400: '#94a3b8', 500: '#64748b', 600: '#475569', 700: '#334155', 800: '#1e293b', 900: '#0f172a' },
                    },
                    fontFamily: {
                        serif: ['Playfair Display', 'Georgia', 'serif'],
                        sans: ['DM Sans', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        body { font-family: 'DM Sans', system-ui, sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-cream-100 text-slate-800 antialiased">
    {{-- Nav --}}
    <header class="border-b border-slate-200/60">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <span class="font-serif text-xl font-semibold text-navy-500 tracking-tight">Alden Blake</span>
                </a>
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('about') }}" class="text-sm text-slate-500 hover:text-navy-500 transition">About</a>
                    <a href="{{ route('coaching.index') }}" class="text-sm text-slate-500 hover:text-navy-500 transition">Coaching</a>
                    <a href="{{ route('cases.index') }}" class="text-sm text-slate-500 hover:text-navy-500 transition">Case Studies</a>
                    <a href="{{ route('blog.index') }}" class="text-sm text-slate-500 hover:text-navy-500 transition">Insights</a>
                    <a href="{{ route('contact') }}" class="text-sm text-slate-500 hover:text-navy-500 transition">Contact</a>
                    <a href="{{ route('booking') }}" class="px-5 py-2 bg-navy-500 text-cream-100 text-sm font-medium hover:bg-gold-500 transition">Book a Call</a>
                </div>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-navy-500 text-cream-300">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                <div>
                    <p class="font-serif text-lg text-cream-100 mb-3">Alden Blake</p>
                    <p class="text-sm text-cream-400 leading-relaxed">Executive coach and leadership consultant based in the San Francisco Bay Area. Working with leaders who want to be better, not just busier.</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-widest text-gold-500 mb-4">Coaching</p>
                    <div class="space-y-2">
                        <a href="{{ route('coaching.show', 'executive-leadership') }}" class="block text-sm text-cream-400 hover:text-cream-100 transition">Executive Leadership</a>
                        <a href="{{ route('coaching.show', 'emerging-leaders') }}" class="block text-sm text-cream-400 hover:text-cream-100 transition">Emerging Leaders</a>
                        <a href="{{ route('coaching.show', 'team-alignment') }}" class="block text-sm text-cream-400 hover:text-cream-100 transition">Team Alignment</a>
                        <a href="{{ route('coaching.show', 'career-transition') }}" class="block text-sm text-cream-400 hover:text-cream-100 transition">Career Transition</a>
                    </div>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-widest text-gold-500 mb-4">Resources</p>
                    <div class="space-y-2">
                        <a href="{{ route('cases.index') }}" class="block text-sm text-cream-400 hover:text-cream-100 transition">Case Studies</a>
                        <a href="{{ route('blog.index') }}" class="block text-sm text-cream-400 hover:text-cream-100 transition">Insights</a>
                        <a href="{{ route('booking') }}" class="block text-sm text-cream-400 hover:text-cream-100 transition">Book a Call</a>
                    </div>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-widest text-gold-500 mb-4">Legal</p>
                    <div class="space-y-2">
                        <a href="{{ route('privacy') }}" class="block text-sm text-cream-400 hover:text-cream-100 transition">Privacy Policy</a>
                        <a href="{{ route('terms') }}" class="block text-sm text-cream-400 hover:text-cream-100 transition">Terms of Service</a>
                        <a href="{{ route('contact') }}" class="block text-sm text-cream-400 hover:text-cream-100 transition">Contact</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-cream-800 pt-6 flex flex-col sm:flex-row justify-between items-center gap-4">
                <p class="text-xs text-cream-500">&copy; {{ date('Y') }} Alden Blake Coaching. All rights reserved.</p>
                <p class="text-xs text-cream-600">ICF Professional Certified Coach (PCC)</p>
            </div>
        </div>
    </footer>
</body>
</html>

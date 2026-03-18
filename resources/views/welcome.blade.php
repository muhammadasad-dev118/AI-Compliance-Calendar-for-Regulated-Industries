<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fleet Compliance | AI-Powered Regulatory Roadmap</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {"50":"#fffbeb","100":"#fef3c7","200":"#fde68a","300":"#fcd34d","400":"#fbbf24","500":"#f59e0b","600":"#d97706","700":"#b45309","800":"#92400e","900":"#78350f","950":"#451a03"}
                    },
                    fontFamily: {
                        'sans': ['Outfit', 'ui-sans-serif', 'system-ui'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #050505;
            color: #ffffff;
            overflow-x: hidden;
        }

        .glass-nav {
            background: rgba(10, 10, 10, 0.7);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .hero-gradient {
            background: radial-gradient(circle at center, rgba(245, 158, 11, 0.15) 0%, transparent 70%);
        }

        .glow-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .glow-card:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(245, 158, 11, 0.3);
            transform: translateY(-5px);
            box-shadow: 0 20px 40px -20px rgba(0, 0, 0, 0.5);
        }

        .dashboard-glow {
            box-shadow: 0 0 100px -20px rgba(245, 158, 11, 0.3);
        }

        .pricing-active {
            border: 2px solid #f59e0b;
            background: rgba(245, 158, 11, 0.05);
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
    </style>
</head>
<body class="antialiased">

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 w-full z-50 glass-nav">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-primary-500 rounded-xl flex items-center justify-center shadow-lg shadow-primary-500/30">
                    <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <span class="text-xl font-black tracking-tighter uppercase italic">Fleet<span class="text-primary-500">Sync</span></span>
            </div>

            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-400">
                <a href="#features" class="hover:text-white transition-colors uppercase tracking-widest text-[11px] font-bold">Features</a>
                <a href="#pricing" class="hover:text-white transition-colors uppercase tracking-widest text-[11px] font-bold">Pricing</a>
                <a href="#about" class="hover:text-white transition-colors uppercase tracking-widest text-[11px] font-bold">Compliance</a>
            </div>

            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/admin') }}" class="text-[11px] font-black uppercase tracking-widest text-primary-500 border border-primary-500/20 px-6 py-2.5 rounded-full hover:bg-primary-500/10 transition-all">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-[11px] font-black uppercase tracking-widest text-gray-400 hover:text-white transition-colors">Sign In</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-[11px] font-black uppercase tracking-widest bg-primary-500 text-black px-6 py-2.5 rounded-full hover:bg-primary-400 transition-all shadow-lg shadow-primary-500/20">Get Started</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-40 pb-20 overflow-hidden">
        <div class="absolute inset-0 hero-gradient"></div>
        
        <div class="max-w-7xl mx-auto px-6 relative z-10 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/5 border border-white/10 mb-8 animate-bounce">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-primary-500"></span>
                </span>
                <span class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">AI-Powered Compliance v2.0 Released</span>
            </div>

            <h1 class="text-6xl md:text-8xl font-black tracking-tighter text-white mb-6 leading-none italic">
                Regulatory Compliance <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-400 to-primary-600">Perfected by AI.</span>
            </h1>

            <p class="max-w-2xl mx-auto text-gray-400 text-lg md:text-xl mb-10 font-medium leading-relaxed">
                Automatically extract truck data, track driver renewals, and never miss a permit expiry. The definitive roadmap for fleet operators in regulated industries.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-20 animate-pulse">
                <a href="{{ route('register') }}" class="w-full sm:w-auto px-10 py-5 bg-primary-500 text-black font-black uppercase italic tracking-widest rounded-2xl shadow-2xl shadow-primary-500/40 hover:scale-105 transition-transform active:scale-95 text-lg">
                    Start Your Free Trial
                </a>
                <a href="#features" class="w-full sm:w-auto px-10 py-5 bg-white/5 border border-white/10 text-white font-black uppercase italic tracking-widest rounded-2xl hover:bg-white/10 transition-all text-lg">
                    View Features
                </a>
            </div>

            <!-- Dashboard Mockup -->
            <div class="relative max-w-5xl mx-auto">
                <div class="absolute -inset-1 bg-gradient-to-r from-primary-500 to-amber-600 rounded-3xl blur opacity-20"></div>
                <div class="relative rounded-3xl border border-white/10 overflow-hidden dashboard-glow">
                    <img src="/assets/branding/dashboard-mockup.png" alt="Dashboard Mockup" class="w-full h-auto">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Grid -->
    <section id="features" class="py-32 relative">
        <div class="max-w-7xl mx-auto px-6">
            <div class="mb-20">
                <h2 class="text-[10px] font-black uppercase tracking-[0.3em] text-primary-500 mb-4">Core Infrastructure</h2>
                <h3 class="text-4xl md:text-6xl font-black tracking-tighter italic">Engineered for Reliability.</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-gray-100">
                <!-- Feature 1 -->
                <div class="glow-card p-10 rounded-[2.5rem] flex flex-col gap-6">
                    <div class="w-16 h-16 bg-primary-500/10 rounded-2xl flex items-center justify-center text-primary-500">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h4 class="text-2xl font-black italic">AI Document Extraction</h4>
                    <p class="text-gray-400 leading-relaxed font-medium capitalize">Upload any permit, insurance, or license. Our AI automatically extracts expiry dates, policy numbers, and compliance categories instantly.</p>
                </div>

                <!-- Feature 2 -->
                <div class="glow-card p-10 rounded-[2.5rem] flex flex-col gap-6">
                    <div class="w-16 h-16 bg-blue-500/10 rounded-2xl flex items-center justify-center text-blue-500">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h4 class="text-2xl font-black italic">Visual Compliance Calendar</h4>
                    <p class="text-gray-400 leading-relaxed font-medium">A unified, high-contrast calendar view for your entire fleet. Spot upcoming renewals and overdue items at a single glance with smart legends.</p>
                </div>

                <!-- Feature 3 -->
                <div class="glow-card p-10 rounded-[2.5rem] flex flex-col gap-6">
                    <div class="w-16 h-16 bg-green-500/10 rounded-2xl flex items-center justify-center text-green-500">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="text-2xl font-black italic">Predictive Alerts</h4>
                    <p class="text-gray-400 leading-relaxed font-medium">Multi-stage smart notifications. Get alerted 30, 15, and 7 days before any compliance item expires via SMS, Email, and Dashboard.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="py-32 bg-white/5 relative">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-24">
                <h2 class="text-[10px] font-black uppercase tracking-[0.3em] text-primary-500 mb-4">Scalable Growth</h2>
                <h3 class="text-5xl md:text-7xl font-black tracking-tighter italic">Transparent Pricing.</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($plans as $key => $plan)
                    @php
                        $isPro = $key === 'pro';
                    @endphp
                    <div @class([
                        'relative flex flex-col p-10 rounded-[3rem] transition-all duration-300',
                        'bg-white/5 border border-white/10' => !$isPro,
                        'pricing-active bg-primary-500/[0.03] scale-110 z-10 shadow-2xl shadow-primary-500/20' => $isPro
                    ])>
                        @if($isPro)
                            <div class="absolute -top-5 left-1/2 -translate-x-1/2">
                                <span class="bg-primary-500 text-black text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full shadow-lg shadow-primary-500/30">Recommended</span>
                            </div>
                        @endif

                        <div class="mb-10">
                            <h4 class="text-2xl font-black italic mb-2 uppercase tracking-tight">{{ $plan['name'] }}</h4>
                            <div class="flex items-baseline gap-1">
                                <span class="text-5xl font-black italic tracking-tighter">${{ $plan['price_monthly'] }}</span>
                                <span class="text-gray-500 font-bold">/mo</span>
                            </div>
                        </div>

                        <ul class="space-y-4 mb-10 flex-grow">
                            @foreach($plan['features'] as $feature)
                                <li class="flex items-start gap-3 text-sm font-medium text-gray-300">
                                    <svg class="w-5 h-5 text-primary-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>

                        <div class="pt-8 border-t border-white/10">
                            <div class="grid grid-cols-2 gap-2 mb-8 text-[11px] font-black uppercase tracking-tighter text-gray-500">
                                <span>{{ $plan['limits']['trucks'] < 0 ? 'Unlimited' : $plan['limits']['trucks'] }} Trucks</span>
                                <span>{{ $plan['limits']['drivers'] < 0 ? 'Unlimited' : $plan['limits']['drivers'] }} Drivers</span>
                            </div>
                            
                            <a href="{{ route('register') }}" @class([
                                'block w-full text-center py-5 rounded-2xl font-black uppercase italic tracking-widest transition-all',
                                'bg-white/10 text-white hover:bg-white/20' => !$isPro,
                                'bg-primary-500 text-black hover:bg-primary-400 shadow-xl shadow-primary-500/30' => $isPro
                            ])>
                                Get Started
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-20 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-10">
            <div class="flex flex-col items-center md:items-start gap-4">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-primary-500 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <span class="text-lg font-black tracking-tighter uppercase italic">Fleet<span class="text-primary-500">Sync</span></span>
                </div>
                <p class="text-gray-500 text-sm font-medium">© 2026 Fleet Compliance Systems Inc. All rights reserved.</p>
            </div>

            <div class="flex items-center gap-10 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">
                <a href="#" class="hover:text-primary-500 transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-primary-500 transition-colors">Terms of Service</a>
                <a href="#" class="hover:text-primary-500 transition-colors">Contact Support</a>
            </div>
        </div>
    </footer>

</body>
</html>

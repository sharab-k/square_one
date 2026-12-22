<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enterprise Solutions — Intelligent Technology for Businesses | Square One</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/index.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <style>
        .navbar_heading {
            font-family: "Montserrat", sans-serif !important;
        }
        * {
            font-family: "Inter Tight", sans-serif;
        }
        :root {
            --bg-black: #000000;
            --text-white: #ffffff;
            --brand-green: #ccf799;
        }
        body {
            background-color: var(--bg-black);
            color: var(--text-white);
            font-optical-sizing: auto;
            font-variation-settings: "wdth" 100;
        }
        ::-webkit-scrollbar {
            display: none;
        }

        /* Continuous Marquee Animation */
        @keyframes marqueeLeft {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .marquee-track {
            display: flex;
            width: max-content;
            animation: marqueeLeft 38s linear infinite;
        }
        .marquee-track:hover {
            animation-play-state: paused;
        }

        /* Infinite Cards Slider Animations */
        @keyframes scrollCardsLeft {
            0% { transform: translateX(0); }
            100% { transform: translateX(calc(-50% - 16px)); }
        }
        @keyframes scrollCardsRight {
            0% { transform: translateX(calc(-50% - 16px)); }
            100% { transform: translateX(0); }
        }
        .cards-slider-left {
            display: flex;
            width: max-content;
            animation: scrollCardsLeft 48s linear infinite;
        }
        .cards-slider-right {
            display: flex;
            width: max-content;
            animation: scrollCardsRight 48s linear infinite;
        }
        .cards-slider-left:hover,
        .cards-slider-right:hover {
            animation-play-state: paused;
        }

        /* Subtle luxury card gradient borders */
        .enterprise-glass-card {
            background: linear-gradient(180deg, rgba(22, 22, 22, 0.75) 0%, rgba(10, 10, 10, 0.85) 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .enterprise-glass-card:hover {
            border-color: rgba(255, 255, 255, 0.22);
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.7);
        }

        .enterprise-highlight-card {
            background: linear-gradient(135deg, #02231c 0%, #032b24 50%, #011410 100%);
            border: 1px solid rgba(204, 247, 153, 0.2);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .enterprise-highlight-card:hover {
            border-color: rgba(204, 247, 153, 0.45);
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -15px rgba(2, 35, 28, 0.8);
        }
    </style>
</head>
<body class="min-h-screen overflow-x-hidden flex flex-col justify-between relative bg-black text-white selection:bg-[#ccf799] selection:text-black">

    @include('components.demo-modal')

    <!-- Mobile Drawer Navigation -->
    <div id="mobile-menu" class="fixed inset-0 w-full h-screen bg-black z-[999] hidden flex-col justify-between px-8 py-12 lg:hidden">
        <div class="flex justify-between items-center w-full">
            <a href="{{ route('home') }}">
                <span class="navbar_heading text-2xl font-extrabold tracking-tight text-white">S Q U A R E O N E</span>
            </a> 
            <button id="menu-close-btn" class="p-2 text-white hover:text-neutral-400 transition focus:outline-none" aria-label="Close Menu">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <nav class="flex flex-col space-y-7 text-3xl font-bold tracking-tight text-left my-auto w-full">
            <a href="{{ route('services') }}" class="mobile-nav-link text-neutral-200 hover:text-white transition duration-300 flex items-center justify-between group py-2 border-b border-neutral-900">
                <span>Services</span> <span class="text-2xl text-neutral-500 group-hover:text-white transition">→</span>
            </a>
            <a href="{{ route('ourwork') }}" class="mobile-nav-link text-neutral-200 hover:text-white transition duration-300 flex items-center justify-between group py-2 border-b border-neutral-900">
                <span>Our work</span> <span class="text-2xl text-neutral-500 group-hover:text-white transition">→</span>
            </a>
            <a href="{{ route('whyus') }}" class="mobile-nav-link text-neutral-200 hover:text-white transition duration-300 flex items-center justify-between group py-2 border-b border-neutral-900">
                <span>Why us</span> <span class="text-2xl text-neutral-500 group-hover:text-white transition">→</span>
            </a>
            <a href="{{ route('pricing') }}" class="mobile-nav-link text-neutral-200 hover:text-white transition duration-300 flex items-center justify-between group py-2 border-b border-neutral-900">
                <span>Pricing</span> <span class="text-2xl text-neutral-500 group-hover:text-white transition">→</span>
            </a>
            <a href="{{ route('enterprise') }}" class="mobile-nav-link text-white transition duration-300 flex items-center justify-between group py-2 border-b border-neutral-900 font-extrabold">
                <span class="flex items-center gap-2">Enterprise <span class="text-[10px] uppercase font-bold tracking-widest px-2 py-0.5 rounded-full bg-[#ccf799] text-black">New</span></span>
                <span class="text-2xl text-white transition">→</span>
            </a>
        </nav>

        <div class="mobile-nav-footer w-full flex flex-col space-y-4 pt-6 border-t border-neutral-900">
            <button class="open-demo-trigger w-full bg-white text-black font-extrabold py-4 rounded-full text-center hover:bg-neutral-200 transition duration-300">
                Book a demo
            </button>
        </div>
    </div>

    <!-- MAIN NAVBAR (Exact same global navbar identity as all pages) -->
    <header class="w-full sticky top-0 z-50 px-6 md:px-12 py-6" style="background-color: var(--bg-black);">
        <div class="max-w-7xl mx-auto flex justify-between items-center w-full gap-4 relative">
            
            <div class="text-2xl font-extrabold tracking-tight text-white cursor-pointer shrink-0">
                <a href="{{ route('home') }}" class="navbar_heading">S Q U A R E  O N E</a> 
            </div>
            
            <nav class="hidden lg:flex items-center space-x-6 xl:space-x-8 text-sm font-medium text-neutral-400 whitespace-nowrap overflow-hidden">
                <a href="{{ route('services') }}" class="hover:text-white transition duration-200 flex items-center gap-1">Services </a>
                <a href="{{ route('ourwork') }}" class="hover:text-white transition duration-200">Our work</a>
                <a href="{{ route('whyus') }}" class="hover:text-white transition duration-200 flex items-center gap-1">Why us </a>
                <a href="{{ route('pricing') }}" class="hover:text-white transition duration-200">Pricing</a>
                <a href="{{ route('enterprise') }}" class="text-white font-semibold transition duration-200 flex items-center gap-2">
                    <span>Enterprise</span>
                </a>
            </nav>
            
            <div class="flex items-center space-x-4 shrink-0">
                <button class="open-demo-trigger hidden sm:inline-block bg-white text-black font-bold px-6 py-2.5 rounded-full text-sm hover:bg-neutral-200 transition duration-300 shadow-md">
                    Book a demo
                </button>

                <button id="menu-open-btn" class="lg:hidden flex items-center justify-center p-2 text-white hover:text-neutral-400 transition focus:outline-none z-40" aria-label="Open Menu">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

        </div>
    </header>

    <main class="w-full flex-grow relative overflow-hidden bg-black text-white">

        <!-- =========================================================================
             SECTION 01: PREMIUM HIGH-IMPACT ENTERPRISE HERO (Black Luxury Theme)
             ========================================================================= -->
        <section class="w-full relative min-h-[90vh] flex items-center justify-center pt-16 pb-24 md:pt-24 md:pb-32 px-6 md:px-12 bg-black">
            <!-- Subtle Radial Gradient Background Glows -->
            <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[500px] bg-emerald-950/20 blur-[140px] pointer-events-none rounded-full"></div>
            <div class="absolute top-1/3 right-10 w-[450px] h-[450px] bg-[#ccf799]/5 blur-[160px] pointer-events-none rounded-full"></div>

            <div class="max-w-7xl mx-auto w-full relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                    
                    <!-- Hero Content Left -->
                    <div class="lg:col-span-7 space-y-8 text-left">
                        <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white/5 border border-white/10 backdrop-blur-md">
                            <span class="w-2 h-2 rounded-full bg-[#ccf799] animate-ping"></span>
                            <span class="text-[11px] font-bold tracking-[0.25em] uppercase text-zinc-300">SQUARE ONE FOR ENTERPRISE</span>
                        </div>

                        <h1 class="text-4xl sm:text-6xl md:text-7xl font-extrabold tracking-tight text-white leading-[1.06]">
                            Built for Enterprise. <br>
                            <span class="font-serif italic font-normal text-zinc-300">Designed for what’s next.</span>
                        </h1>

                        <p class="text-neutral-300 text-base sm:text-lg md:text-xl font-light leading-relaxed max-w-2xl">
                            Empowering ambitious organizations with intelligent AI solutions, advanced automation, and scalable digital experiences that move businesses forward.
                        </p>

                        <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                            <button class="open-demo-trigger inline-flex items-center justify-center px-8 py-4 rounded-full bg-white text-black font-extrabold text-sm sm:text-base hover:bg-neutral-200 transition-all duration-300 shadow-xl hover:scale-[1.02]">
                                Book a Consultation →
                            </button>
                            <a href="#capabilities" class="inline-flex items-center justify-center px-8 py-4 rounded-full bg-white/5 border border-white/15 text-white font-medium text-sm sm:text-base hover:bg-white/10 hover:border-white/30 transition-all duration-300 backdrop-blur-md">
                                Explore Our Capabilities
                            </a>
                        </div>

                        <!-- Micro trust badges below hero -->
                        <div class="pt-8 border-t border-white/10 grid grid-cols-3 gap-6 max-w-lg">
                            <div>
                                <span class="block text-2xl md:text-3xl font-extrabold text-white">99.9%</span>
                                <span class="text-[11px] text-neutral-400 font-medium uppercase tracking-wider mt-0.5 block">Uptime Architecture</span>
                            </div>
                            <div>
                                <span class="block text-2xl md:text-3xl font-extrabold text-white">24/5</span>
                                <span class="text-[11px] text-neutral-400 font-medium uppercase tracking-wider mt-0.5 block">Sync Collaboration</span>
                            </div>
                            <div>
                                <span class="block text-2xl md:text-3xl font-extrabold text-white">&lt;24h</span>
                                <span class="text-[11px] text-neutral-400 font-medium uppercase tracking-wider mt-0.5 block">Response Sprint</span>
                            </div>
                        </div>
                    </div>

                    <!-- Hero Visual Composition Right (Multi-Layer Glass Dashboard) -->
                    <div class="lg:col-span-5 relative">
                        <div class="relative w-full aspect-[4/5] max-w-lg mx-auto rounded-3xl overflow-hidden border border-white/15 shadow-2xl bg-zinc-950">
                            <!-- Background Infrastructure Visual -->
                            <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?q=80&w=1000&auto=format&fit=crop" 
                                 alt="Enterprise Cloud Engineering" 
                                 class="w-full h-full object-cover object-center filter brightness-65 contrast-110 scale-105 hover:scale-100 transition-transform duration-1000 ease-out">
                            
                            <!-- Ambient Gradient Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent"></div>

                            <!-- Floating Glass Module 1: AI Engine Status -->
                            <div class="absolute top-6 left-6 right-6 p-5 rounded-2xl bg-black/75 backdrop-blur-xl border border-white/15 shadow-2xl space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-bold tracking-widest uppercase text-[#ccf799] flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#ccf799]"></span>
                                        S1 ORCHESTRATION ENGINE
                                    </span>
                                    <span class="text-[10px] font-mono text-zinc-400">ACTIVE // 14 NODES</span>
                                </div>
                                <div class="text-sm font-semibold text-white tracking-tight">
                                    "Autonomous workflow pipeline routed 3,420 multi-channel tasks with 0 latency spikes."
                                </div>
                            </div>

                            <!-- Floating Glass Module 2: Enterprise Metrics -->
                            <div class="absolute bottom-6 left-6 right-6 p-5 rounded-2xl bg-black/85 backdrop-blur-xl border border-white/15 shadow-2xl space-y-3">
                                <div class="flex items-center justify-between text-[11px] text-zinc-400">
                                    <span>Deployment Health</span>
                                    <span class="text-emerald-400 font-mono font-semibold">OPTIMAL 100%</span>
                                </div>
                                <div class="w-full bg-white/10 rounded-full h-2 overflow-hidden">
                                    <div class="bg-gradient-to-r from-emerald-400 to-[#ccf799] h-full rounded-full w-[94%]"></div>
                                </div>
                                <div class="flex items-center justify-between text-[11px] text-zinc-300 font-light pt-1">
                                    <span>Custom Integrations</span>
                                    <span class="font-bold text-white">HubSpot · SAP · AWS · Stripe</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- =========================================================================
             SECTION 02: TRUST & CAPABILITIES (White Background Marquee Showcase as on Our Work)
             ========================================================================= -->
        <section id="capabilities" class="w-full bg-[#0a0a0a] pt-20 md:pt-28 border-t border-white/5 relative">
            <div class="max-w-7xl mx-auto px-6 md:px-12">
                
                <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                    <span class="text-[10px] md:text-xs font-bold tracking-[0.25em] uppercase text-neutral-400 block">
                        ENTERPRISE-GRADE COMPETENCIES
                    </span>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-normal tracking-tight text-white leading-tight">
                        Engineered for organizations that <span class="font-serif italic text-zinc-300">demand performance.</span>
                    </h2>
                    <p class="text-sm md:text-base text-neutral-400 font-light leading-relaxed">
                        We don't supply piecemeal freelance tasks. We provide comprehensive, architected solutions across every operational and digital vector.
                    </p>
                </div>

                <!-- 6 Strategic Capabilities Badges -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-20">
                    <div class="p-6 rounded-2xl enterprise-glass-card text-center space-y-3">
                        <div class="w-10 h-10 mx-auto rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-[#ccf799]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <h4 class="text-xs sm:text-sm font-semibold text-white leading-snug">AI & Intelligent Automation</h4>
                    </div>

                    <div class="p-6 rounded-2xl enterprise-glass-card text-center space-y-3">
                        <div class="w-10 h-10 mx-auto rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                        </div>
                        <h4 class="text-xs sm:text-sm font-semibold text-white leading-snug">Custom Software Engineering</h4>
                    </div>

                    <div class="p-6 rounded-2xl enterprise-glass-card text-center space-y-3">
                        <div class="w-10 h-10 mx-auto rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        </div>
                        <h4 class="text-xs sm:text-sm font-semibold text-white leading-snug">Enterprise Web Ecosystems</h4>
                    </div>

                    <div class="p-6 rounded-2xl enterprise-glass-card text-center space-y-3">
                        <div class="w-10 h-10 mx-auto rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-[#ccf799]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7v10c0 2 1.5 3 3.5 3h9c2 0 3.5-1 3.5-3V7c0-2-1.5-3-3.5-3h-9C5.5 4 4 5 4 7z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-3-3v6"/></svg>
                        </div>
                        <h4 class="text-xs sm:text-sm font-semibold text-white leading-snug">CRM & API Integrations</h4>
                    </div>

                    <div class="p-6 rounded-2xl enterprise-glass-card text-center space-y-3">
                        <div class="w-10 h-10 mx-auto rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </div>
                        <h4 class="text-xs sm:text-sm font-semibold text-white leading-snug">Workflow Orchestration</h4>
                    </div>

                    <div class="p-6 rounded-2xl enterprise-glass-card text-center space-y-3">
                        <div class="w-10 h-10 mx-auto rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-[#ccf799]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <h4 class="text-xs sm:text-sm font-semibold text-white leading-snug">Digital Transformation</h4>
                    </div>
                </div>

            </div>

            <!-- DEDICATED WHITE BRAND LOGO SHOWCASE SECTION (Exact same as Our Work page) -->
            <div id="brand-marquee-showcase" class="w-full bg-[#FCFDFA] py-14 md:py-18 border-t border-b border-zinc-200/60 text-zinc-900">
                <div class="w-full text-center px-6 mb-10 md:mb-12">
                    <span class="text-[10px] md:text-xs font-bold tracking-[0.25em] uppercase text-neutral-400 block">
                        TRUSTED BY THE WORLD'S BIGGEST BRANDS & CLIENT PORTFOLIO
                    </span>
                </div>

                <div class="marquee-container opacity-100 transition-opacity duration-300 w-full overflow-hidden relative">
                    <!-- Clean White Vignettes for Seamless Edge Fading -->
                    <div class="absolute inset-y-0 left-0 w-16 md:w-32 bg-gradient-to-r from-[#FCFDFA] via-[#FCFDFA]/80 to-transparent z-10 pointer-events-none"></div>
                    <div class="absolute inset-y-0 right-0 w-16 md:w-32 bg-gradient-to-l from-[#FCFDFA] via-[#FCFDFA]/80 to-transparent z-10 pointer-events-none"></div>

                    <div class="marquee-track flex items-center gap-6 md:gap-8 py-2">
                        
                        <!-- First Loop Group (All 16 Exact Logos in Original Colors) -->
                        <div class="flex items-center gap-5 md:gap-7 shrink-0">
                            <img src="{{ asset('assets/img/brands/Logo-Wolanin-MD-Aesthetics-green-1.png') }}" alt="WolaNin Aesthetics" class="h-9 md:h-11 w-auto max-w-[135px] md:max-w-[165px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300 mr-[-6px] md:mr-[-10px]">
                            <img src="{{ asset('assets/img/brands/YY_black.svg') }}" alt="YY Aesthetics" class="h-8 md:h-10 w-auto max-w-[70px] md:max-w-[90px] object-contain shrink-0 filter contrast-125 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300 mr-[-6px] md:mr-[-10px]">
                            <img src="{{ asset('assets/img/brands/Bildschirmfoto_2026-08-21_um_14.28.06_1200x.webp') }}" alt="Laser Zentrum Heidelberg" class="h-9 md:h-11 w-auto max-w-[135px] md:max-w-[175px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/asandra-black.png') }}" alt="Asandra MD" class="h-8 md:h-10 w-auto max-w-[125px] md:max-w-[155px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/Screenshot_2024-08-05_163649-removebg-preview-1.webp') }}" alt="Lvate" class="h-8 md:h-10 w-auto max-w-[105px] md:max-w-[130px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/Website-Logo-Deisgn3d-Realsuccess.png') }}" alt="Our Real Success" class="h-9 md:h-11 w-auto max-w-[125px] md:max-w-[160px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/1669607025592.png') }}" alt="High Key Agency" class="h-8 md:h-10 w-auto max-w-[115px] md:max-w-[145px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/RoofPlumbingLogo.webp') }}" alt="Roof Plumber Sydney" class="h-9 md:h-11 w-auto max-w-[130px] md:max-w-[165px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/main_logo2.png') }}" alt="Ammanah Legal" class="h-9 md:h-11 w-auto max-w-[120px] md:max-w-[150px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300 mr-[-6px] md:mr-[-10px]">
                            <img src="{{ asset('assets/img/brands/text-scrib-scaled.png') }}" alt="Scribble MH" class="h-8 md:h-10 w-auto max-w-[120px] md:max-w-[150px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/miras-clean.png') }}" alt="Miras" class="h-8 md:h-10 w-auto max-w-[110px] md:max-w-[135px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/rawayat-sng-logo_852e6ecd-adb3-411c-99f2-779d03c76c35.avif') }}" alt="Rawayat" class="h-9 md:h-11 w-auto max-w-[115px] md:max-w-[145px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300 mr-[-8px] md:mr-[-14px]">
                            <img src="{{ asset('assets/img/brands/ECHELON-LOGO-722x177px.webp') }}" alt="Echelon Financial" class="h-9 md:h-11 w-auto max-w-[130px] md:max-w-[165px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/laam-clean.png') }}" alt="Laam" class="h-7 md:h-9 w-auto max-w-[110px] md:max-w-[140px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/logo-1.png') }}" alt="Yingli Solar" class="h-9 md:h-11 w-auto max-w-[120px] md:max-w-[150px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/sundial-black.png') }}" alt="Sundial Home" class="h-8 md:h-10 w-auto max-w-[120px] md:max-w-[150px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                        </div>

                        <!-- Duplicate Loop Group (For Seamless Scrolling) -->
                        <div class="flex items-center gap-5 md:gap-7 shrink-0" aria-hidden="true">
                            <img src="{{ asset('assets/img/brands/Logo-Wolanin-MD-Aesthetics-green-1.png') }}" alt="WolaNin Aesthetics" class="h-9 md:h-11 w-auto max-w-[135px] md:max-w-[165px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300 mr-[-6px] md:mr-[-10px]">
                            <img src="{{ asset('assets/img/brands/YY_black.svg') }}" alt="YY Aesthetics" class="h-8 md:h-10 w-auto max-w-[70px] md:max-w-[90px] object-contain shrink-0 filter contrast-125 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300 mr-[-6px] md:mr-[-10px]">
                            <img src="{{ asset('assets/img/brands/Bildschirmfoto_2026-08-21_um_14.28.06_1200x.webp') }}" alt="Laser Zentrum Heidelberg" class="h-9 md:h-11 w-auto max-w-[135px] md:max-w-[175px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/asandra-black.png') }}" alt="Asandra MD" class="h-8 md:h-10 w-auto max-w-[125px] md:max-w-[155px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/Screenshot_2024-08-05_163649-removebg-preview-1.webp') }}" alt="Lvate" class="h-8 md:h-10 w-auto max-w-[105px] md:max-w-[130px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/Website-Logo-Deisgn3d-Realsuccess.png') }}" alt="Our Real Success" class="h-9 md:h-11 w-auto max-w-[125px] md:max-w-[160px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/1669607025592.png') }}" alt="High Key Agency" class="h-8 md:h-10 w-auto max-w-[115px] md:max-w-[145px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/RoofPlumbingLogo.webp') }}" alt="Roof Plumber Sydney" class="h-9 md:h-11 w-auto max-w-[130px] md:max-w-[165px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/main_logo2.png') }}" alt="Ammanah Legal" class="h-9 md:h-11 w-auto max-w-[120px] md:max-w-[150px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300 mr-[-6px] md:mr-[-10px]">
                            <img src="{{ asset('assets/img/brands/text-scrib-scaled.png') }}" alt="Scribble MH" class="h-8 md:h-10 w-auto max-w-[120px] md:max-w-[150px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/miras-clean.png') }}" alt="Miras" class="h-8 md:h-10 w-auto max-w-[110px] md:max-w-[135px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/rawayat-sng-logo_852e6ecd-adb3-411c-99f2-779d03c76c35.avif') }}" alt="Rawayat" class="h-9 md:h-11 w-auto max-w-[115px] md:max-w-[145px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300 mr-[-8px] md:mr-[-14px]">
                            <img src="{{ asset('assets/img/brands/ECHELON-LOGO-722x177px.webp') }}" alt="Echelon Financial" class="h-9 md:h-11 w-auto max-w-[130px] md:max-w-[165px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/laam-clean.png') }}" alt="Laam" class="h-7 md:h-9 w-auto max-w-[110px] md:max-w-[140px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/logo-1.png') }}" alt="Yingli Solar" class="h-9 md:h-11 w-auto max-w-[120px] md:max-w-[150px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                            <img src="{{ asset('assets/img/brands/sundial-black.png') }}" alt="Sundial Home" class="h-8 md:h-10 w-auto max-w-[120px] md:max-w-[150px] object-contain shrink-0 filter contrast-125 brightness-105 opacity-90 hover:opacity-100 hover:scale-105 drop-shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all duration-300">
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================================
             SECTION 03: ENTERPRISE SOLUTIONS (Dynamic Infinite Cards Carousel)
             ========================================================================= -->
        <section class="w-full bg-black py-24 md:py-36 relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-6 md:px-12 space-y-12">
                
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-6 border-b border-white/10">
                    <div>
                        <span class="text-[10px] md:text-xs font-bold tracking-[0.25em] uppercase text-[#ccf799] block mb-2">
                            SOLUTIONS ARCHITECTURE
                        </span>
                        <h2 class="text-3xl sm:text-4xl md:text-5xl font-normal tracking-tight text-white">
                            Engineered for scale. <br class="hidden sm:inline">
                            <span class="font-serif italic text-zinc-400">Deployed for impact.</span>
                        </h2>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                        <p class="text-neutral-400 text-sm md:text-base max-w-md font-light leading-relaxed">
                            Continuous horizontal overview of our modular enterprise capabilities. Hover over any solution card to pause.
                        </p>
                    </div>
                </div>

            </div>

            <!-- Left to Right Scrolling Cards Container -->
            <div class="relative w-full overflow-hidden mt-12 py-4">
                <!-- Vignette Edges for Clean Seamless Fade -->
                <div class="absolute left-0 top-0 bottom-0 w-16 md:w-32 bg-gradient-to-r from-black via-black/80 to-transparent z-20 pointer-events-none"></div>
                <div class="absolute right-0 top-0 bottom-0 w-16 md:w-32 bg-gradient-to-l from-black via-black/80 to-transparent z-20 pointer-events-none"></div>

                <div class="cards-slider-left gap-8 px-6">
                    
                    <!-- Card 1: Enterprise AI Agents -->
                    <div class="w-[360px] sm:w-[420px] enterprise-glass-card rounded-3xl overflow-hidden flex flex-col justify-between shrink-0 group">
                        <div class="relative w-full aspect-[16/10] overflow-hidden bg-zinc-950">
                            <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=1000&auto=format&fit=crop" 
                                 alt="Enterprise AI Agents" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out filter brightness-95">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#111111] via-transparent to-transparent"></div>
                            <span class="absolute top-4 left-4 text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full bg-black/60 backdrop-blur-md border border-white/15 text-white">
                                Autonomous Systems
                            </span>
                        </div>
                        <div class="p-8 space-y-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-xl md:text-2xl font-semibold tracking-tight text-white mb-2">Enterprise AI Agents</h3>
                                <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                                    Autonomous task agents trained on your organization's internal knowledge base to draft briefs, analyze datasets, and coordinate complex multi-team actions.
                                </p>
                            </div>
                            <div class="pt-4 border-t border-white/10 flex flex-wrap gap-2 text-[10px] font-mono text-zinc-300">
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Multi-Model LLMs</span>
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Vector DB</span>
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">SOC2 Standards</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: AI-Powered Customer Support -->
                    <div class="w-[360px] sm:w-[420px] enterprise-glass-card rounded-3xl overflow-hidden flex flex-col justify-between shrink-0 group">
                        <div class="relative w-full aspect-[16/10] overflow-hidden bg-zinc-950">
                            <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?q=80&w=1000&auto=format&fit=crop" 
                                 alt="Intelligent CX & Support" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out filter brightness-95">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#111111] via-transparent to-transparent"></div>
                            <span class="absolute top-4 left-4 text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full bg-black/60 backdrop-blur-md border border-white/15 text-white">
                                CX Automation
                            </span>
                        </div>
                        <div class="p-8 space-y-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-xl md:text-2xl font-semibold tracking-tight text-white mb-2">Intelligent CX & Support</h3>
                                <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                                    Next-generation ticketing, contextual conversational agents, and rapid resolution bots that resolve up to 70% of inbound tier-1 and tier-2 tickets autonomously.
                                </p>
                            </div>
                            <div class="pt-4 border-t border-white/10 flex flex-wrap gap-2 text-[10px] font-mono text-zinc-300">
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Omnichannel Sync</span>
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Sentiment Guard</span>
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Live Escalation</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Intelligent Workflow Automation -->
                    <div class="w-[360px] sm:w-[420px] enterprise-glass-card rounded-3xl overflow-hidden flex flex-col justify-between shrink-0 group">
                        <div class="relative w-full aspect-[16/10] overflow-hidden bg-zinc-950">
                            <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=1000&auto=format&fit=crop" 
                                 alt="Workflow Automation" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out filter brightness-95">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#111111] via-transparent to-transparent"></div>
                            <span class="absolute top-4 left-4 text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full bg-black/60 backdrop-blur-md border border-white/15 text-white">
                                Orchestration
                            </span>
                        </div>
                        <div class="p-8 space-y-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-xl md:text-2xl font-semibold tracking-tight text-white mb-2">Workflow Orchestration</h3>
                                <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                                    Eliminate repetitive manual bottlenecks. We unify disparate tools, enterprise CRMs, and asset pipelines into automated end-to-end event streams.
                                </p>
                            </div>
                            <div class="pt-4 border-t border-white/10 flex flex-wrap gap-2 text-[10px] font-mono text-zinc-300">
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Webhook Triggers</span>
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Microservices</span>
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Real-time Logs</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4: Custom Enterprise Platforms -->
                    <div class="w-[360px] sm:w-[420px] enterprise-glass-card rounded-3xl overflow-hidden flex flex-col justify-between shrink-0 group">
                        <div class="relative w-full aspect-[16/10] overflow-hidden bg-zinc-950">
                            <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=1000&auto=format&fit=crop" 
                                 alt="Custom Platforms" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out filter brightness-95">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#111111] via-transparent to-transparent"></div>
                            <span class="absolute top-4 left-4 text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full bg-black/60 backdrop-blur-md border border-white/15 text-white">
                                Full-Stack Core
                            </span>
                        </div>
                        <div class="p-8 space-y-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-xl md:text-2xl font-semibold tracking-tight text-white mb-2">Custom Enterprise Platforms</h3>
                                <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                                    Tailored web ecosystems, high-volume portals, and internal enterprise dashboards built with modern, ultra-reliable architectures like Laravel, React, and Vue.
                                </p>
                            </div>
                            <div class="pt-4 border-t border-white/10 flex flex-wrap gap-2 text-[10px] font-mono text-zinc-300">
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">High Concurrency</span>
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">RBAC</span>
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Audit Trails</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card 5: CRM & Business Process Integration -->
                    <div class="w-[360px] sm:w-[420px] enterprise-glass-card rounded-3xl overflow-hidden flex flex-col justify-between shrink-0 group">
                        <div class="relative w-full aspect-[16/10] overflow-hidden bg-zinc-950">
                            <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?q=80&w=1000&auto=format&fit=crop" 
                                 alt="CRM Integration" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out filter brightness-95">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#111111] via-transparent to-transparent"></div>
                            <span class="absolute top-4 left-4 text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full bg-black/60 backdrop-blur-md border border-white/15 text-white">
                                Middleware
                            </span>
                        </div>
                        <div class="p-8 space-y-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-xl md:text-2xl font-semibold tracking-tight text-white mb-2">CRM & Process Integration</h3>
                                <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                                    Deep custom two-way synchronization between Salesforce, HubSpot, Shopify Plus, SAP, and custom internal data lakes without duplicate records or sync delays.
                                </p>
                            </div>
                            <div class="pt-4 border-t border-white/10 flex flex-wrap gap-2 text-[10px] font-mono text-zinc-300">
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">REST & GraphQL</span>
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Queue Workers</span>
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Zero Data Loss</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card 6: Data Intelligence & Analytics -->
                    <div class="w-[360px] sm:w-[420px] enterprise-glass-card rounded-3xl overflow-hidden flex flex-col justify-between shrink-0 group">
                        <div class="relative w-full aspect-[16/10] overflow-hidden bg-zinc-950">
                            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=1000&auto=format&fit=crop" 
                                 alt="Data Intelligence" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out filter brightness-95">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#111111] via-transparent to-transparent"></div>
                            <span class="absolute top-4 left-4 text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full bg-black/60 backdrop-blur-md border border-white/15 text-white">
                                Telemetry
                            </span>
                        </div>
                        <div class="p-8 space-y-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-xl md:text-2xl font-semibold tracking-tight text-white mb-2">Data Intelligence & Telemetry</h3>
                                <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                                    Turn raw customer touchpoints into actionable predictive intelligence. Real-time visual dashboards, conversion tracking, and automated leadership reports.
                                </p>
                            </div>
                            <div class="pt-4 border-t border-white/10 flex flex-wrap gap-2 text-[10px] font-mono text-zinc-300">
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Predictive Modeling</span>
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">BI Dashboards</span>
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Custom KPIs</span>
                            </div>
                        </div>
                    </div>

                    <!-- DUPLICATE LOOP GROUP -->
                    <!-- Card 1 Duplicate -->
                    <div class="w-[360px] sm:w-[420px] enterprise-glass-card rounded-3xl overflow-hidden flex flex-col justify-between shrink-0 group">
                        <div class="relative w-full aspect-[16/10] overflow-hidden bg-zinc-950">
                            <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=1000&auto=format&fit=crop" 
                                 alt="Enterprise AI Agents" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out filter brightness-95">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#111111] via-transparent to-transparent"></div>
                            <span class="absolute top-4 left-4 text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full bg-black/60 backdrop-blur-md border border-white/15 text-white">
                                Autonomous Systems
                            </span>
                        </div>
                        <div class="p-8 space-y-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-xl md:text-2xl font-semibold tracking-tight text-white mb-2">Enterprise AI Agents</h3>
                                <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                                    Autonomous task agents trained on your organization's internal knowledge base to draft briefs, analyze datasets, and coordinate complex multi-team actions.
                                </p>
                            </div>
                            <div class="pt-4 border-t border-white/10 flex flex-wrap gap-2 text-[10px] font-mono text-zinc-300">
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Multi-Model LLMs</span>
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Vector DB</span>
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">SOC2 Standards</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 Duplicate -->
                    <div class="w-[360px] sm:w-[420px] enterprise-glass-card rounded-3xl overflow-hidden flex flex-col justify-between shrink-0 group">
                        <div class="relative w-full aspect-[16/10] overflow-hidden bg-zinc-950">
                            <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?q=80&w=1000&auto=format&fit=crop" 
                                 alt="Intelligent CX & Support" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out filter brightness-95">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#111111] via-transparent to-transparent"></div>
                            <span class="absolute top-4 left-4 text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full bg-black/60 backdrop-blur-md border border-white/15 text-white">
                                CX Automation
                            </span>
                        </div>
                        <div class="p-8 space-y-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-xl md:text-2xl font-semibold tracking-tight text-white mb-2">Intelligent CX & Support</h3>
                                <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                                    Next-generation ticketing, contextual conversational agents, and rapid resolution bots that resolve up to 70% of inbound tier-1 and tier-2 tickets autonomously.
                                </p>
                            </div>
                            <div class="pt-4 border-t border-white/10 flex flex-wrap gap-2 text-[10px] font-mono text-zinc-300">
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Omnichannel Sync</span>
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Sentiment Guard</span>
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Live Escalation</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 Duplicate -->
                    <div class="w-[360px] sm:w-[420px] enterprise-glass-card rounded-3xl overflow-hidden flex flex-col justify-between shrink-0 group">
                        <div class="relative w-full aspect-[16/10] overflow-hidden bg-zinc-950">
                            <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=1000&auto=format&fit=crop" 
                                 alt="Workflow Automation" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out filter brightness-95">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#111111] via-transparent to-transparent"></div>
                            <span class="absolute top-4 left-4 text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full bg-black/60 backdrop-blur-md border border-white/15 text-white">
                                Orchestration
                            </span>
                        </div>
                        <div class="p-8 space-y-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-xl md:text-2xl font-semibold tracking-tight text-white mb-2">Workflow Orchestration</h3>
                                <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                                    Eliminate repetitive manual bottlenecks. We unify disparate tools, enterprise CRMs, and asset pipelines into automated end-to-end event streams.
                                </p>
                            </div>
                            <div class="pt-4 border-t border-white/10 flex flex-wrap gap-2 text-[10px] font-mono text-zinc-300">
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Webhook Triggers</span>
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Microservices</span>
                                <span class="px-2.5 py-1 rounded-md bg-white/5 border border-white/10">Real-time Logs</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- =========================================================================
             SECTION 04: HOW WE WORK (Step-Based Enterprise Workflow Timeline)
             ========================================================================= -->
        <section class="w-full bg-[#0d0d0d] py-24 md:py-36 px-6 md:px-12 border-t border-white/5 relative">
            <div class="max-w-7xl mx-auto space-y-20">
                
                <div class="text-center max-w-3xl mx-auto space-y-3">
                    <span class="text-[10px] md:text-xs font-bold tracking-[0.25em] uppercase text-[#ccf799] block">
                        PRECISION EXECUTION
                    </span>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-normal tracking-tight text-white leading-tight">
                        How we engineer <span class="font-serif italic text-zinc-300">enterprise success.</span>
                    </h2>
                    <p class="text-sm md:text-base text-neutral-400 font-light leading-relaxed">
                        A structured, battle-tested implementation framework that eliminates ambiguity, protects deadlines, and ensures seamless corporate adoption.
                    </p>
                </div>

                <!-- 5-Step Stepper Container -->
                <div class="relative grid grid-cols-1 md:grid-cols-5 gap-8 lg:gap-6">
                    
                    <!-- Step 1 -->
                    <div class="space-y-5 relative">
                        <div class="flex items-center gap-4">
                            <span class="w-12 h-12 rounded-2xl bg-white/5 border border-white/15 flex items-center justify-center font-mono text-lg font-bold text-[#ccf799] shadow-lg">01</span>
                            <div class="h-px bg-white/10 flex-1 hidden md:block"></div>
                        </div>
                        <h4 class="text-lg font-semibold text-white tracking-tight">Discovery & Strategy</h4>
                        <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                            Deep dive into organizational goals, legacy dependencies, team workflows, and technical constraints to build a bulletproof blueprint.
                        </p>
                    </div>

                    <!-- Step 2 -->
                    <div class="space-y-5 relative">
                        <div class="flex items-center gap-4">
                            <span class="w-12 h-12 rounded-2xl bg-white/5 border border-white/15 flex items-center justify-center font-mono text-lg font-bold text-white shadow-lg">02</span>
                            <div class="h-px bg-white/10 flex-1 hidden md:block"></div>
                        </div>
                        <h4 class="text-lg font-semibold text-white tracking-tight">Architecture & Planning</h4>
                        <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                            Specification of cloud infrastructure, data schemas, API contracts, and security boundaries with milestone-based delivery sprints.
                        </p>
                    </div>

                    <!-- Step 3 -->
                    <div class="space-y-5 relative">
                        <div class="flex items-center gap-4">
                            <span class="w-12 h-12 rounded-2xl bg-white/5 border border-white/15 flex items-center justify-center font-mono text-lg font-bold text-[#ccf799] shadow-lg">03</span>
                            <div class="h-px bg-white/10 flex-1 hidden md:block"></div>
                        </div>
                        <h4 class="text-lg font-semibold text-white tracking-tight">Design & Development</h4>
                        <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                            Production-grade engineering with clean code standards, atomic design systems, and rapid continuous integration environments.
                        </p>
                    </div>

                    <!-- Step 4 -->
                    <div class="space-y-5 relative">
                        <div class="flex items-center gap-4">
                            <span class="w-12 h-12 rounded-2xl bg-white/5 border border-white/15 flex items-center justify-center font-mono text-lg font-bold text-white shadow-lg">04</span>
                            <div class="h-px bg-white/10 flex-1 hidden md:block"></div>
                        </div>
                        <h4 class="text-lg font-semibold text-white tracking-tight">Integration & Testing</h4>
                        <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                            Comprehensive penetration testing, load validation under peak concurrency, and fault-tolerant end-to-end sandbox rehearsals.
                        </p>
                    </div>

                    <!-- Step 5 -->
                    <div class="space-y-5 relative">
                        <div class="flex items-center gap-4">
                            <span class="w-12 h-12 rounded-2xl bg-white/5 border border-white/15 flex items-center justify-center font-mono text-lg font-bold text-[#ccf799] shadow-lg">05</span>
                        </div>
                        <h4 class="text-lg font-semibold text-white tracking-tight">Deployment & Support</h4>
                        <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                            Zero-downtime production deployment, stakeholder enablement, real-time APM telemetry, and dedicated ongoing SLA engineering.
                        </p>
                    </div>

                </div>

            </div>
        </section>

        <!-- =========================================================================
             SECTION 05: AI-NATIVE MODEL — EXPERTS OR AI SYSTEMS? BOTH.
             (Deep Emerald Dark Green Theme matching reference screenshot)
             ========================================================================= -->
        <section class="w-full bg-[#021d17] text-white py-24 md:py-36 px-6 md:px-12 border-t border-b border-white/10 relative overflow-hidden">
            <!-- Subtle Radial Ambience in deep green & neon glow -->
            <div class="absolute -top-32 -left-32 w-[600px] h-[600px] bg-[#ccf799]/10 rounded-full blur-[150px] pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 w-[600px] h-[600px] bg-emerald-900/30 rounded-full blur-[160px] pointer-events-none"></div>

            <div class="max-w-7xl mx-auto relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-start">
                    
                    <!-- Left Column: Bold Editorial Pitch & Proof Numbers -->
                    <div class="lg:col-span-5 space-y-8 flex flex-col justify-between">
                        <div class="space-y-6">
                            <span class="text-[11px] font-bold tracking-[0.25em] uppercase text-[#ccf799] block">
                                AI-NATIVE CREATIVE
                            </span>

                            <h2 class="text-4xl sm:text-5xl md:text-6xl font-normal tracking-tight text-white leading-[1.05]">
                                Creative experts or AI systems? <span class="font-serif italic text-[#ccf799]">Both</span>
                            </h2>

                            <p class="text-sm sm:text-base md:text-lg text-emerald-100/80 font-light leading-relaxed">
                                Square One's creative model is AI-native: AI is built into how our experts work from day one, at every step, not added as a feature on top. And the numbers speak for themselves.
                            </p>

                            <div class="pt-2">
                                <button class="open-demo-trigger inline-flex items-center px-8 py-4 rounded-full bg-[#ccf799] text-black font-extrabold text-sm sm:text-base hover:bg-[#bfe68a] transition-all shadow-xl hover:scale-[1.02]">
                                    Book a demo
                                </button>
                            </div>
                        </div>

                        <!-- Stats Row at bottom of left column -->
                        <div class="pt-10 border-t border-white/15 grid grid-cols-2 gap-8">
                            <div>
                                <span class="block text-4xl sm:text-5xl font-extrabold text-white tracking-tight">50%+</span>
                                <span class="text-xs sm:text-sm text-emerald-200/70 font-light mt-1 block">Faster time to market</span>
                            </div>
                            <div>
                                <span class="block text-4xl sm:text-5xl font-extrabold text-[#ccf799] tracking-tight">99%+</span>
                                <span class="text-xs sm:text-sm text-emerald-200/70 font-light mt-1 block">On-brand precision</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Step Pipeline (Numbered 1, 2, 3 with vertical connecting line) -->
                    <div class="lg:col-span-7 relative">
                        <div class="relative space-y-12">
                            
                            <!-- Vertical Connecting Track -->
                            <div class="absolute left-6 top-8 bottom-8 w-px bg-white/20 hidden sm:block"></div>

                            <!-- Step 1: AI Onboarding -->
                            <div class="flex items-start gap-6 sm:gap-8 relative group">
                                <div class="w-12 h-12 rounded-full border border-white/30 bg-[#021d17] text-white flex items-center justify-center font-normal text-lg shrink-0 relative z-10 group-hover:border-[#ccf799] group-hover:text-[#ccf799] transition-colors shadow-lg">
                                    1
                                </div>
                                <div class="space-y-2 pt-1 flex-1">
                                    <h3 class="text-xl sm:text-2xl font-semibold tracking-tight text-white">AI onboarding</h3>
                                    <p class="text-xs sm:text-sm text-emerald-100/80 font-light leading-relaxed">
                                        Your brand guidelines, past briefs and creative history are structured into Brand Brain before your first brief is written. Enterprise teams never start from scratch.
                                    </p>
                                </div>
                            </div>

                            <!-- Step 2: AI Briefing (powered by Brand Brain) -->
                            <div class="flex items-start gap-6 sm:gap-8 relative group">
                                <div class="w-12 h-12 rounded-full border border-white/30 bg-[#021d17] text-white flex items-center justify-center font-normal text-lg shrink-0 relative z-10 group-hover:border-[#ccf799] group-hover:text-[#ccf799] transition-colors shadow-lg">
                                    2
                                </div>
                                <div class="space-y-2 pt-1 flex-1">
                                    <h3 class="text-xl sm:text-2xl font-semibold tracking-tight text-white">AI briefing (powered by Brand Brain)</h3>
                                    <p class="text-xs sm:text-sm text-emerald-100/80 font-light leading-relaxed">
                                        Brand Brain transforms rough requests into structured, on-brand briefs. Fewer alignment rounds before production begins.
                                    </p>
                                </div>
                            </div>

                            <!-- Step 3: Production -->
                            <div class="flex items-start gap-6 sm:gap-8 relative group">
                                <div class="w-12 h-12 rounded-full border border-white/30 bg-[#021d17] text-white flex items-center justify-center font-normal text-lg shrink-0 relative z-10 group-hover:border-[#ccf799] group-hover:text-[#ccf799] transition-colors shadow-lg">
                                    3
                                </div>
                                <div class="space-y-2 pt-1 flex-1">
                                    <h3 class="text-xl sm:text-2xl font-semibold tracking-tight text-white">Production</h3>
                                    <p class="text-xs sm:text-sm text-emerald-100/80 font-light leading-relaxed">
                                        AI systems handle asset scaling, variant generation and repeatable tasks across formats, markets and channels. AI-native experts lead strategy, ideas and craft.
                                    </p>
                                </div>
                            </div>

                            <!-- Step 4: Quality Review & Brand Guardrails -->
                            <div class="flex items-start gap-6 sm:gap-8 relative group">
                                <div class="w-12 h-12 rounded-full border border-white/30 bg-[#021d17] text-white flex items-center justify-center font-normal text-lg shrink-0 relative z-10 group-hover:border-[#ccf799] group-hover:text-[#ccf799] transition-colors shadow-lg">
                                    4
                                </div>
                                <div class="space-y-2 pt-1 flex-1">
                                    <h3 class="text-xl sm:text-2xl font-semibold tracking-tight text-white">Quality Review &amp; Brand Guardrails</h3>
                                    <p class="text-xs sm:text-sm text-emerald-100/80 font-light leading-relaxed">
                                        Every single deliverable is audited against automated typography, color palette, and licensing guardrails before final delivery to leadership.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- =========================================================================
             SECTION 06: ENTERPRISE ADVANTAGES (Editorial 6-Point Grid)
             ========================================================================= -->
        <section class="w-full bg-[#0d0d0d] py-24 md:py-36 px-6 md:px-12 border-t border-white/5 relative">
            <div class="max-w-7xl mx-auto space-y-16">
                
                <div class="text-center max-w-3xl mx-auto space-y-3">
                    <span class="text-[10px] md:text-xs font-bold tracking-[0.25em] uppercase text-[#ccf799] block">
                        THE ENTERPRISE ADVANTAGE
                    </span>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-normal tracking-tight text-white leading-tight">
                        Why forward-thinking enterprises <span class="font-serif italic text-zinc-300">partner with Square One.</span>
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    
                    <div class="p-8 rounded-3xl enterprise-glass-card space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white tracking-tight">Scalable Architecture</h3>
                        <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                            Infrastructure engineered to smoothly absorb viral spikes and enterprise data volume without refactoring or performance degradation.
                        </p>
                    </div>

                    <div class="p-8 rounded-3xl enterprise-glass-card space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-[#ccf799]">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white tracking-tight">Custom-Built Solutions</h3>
                        <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                            No rigid off-the-shelf templates. Every platform, service layer, and user flow is designed around your unique corporate identity and operational nuances.
                        </p>
                    </div>

                    <div class="p-8 rounded-3xl enterprise-glass-card space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white tracking-tight">Secure Integrations</h3>
                        <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                            Hardened API security protocols, token encryption, and continuous vulnerability reviews that safeguard mission-critical organizational data.
                        </p>
                    </div>

                    <div class="p-8 rounded-3xl enterprise-glass-card space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-[#ccf799]">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white tracking-tight">Operational Efficiency</h3>
                        <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                            Transform cost centers into high-velocity engines. Reduce repetitive engineering overhead and accelerate time-to-market across business units.
                        </p>
                    </div>

                    <div class="p-8 rounded-3xl enterprise-glass-card space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 100-6 3 3 0 000 6z"/></svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white tracking-tight">Centralized Automation</h3>
                        <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                            Manage creative production, content pipelines, software releases, and customer communications through a single harmonized control plane.
                        </p>
                    </div>

                    <div class="p-8 rounded-3xl enterprise-glass-card space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-[#ccf799]">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white tracking-tight">Long-Term Technical Support</h3>
                        <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                            We don't disappear after deployment. You receive dedicated senior engineers, guaranteed SLA response windows, and strategic evolution roadmaps.
                        </p>
                    </div>

                </div>

            </div>
        </section>

        <!-- =========================================================================
             SECTION 07: WHY CHOOSE OUR SOFTWARE HOUSE? (Clear Comparison Matrix)
             ========================================================================= -->
        <section class="w-full bg-black py-24 md:py-36 px-6 md:px-12 relative">
            <div class="max-w-6xl mx-auto space-y-16">
                
                <div class="text-center max-w-3xl mx-auto space-y-3">
                    <span class="text-[10px] md:text-xs font-bold tracking-[0.25em] uppercase text-neutral-400 block">
                        STRATEGIC PARTNERSHIP VS. COMMODITY VENDORS
                    </span>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-normal tracking-tight text-white leading-tight">
                        The difference between an outsourced vendor and a <span class="font-serif italic text-zinc-300">strategic partner.</span>
                    </h2>
                </div>

                <!-- Comparison Table Card -->
                <div class="rounded-3xl enterprise-glass-card overflow-hidden border border-white/10">
                    <div class="grid grid-cols-1 md:grid-cols-12 divide-y md:divide-y-0 md:divide-x divide-white/10">
                        
                        <!-- Left Column: Generic Agencies -->
                        <div class="md:col-span-5 p-8 md:p-12 space-y-6 bg-black/40">
                            <span class="text-xs font-bold uppercase tracking-widest text-neutral-500 block">Standard Agencies & Freelance Pools</span>
                            <div class="space-y-4">
                                <div class="flex items-start gap-3 text-neutral-400 text-xs sm:text-sm">
                                    <span class="text-rose-400 font-bold">✕</span>
                                    <span>Piecemeal deliverables without architectural continuity</span>
                                </div>
                                <div class="flex items-start gap-3 text-neutral-400 text-xs sm:text-sm">
                                    <span class="text-rose-400 font-bold">✕</span>
                                    <span>Junior staff assigned behind senior sales promises</span>
                                </div>
                                <div class="flex items-start gap-3 text-neutral-400 text-xs sm:text-sm">
                                    <span class="text-rose-400 font-bold">✕</span>
                                    <span>Superficial AI buzzwords with no real automation stack</span>
                                </div>
                                <div class="flex items-start gap-3 text-neutral-400 text-xs sm:text-sm">
                                    <span class="text-rose-400 font-bold">✕</span>
                                    <span>Scope-creep change orders for essential functionality</span>
                                </div>
                                <div class="flex items-start gap-3 text-neutral-400 text-xs sm:text-sm">
                                    <span class="text-rose-400 font-bold">✕</span>
                                    <span>Zero accountability once the final invoice is settled</span>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Square One Enterprise -->
                        <div class="md:col-span-7 p-8 md:p-12 space-y-6 bg-[#02231c]/50">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-widest text-[#ccf799] block">Square One Enterprise Model</span>
                                <span class="text-[10px] font-bold uppercase tracking-widest px-2.5 py-0.5 rounded-full bg-[#ccf799] text-black">Recommended</span>
                            </div>
                            <div class="space-y-4">
                                <div class="flex items-start gap-3 text-white text-xs sm:text-sm font-medium">
                                    <span class="text-[#ccf799] font-bold">✓</span>
                                    <span>Tailored engineering architected for longevity and corporate scalability</span>
                                </div>
                                <div class="flex items-start gap-3 text-white text-xs sm:text-sm font-medium">
                                    <span class="text-[#ccf799] font-bold">✓</span>
                                    <span>Dedicated forward-deployed engineers embedded in your workflow</span>
                                </div>
                                <div class="flex items-start gap-3 text-white text-xs sm:text-sm font-medium">
                                    <span class="text-[#ccf799] font-bold">✓</span>
                                    <span>Integrated custom AI capabilities trained on your company's data</span>
                                </div>
                                <div class="flex items-start gap-3 text-white text-xs sm:text-sm font-medium">
                                    <span class="text-[#ccf799] font-bold">✓</span>
                                    <span>Transparent sprint progress with continuous live staging environments</span>
                                </div>
                                <div class="flex items-start gap-3 text-white text-xs sm:text-sm font-medium">
                                    <span class="text-[#ccf799] font-bold">✓</span>
                                    <span>Long-term strategic partnership, proactive maintenance, and dedicated SLA</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </section>

        <!-- =========================================================================
             SECTION 08: CLIENT FEEDBACKS & REVIEWS (Continuous Smooth Carousel on Black)
             ========================================================================= -->
        <section class="w-full bg-[#070707] py-24 md:py-36 border-t border-white/5 relative overflow-hidden">
            <!-- Background Radial Glow -->
            <div class="absolute top-1/2 left-1/4 -translate-y-1/2 w-[550px] h-[550px] bg-[#ccf799]/5 rounded-full blur-[140px] pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-6 md:px-12 space-y-4 relative z-10 text-center">
                <span class="text-[10px] md:text-xs font-bold tracking-[0.25em] uppercase text-neutral-400 block">
                    DON'T JUST TAKE IT FROM US
                </span>
                <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-normal tracking-tight text-white leading-tight">
                    Creative wins, <span class="font-serif italic text-zinc-300">told by our customers.</span>
                </h2>
                <p class="text-sm md:text-base text-neutral-400 font-light leading-relaxed max-w-xl mx-auto">
                    See how enterprise directors, CTOs, and marketing leads transform their creative workflows, AI pipelines, and digital products with Square One.
                </p>
            </div>

            <!-- Row 1: Right-to-Left Continuous Marquee of Feedback Cards -->
            <div class="relative w-full overflow-hidden mt-16 py-4">
                <div class="absolute left-0 top-0 bottom-0 w-16 md:w-32 bg-gradient-to-r from-[#070707] via-[#070707]/80 to-transparent z-20 pointer-events-none"></div>
                <div class="absolute right-0 top-0 bottom-0 w-16 md:w-32 bg-gradient-to-l from-[#070707] via-[#070707]/80 to-transparent z-20 pointer-events-none"></div>

                <div class="cards-slider-right gap-6 px-6">
                    
                    <!-- Review Card 1: Nick Taylor -->
                    <div class="w-[360px] sm:w-[420px] p-8 sm:p-9 rounded-3xl enterprise-glass-card flex flex-col justify-between space-y-6 shrink-0 group">
                        <div class="space-y-5">
                            <div class="flex items-center gap-3.5">
                                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=200&auto=format&fit=crop" 
                                     alt="Nick Taylor" 
                                     class="w-12 h-12 rounded-full object-cover border border-white/20 shrink-0">
                                <div>
                                    <h4 class="text-base font-semibold text-white tracking-tight">Nick Taylor</h4>
                                    <p class="text-[11px] text-neutral-400 font-medium">Lead AI Solutions Architect, Quantum Flow</p>
                                </div>
                            </div>
                            <p class="text-xs sm:text-sm text-neutral-300 font-light leading-relaxed">
                                "Look no further, they're AMAZING. Square One is a complete game changer. Not only super talented engineers and designers, but they take the headache out of recurring technical and AI needs. A+++"
                            </p>
                        </div>
                        <div class="pt-6 border-t border-white/10 flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-zinc-400">QUANTUM FLOW</span>
                            <div class="flex text-[#ccf799] text-xs">★★★★★</div>
                        </div>
                    </div>

                    <!-- Review Card 2: Marc Vitulli -->
                    <div class="w-[360px] sm:w-[420px] p-8 sm:p-9 rounded-3xl enterprise-glass-card flex flex-col justify-between space-y-6 shrink-0 group">
                        <div class="space-y-5">
                            <div class="flex items-center gap-3.5">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=200&auto=format&fit=crop" 
                                     alt="Marc Vitulli" 
                                     class="w-12 h-12 rounded-full object-cover border border-white/20 shrink-0">
                                <div>
                                    <h4 class="text-base font-semibold text-white tracking-tight">Marc Vitulli</h4>
                                    <p class="text-[11px] text-neutral-400 font-medium">VP Marketing, S&amp;S Activewear</p>
                                </div>
                            </div>
                            <p class="text-xs sm:text-sm text-neutral-300 font-light leading-relaxed">
                                "Thanks to Square One, we've really elevated our enterprise presence. We transformed our operations by acting as a dedicated innovation lab for our brands, streamlining that into high-converting digital campaigns."
                            </p>
                        </div>
                        <div class="pt-6 border-t border-white/10 flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-zinc-400">S&amp;S ACTIVEWEAR</span>
                            <div class="flex text-[#ccf799] text-xs">★★★★★</div>
                        </div>
                    </div>

                    <!-- Review Card 3: Jake Achterhoff -->
                    <div class="w-[360px] sm:w-[420px] p-8 sm:p-9 rounded-3xl enterprise-glass-card flex flex-col justify-between space-y-6 shrink-0 group">
                        <div class="space-y-5">
                            <div class="flex items-center gap-3.5">
                                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=200&auto=format&fit=crop" 
                                     alt="Jake Achterhoff" 
                                     class="w-12 h-12 rounded-full object-cover border border-white/20 shrink-0">
                                <div>
                                    <h4 class="text-base font-semibold text-white tracking-tight">Jake Achterhoff</h4>
                                    <p class="text-[11px] text-neutral-400 font-medium">Executive Director, Acremade</p>
                                </div>
                            </div>
                            <p class="text-xs sm:text-sm text-neutral-300 font-light leading-relaxed">
                                "We're deploying Square One for high-leverage initiatives. My objective is to, with focused resources, deploy Square One at strategic systems that deliver immediate scaled outcomes."
                            </p>
                        </div>
                        <div class="pt-6 border-t border-white/10 flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-zinc-400">ACREMADE</span>
                            <div class="flex text-[#ccf799] text-xs">★★★★★</div>
                        </div>
                    </div>

                    <!-- Review Card 4: Bill Bonnefil -->
                    <div class="w-[360px] sm:w-[420px] p-8 sm:p-9 rounded-3xl enterprise-glass-card flex flex-col justify-between space-y-6 shrink-0 group">
                        <div class="space-y-5">
                            <div class="flex items-center gap-3.5">
                                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=200&auto=format&fit=crop" 
                                     alt="Bill Bonnefil" 
                                     class="w-12 h-12 rounded-full object-cover border border-white/20 shrink-0">
                                <div>
                                    <h4 class="text-base font-semibold text-white tracking-tight">Bill Bonnefil</h4>
                                    <p class="text-[11px] text-neutral-400 font-medium">Creative Director, Marqeta</p>
                                </div>
                            </div>
                            <p class="text-xs sm:text-sm text-neutral-300 font-light leading-relaxed">
                                "Thank you Square One for your amazing work. You were incredible partners in executing high visibility product launches. You have proven to be the perfect agile addition to our core leadership team."
                            </p>
                        </div>
                        <div class="pt-6 border-t border-white/10 flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-zinc-400">MARQETA</span>
                            <div class="flex text-[#ccf799] text-xs">★★★★★</div>
                        </div>
                    </div>

                    <!-- Review Card 5: Thierry Meulenbroek -->
                    <div class="w-[360px] sm:w-[420px] p-8 sm:p-9 rounded-3xl enterprise-glass-card flex flex-col justify-between space-y-6 shrink-0 group">
                        <div class="space-y-5">
                            <div class="flex items-center gap-3.5">
                                <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=200&auto=format&fit=crop" 
                                     alt="Thierry Meulenbroek" 
                                     class="w-12 h-12 rounded-full object-cover border border-white/20 shrink-0">
                                <div>
                                    <h4 class="text-base font-semibold text-white tracking-tight">Thierry Meulenbroek</h4>
                                    <p class="text-[11px] text-neutral-400 font-medium">Global Group Head, Novartis</p>
                                </div>
                            </div>
                            <p class="text-xs sm:text-sm text-neutral-300 font-light leading-relaxed">
                                "Super creative team, uncompromisingly customer-centric. I love working with Square One, and can genuinely recommend their subscription model for creative branding, AI automation, and web architecture."
                            </p>
                        </div>
                        <div class="pt-6 border-t border-white/10 flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-zinc-400">NOVARTIS</span>
                            <div class="flex text-[#ccf799] text-xs">★★★★★</div>
                        </div>
                    </div>

                    <!-- Review Card 6: Rachael Rodriguez -->
                    <div class="w-[360px] sm:w-[420px] p-8 sm:p-9 rounded-3xl enterprise-glass-card flex flex-col justify-between space-y-6 shrink-0 group">
                        <div class="space-y-5">
                            <div class="flex items-center gap-3.5">
                                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=200&auto=format&fit=crop" 
                                     alt="Rachael Rodriguez" 
                                     class="w-12 h-12 rounded-full object-cover border border-white/20 shrink-0">
                                <div>
                                    <h4 class="text-base font-semibold text-white tracking-tight">Rachael Rodriguez</h4>
                                    <p class="text-[11px] text-neutral-400 font-medium">VP of Marketing, AEI Consultants</p>
                                </div>
                            </div>
                            <p class="text-xs sm:text-sm text-neutral-300 font-light leading-relaxed">
                                "Getting to collaborate with Square One's forward-deployed engineers was phenomenal. We had an automatic rapport. Their delivery velocity and technical execution ease all pressure from our internal team."
                            </p>
                        </div>
                        <div class="pt-6 border-t border-white/10 flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-zinc-400">AEI CONSULTANTS</span>
                            <div class="flex text-[#ccf799] text-xs">★★★★★</div>
                        </div>
                    </div>

                    <!-- DUPLICATE SET FOR SEAMLESS LOOP -->
                    <!-- Duplicate 1 -->
                    <div class="w-[360px] sm:w-[420px] p-8 sm:p-9 rounded-3xl enterprise-glass-card flex flex-col justify-between space-y-6 shrink-0 group">
                        <div class="space-y-5">
                            <div class="flex items-center gap-3.5">
                                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=200&auto=format&fit=crop" 
                                     alt="Nick Taylor" 
                                     class="w-12 h-12 rounded-full object-cover border border-white/20 shrink-0">
                                <div>
                                    <h4 class="text-base font-semibold text-white tracking-tight">Nick Taylor</h4>
                                    <p class="text-[11px] text-neutral-400 font-medium">Lead AI Solutions Architect, Quantum Flow</p>
                                </div>
                            </div>
                            <p class="text-xs sm:text-sm text-neutral-300 font-light leading-relaxed">
                                "Look no further, they're AMAZING. Square One is a complete game changer. Not only super talented engineers and designers, but they take the headache out of recurring technical and AI needs. A+++"
                            </p>
                        </div>
                        <div class="pt-6 border-t border-white/10 flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-zinc-400">QUANTUM FLOW</span>
                            <div class="flex text-[#ccf799] text-xs">★★★★★</div>
                        </div>
                    </div>

                    <!-- Duplicate 2 -->
                    <div class="w-[360px] sm:w-[420px] p-8 sm:p-9 rounded-3xl enterprise-glass-card flex flex-col justify-between space-y-6 shrink-0 group">
                        <div class="space-y-5">
                            <div class="flex items-center gap-3.5">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=200&auto=format&fit=crop" 
                                     alt="Marc Vitulli" 
                                     class="w-12 h-12 rounded-full object-cover border border-white/20 shrink-0">
                                <div>
                                    <h4 class="text-base font-semibold text-white tracking-tight">Marc Vitulli</h4>
                                    <p class="text-[11px] text-neutral-400 font-medium">VP Marketing, S&amp;S Activewear</p>
                                </div>
                            </div>
                            <p class="text-xs sm:text-sm text-neutral-300 font-light leading-relaxed">
                                "Thanks to Square One, we've really elevated our enterprise presence. We transformed our operations by acting as a dedicated innovation lab for our brands, streamlining that into high-converting digital campaigns."
                            </p>
                        </div>
                        <div class="pt-6 border-t border-white/10 flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-zinc-400">S&amp;S ACTIVEWEAR</span>
                            <div class="flex text-[#ccf799] text-xs">★★★★★</div>
                        </div>
                    </div>

                    <!-- Duplicate 3 -->
                    <div class="w-[360px] sm:w-[420px] p-8 sm:p-9 rounded-3xl enterprise-glass-card flex flex-col justify-between space-y-6 shrink-0 group">
                        <div class="space-y-5">
                            <div class="flex items-center gap-3.5">
                                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=200&auto=format&fit=crop" 
                                     alt="Jake Achterhoff" 
                                     class="w-12 h-12 rounded-full object-cover border border-white/20 shrink-0">
                                <div>
                                    <h4 class="text-base font-semibold text-white tracking-tight">Jake Achterhoff</h4>
                                    <p class="text-[11px] text-neutral-400 font-medium">Executive Director, Acremade</p>
                                </div>
                            </div>
                            <p class="text-xs sm:text-sm text-neutral-300 font-light leading-relaxed">
                                "We're deploying Square One for high-leverage initiatives. My objective is to, with focused resources, deploy Square One at strategic systems that deliver immediate scaled outcomes."
                            </p>
                        </div>
                        <div class="pt-6 border-t border-white/10 flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-zinc-400">ACREMADE</span>
                            <div class="flex text-[#ccf799] text-xs">★★★★★</div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- =========================================================================
             SECTION 09: SECURITY & RELIABILITY
             ========================================================================= -->
        <section class="w-full bg-[#0d0d0d] py-24 md:py-36 px-6 md:px-12 border-t border-white/5 relative">
            <div class="max-w-7xl mx-auto space-y-16">
                
                <div class="text-center max-w-3xl mx-auto space-y-3">
                    <span class="text-[10px] md:text-xs font-bold tracking-[0.25em] uppercase text-neutral-400 block">
                        TRUST & GOVERNANCE
                    </span>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-normal tracking-tight text-white leading-tight">
                        Enterprise security embedded <span class="font-serif italic text-zinc-300">at every layer.</span>
                    </h2>
                    <p class="text-sm md:text-base text-neutral-400 font-light leading-relaxed">
                        We build software that conforms to modern corporate IT security guidelines, ensuring data integrity, strict access control, and defensible architectural posture.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    
                    <div class="p-7 rounded-2xl enterprise-glass-card space-y-3">
                        <div class="w-9 h-9 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-white text-sm font-bold">
                            01
                        </div>
                        <h4 class="text-base font-semibold text-white">Application Hardening</h4>
                        <p class="text-xs text-neutral-400 font-light leading-relaxed">
                            Strict protection against OWASP Top 10 vulnerabilities, automated SQL injection prevention, and enforced CSRF defenses.
                        </p>
                    </div>

                    <div class="p-7 rounded-2xl enterprise-glass-card space-y-3">
                        <div class="w-9 h-9 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-[#ccf799] text-sm font-bold">
                            02
                        </div>
                        <h4 class="text-base font-semibold text-white">Data Protection</h4>
                        <p class="text-xs text-neutral-400 font-light leading-relaxed">
                            End-to-end encryption for sensitive data in transit (TLS 1.3) and at rest (AES-256) across all storage databases and backups.
                        </p>
                    </div>

                    <div class="p-7 rounded-2xl enterprise-glass-card space-y-3">
                        <div class="w-9 h-9 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-white text-sm font-bold">
                            03
                        </div>
                        <h4 class="text-base font-semibold text-white">RBAC & Zero Trust</h4>
                        <p class="text-xs text-neutral-400 font-light leading-relaxed">
                            Granular role-based permissions, automated session invalidation, and strict API token rotation policies.
                        </p>
                    </div>

                    <div class="p-7 rounded-2xl enterprise-glass-card space-y-3">
                        <div class="w-9 h-9 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-[#ccf799] text-sm font-bold">
                            04
                        </div>
                        <h4 class="text-base font-semibold text-white">Isolated Staging</h4>
                        <p class="text-xs text-neutral-400 font-light leading-relaxed">
                            Multi-environment pipelines isolating local testing, review staging, and hardened production instances.
                        </p>
                    </div>

                </div>

            </div>
        </section>

        <!-- =========================================================================
             SECTION 10: FINAL ENTERPRISE CTA
             ========================================================================= -->
        <section class="w-full bg-zinc-950 text-white py-24 md:py-36 px-6 md:px-12 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-black via-zinc-950 to-black"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-emerald-500/10 rounded-full blur-[140px] pointer-events-none"></div>

            <div class="max-w-4xl mx-auto text-center space-y-8 relative z-10">
                <span class="text-[11px] md:text-xs font-bold tracking-[0.25em] uppercase text-[#ccf799] block">
                    LET'S ACCELERATE YOUR ROADMAP
                </span>

                <h2 class="text-4xl sm:text-6xl md:text-7xl font-extrabold tracking-tight text-white leading-[1.05]">
                    Ready to build <br>
                    <span class="font-serif italic font-normal text-zinc-300">what’s next?</span>
                </h2>

                <p class="text-neutral-300 text-base sm:text-lg md:text-xl font-light leading-relaxed max-w-2xl mx-auto">
                    Let’s explore how intelligent technology, custom software, and automation can help your organization move forward.
                </p>

                <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                    <button class="open-demo-trigger w-full sm:w-auto px-10 py-5 rounded-full bg-white text-black font-extrabold text-sm sm:text-base hover:bg-neutral-200 transition-all duration-300 shadow-2xl hover:scale-[1.03]">
                        Book Your Enterprise Consultation →
                    </button>
                    <a href="{{ route('contact') }}" class="w-full sm:w-auto px-8 py-5 rounded-full bg-white/5 border border-white/15 text-white font-medium text-sm sm:text-base hover:bg-white/10 hover:border-white/30 transition-all duration-300">
                        Contact Direct Channels
                    </a>
                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER (Exact same shared footer as all website pages) -->
    <footer class="w-full bg-[#0a0a0a] text-white border-t border-zinc-900 pt-16 pb-12 px-6 md:px-12">
        <div class="max-w-7xl mx-auto space-y-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">
                <div class="col-span-1 md:col-span-2 lg:col-span-4 space-y-4">
                    <div class="flex items-center space-x-2">
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-white"></span>
                        <span class="navbar_heading font-bold text-lg md:text-xl tracking-tight text-white">Square One</span>
                    </div>
                    <p class="text-xs md:text-sm text-zinc-400 leading-relaxed max-w-sm">
                        The modern creative subscription model engineered for fast-growing enterprises, product teams, and high-velocity marketing pipelines.
                    </p>
                    <div class="pt-3 flex items-center gap-3">
                        <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-9 h-9 rounded-full overflow-hidden flex items-center justify-center hover:scale-110 shadow-md hover:shadow-lg transition-transform duration-300">
                            <img src="{{ asset('assets/img/social/facebook.svg') }}" alt="Facebook" class="w-full h-full object-cover">
                        </a>
                        <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-9 h-9 rounded-full overflow-hidden flex items-center justify-center hover:scale-110 shadow-md hover:shadow-lg transition-transform duration-300">
                            <img src="{{ asset('assets/img/social/instagram.svg') }}" alt="Instagram" class="w-full h-full object-cover">
                        </a>
                        <a href="https://t.me" target="_blank" rel="noopener noreferrer" aria-label="Telegram" class="w-9 h-9 rounded-full overflow-hidden flex items-center justify-center hover:scale-110 shadow-md hover:shadow-lg transition-transform duration-300">
                            <img src="{{ asset('assets/img/social/telegram.svg') }}" alt="Telegram" class="w-full h-full object-cover">
                        </a>
                    </div>
                </div>

                <div class="col-span-1 md:col-span-2 lg:col-span-2 space-y-4">
                    <h4 class="text-xs font-semibold tracking-wider text-zinc-500 uppercase">Platform</h4>
                    <ul class="space-y-2.5 text-xs md:text-sm text-zinc-400">
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Capabilities</a></li>
                        <li><a href="{{ route('ourwork') }}" class="hover:text-white transition">How it Works</a></li>
                        <li><a href="{{ route('pricing') }}" class="hover:text-white transition">Pricing Models</a></li>
                        <li><a href="{{ route('enterprise') }}" class="hover:text-white transition">Enterprise</a></li>
                    </ul>
                </div>

                <div class="col-span-1 md:col-span-2 lg:col-span-2 space-y-4">
                    <h4 class="text-xs font-semibold tracking-wider text-zinc-500 uppercase">Solutions</h4>
                    <ul class="space-y-2.5 text-xs md:text-sm text-zinc-400">
                        <li><a href="{{ route('enterprise') }}" class="hover:text-white transition">Enterprise Scale</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Growth Marketing</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Product Design</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">For Agencies</a></li>
                    </ul>
                </div>

                <div class="col-span-1 md:col-span-2 lg:col-span-2 space-y-4">
                    <h4 class="text-xs font-semibold tracking-wider text-zinc-500 uppercase">Resources</h4>
                    <ul class="space-y-2.5 text-xs md:text-sm text-zinc-400">
                        <li><a href="{{ route('ourwork') }}" class="hover:text-white transition">Case Studies</a></li>
                        <li><a href="{{ route('whyus') }}" class="hover:text-white transition">Design Ops Guides</a></li>
                        <li><a href="{{ route('whyus') }}" class="hover:text-white transition">Journal & News</a></li>
                        <li><a href="{{ route('whyus') }}" class="hover:text-white transition">Careers</a></li>
                    </ul>
                </div>

                <div class="col-span-1 md:col-span-2 lg:col-span-2 space-y-4">
                    <h4 class="text-xs font-semibold tracking-wider text-zinc-500 uppercase">Support</h4>
                    <ul class="space-y-2.5 text-xs md:text-sm text-zinc-400">
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact Us</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Help Desk</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">System Status</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Security Vault</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 text-[11px] font-medium tracking-tight text-zinc-500">
                <div>&copy; 2026 Square One Technologies Inc. All rights reserved.</div>
                <div class="flex items-center flex-wrap gap-5">
                    <a href="#" class="hover:text-zinc-300 transition">Privacy Policy</a>
                    <a href="#" class="hover:text-zinc-300 transition">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- INTERACTIVE JAVASCRIPT -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Book Demo Modal triggers
            const openDemoTriggers = document.querySelectorAll(".open-demo-trigger");
            openDemoTriggers.forEach(trigger => {
                trigger.addEventListener("click", () => {
                    if (typeof window.openDemoModal === "function") {
                        window.openDemoModal();
                    }
                });
            });

            // Mobile menu toggle
            const openBtn = document.getElementById("menu-open-btn");
            const closeBtn = document.getElementById("menu-close-btn");
            const mobileMenu = document.getElementById("mobile-menu");

            if (openBtn && mobileMenu && closeBtn) {
                openBtn.addEventListener("click", () => {
                    mobileMenu.classList.remove("hidden");
                    mobileMenu.classList.add("flex");
                });
                closeBtn.addEventListener("click", () => {
                    mobileMenu.classList.add("hidden");
                    mobileMenu.classList.remove("flex");
                });
            }
        });
    </script>
</body>
</html>

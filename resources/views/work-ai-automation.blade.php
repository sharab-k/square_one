<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Receptionist — Conversational Voice Agent | Square One</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/index.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .navbar_heading { font-family: "Montserrat", sans-serif !important; }
        * { font-family: "Inter Tight", sans-serif; }
        :root {
            --bg-black: #000000;
            --text-white: #ffffff;
            --brand-green: #ccf799;
        }
        body { background-color: var(--bg-black); color: var(--text-white); }
        ::-webkit-scrollbar { display: none; }
        .glass-card {
            background: linear-gradient(180deg, rgba(20, 22, 28, 0.75) 0%, rgba(10, 11, 14, 0.9) 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
        }
        .glass-card:hover {
            border-color: rgba(204, 247, 153, 0.3);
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
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <nav class="flex flex-col space-y-7 text-3xl font-bold tracking-tight text-left my-auto w-full">
            <a href="{{ route('services') }}" class="mobile-nav-link text-neutral-200 hover:text-white transition duration-300 flex items-center justify-between group py-2 border-b border-neutral-900">
                <span>Services</span> <span class="text-2xl text-neutral-500 group-hover:text-white transition">→</span>
            </a>
            <a href="{{ route('ourwork') }}" class="mobile-nav-link text-white transition duration-300 flex items-center justify-between group py-2 border-b border-neutral-900 font-extrabold">
                <span class="flex items-center gap-2">Our work <span class="text-[10px] uppercase font-bold tracking-widest px-2 py-0.5 rounded-full bg-[#ccf799] text-black">Active</span></span>
                <span class="text-2xl text-white transition">→</span>
            </a>
            <a href="{{ route('whyus') }}" class="mobile-nav-link text-neutral-200 hover:text-white transition duration-300 flex items-center justify-between group py-2 border-b border-neutral-900">
                <span>Why us</span> <span class="text-2xl text-neutral-500 group-hover:text-white transition">→</span>
            </a>
            <a href="{{ route('pricing') }}" class="mobile-nav-link text-neutral-200 hover:text-white transition duration-300 flex items-center justify-between group py-2 border-b border-neutral-900">
                <span>Pricing</span> <span class="text-2xl text-neutral-500 group-hover:text-white transition">→</span>
            </a>
            <a href="{{ route('enterprise') }}" class="mobile-nav-link text-neutral-200 hover:text-white transition duration-300 flex items-center justify-between group py-2 border-b border-neutral-900">
                <span>Enterprise</span> <span class="text-2xl text-neutral-500 group-hover:text-white transition">→</span>
            </a>
        </nav>

        <div class="mobile-nav-footer w-full flex flex-col space-y-4 pt-6 border-t border-neutral-900">
            <button class="open-demo-trigger w-full bg-white text-black font-extrabold py-4 rounded-full text-center hover:bg-neutral-200 transition duration-300">
                Book a demo
            </button>
        </div>
    </div>

    <!-- MAIN NAVBAR -->
    <header class="w-full sticky top-0 z-50 px-6 md:px-12 py-6" style="background-color: var(--bg-black);">
        <div class="max-w-7xl mx-auto flex justify-between items-center w-full gap-4 relative">
            <div class="text-2xl font-extrabold tracking-tight text-white cursor-pointer shrink-0">
                <a href="{{ route('home') }}" class="navbar_heading">S Q U A R E  O N E</a> 
            </div>
            
            <nav class="hidden lg:flex items-center space-x-6 xl:space-x-8 text-sm font-medium text-neutral-400 whitespace-nowrap overflow-hidden">
                <a href="{{ route('services') }}" class="hover:text-white transition duration-200">Services</a>
                <a href="{{ route('ourwork') }}" class="text-white font-semibold transition duration-200 flex items-center gap-1.5">
                    <span>Our work</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#ccf799]"></span>
                </a>
                <a href="{{ route('whyus') }}" class="hover:text-white transition duration-200">Why us</a>
                <a href="{{ route('pricing') }}" class="hover:text-white transition duration-200">Pricing</a>
                <a href="{{ route('enterprise') }}" class="hover:text-white transition duration-200">Enterprise</a>
            </nav>

            <div class="hidden lg:flex items-center space-x-3 sm:space-x-4 shrink-0">
                <a href="{{ route('contact') }}" class="text-xs sm:text-sm font-medium text-white px-3 sm:px-4 py-2 hover:text-neutral-300 transition duration-200">Contact us</a>
                <button class="open-demo-trigger text-xs sm:text-sm font-extrabold text-black bg-white px-4 sm:px-5 py-2 sm:py-2.5 rounded-full hover:bg-neutral-200 transition duration-200">
                    Book a demo
                </button>
            </div>

            <div class="lg:hidden flex items-center">
                <button id="menu-open-btn" class="p-2 text-white hover:text-neutral-300 focus:outline-none" aria-label="Open Menu">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </div>
        </div>
    </header>

    <main class="w-full flex-1">

        <!-- ==================== HERO / TITLE BLOCK ==================== -->
        <section class="pt-12 md:pt-16 pb-12 px-6 md:px-12 border-b border-zinc-900 relative">
            <div class="max-w-6xl mx-auto space-y-8">
                <!-- Breadcrumbs -->
                <div class="flex items-center gap-2 text-xs font-mono text-zinc-400 uppercase tracking-widest">
                    <a href="{{ route('ourwork') }}" class="hover:text-white transition">Our Work</a>
                    <span>/</span>
                    <a href="{{ route('services.ai-automation') }}" class="hover:text-white transition">Voice AI</a>
                    <span>/</span>
                    <span class="text-[#ccf799]">AI Receptionist</span>
                </div>

                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                    <div class="space-y-4 max-w-3xl">
                        <div class="flex items-center gap-3">
                            <span class="text-[10px] font-bold tracking-widest uppercase bg-[#ccf799] text-black px-3 py-1 rounded-full">Voice AI Showcase</span>
                            <span class="text-[10px] font-mono tracking-widest uppercase text-zinc-300 bg-white/10 px-3 py-1 rounded-full border border-white/10">Conversational Phone Agent</span>
                        </div>
                        <h1 class="text-4xl sm:text-5xl md:text-6xl font-light tracking-tight text-white leading-tight">
                            AI Receptionist
                        </h1>
                        <p class="text-base sm:text-lg text-zinc-300 font-light leading-relaxed">
                            A next-generation conversational AI voice receptionist designed for modern businesses. Answers inbound calls instantly, engages in natural two-way conversation, qualifies prospects, books calendar appointments, and routes data seamlessly without human delay.
                        </p>
                    </div>

                    <div class="flex items-center gap-3 self-start lg:self-end">
                        <button class="open-demo-trigger px-7 py-3.5 rounded-full bg-white text-black font-extrabold text-xs uppercase tracking-wider hover:bg-neutral-200 transition shadow-lg">
                            Deploy AI Receptionist →
                        </button>
                    </div>
                </div>

                <!-- Meta Specs Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-6 border-t border-zinc-900 text-xs">
                    <div>
                        <div class="text-zinc-500 font-mono uppercase tracking-wider text-[10px]">CATEGORY</div>
                        <div class="text-white font-medium mt-1">Autonomous Voice Receptionist</div>
                    </div>
                    <div>
                        <div class="text-zinc-500 font-mono uppercase tracking-wider text-[10px]">SPEECH LATENCY</div>
                        <div class="text-[#ccf799] font-medium mt-1">&lt; 400ms Ultra-Low Latency</div>
                    </div>
                    <div>
                        <div class="text-zinc-500 font-mono uppercase tracking-wider text-[10px]">CAPABILITIES</div>
                        <div class="text-white font-medium mt-1">Intake, Qualification & Booking</div>
                    </div>
                    <div>
                        <div class="text-zinc-500 font-mono uppercase tracking-wider text-[10px]">AVAILABILITY</div>
                        <div class="text-white font-medium mt-1">24/7 Zero Missed Calls</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== ATTRACTIVE VISUAL REPRESENTATION ==================== -->
        <section class="py-14 px-6 md:px-12 bg-zinc-950/70 border-b border-zinc-900">
            <div class="max-w-6xl mx-auto space-y-6">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-mono uppercase tracking-widest text-[#ccf799]">INTERFACE & CALL FLOW ARCHITECTURE</span>
                    <span class="text-xs font-mono text-zinc-500">Live Voice Agent Preview</span>
                </div>

                <div class="rounded-3xl overflow-hidden border border-white/10 bg-black shadow-2xl relative group">
                    <img src="{{ asset('assets/img/AI AUTOMATION/ai-receptionist-preview.png') }}" 
                         alt="AI Receptionist Calling Interface" 
                         class="w-full h-auto object-cover group-hover:scale-[1.01] transition-transform duration-700">
                </div>
            </div>
        </section>

        <!-- ==================== DEDICATED ORIGINAL VIDEOS SECTION ==================== -->
        <section class="py-20 px-6 md:px-12 bg-black border-b border-zinc-900">
            <div class="max-w-6xl mx-auto space-y-12">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                    <div class="space-y-3 max-w-2xl">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#ccf799]/10 text-[#ccf799] border border-[#ccf799]/20 text-xs font-mono">
                            <span>ORIGINAL DEMONSTRATIONS</span>
                        </div>
                        <h2 class="text-3xl sm:text-4xl font-light tracking-tight text-white">
                            Watch AI Receptionist in Action
                        </h2>
                        <p class="text-sm text-zinc-400 font-light leading-relaxed">
                            Listen to actual recordings of our AI voice receptionist handling live dialogues, extracting caller intentions, and scheduling appointments naturally.
                        </p>
                    </div>
                    <div class="text-xs font-mono text-zinc-500">
                        2 Live Demonstration Recordings
                    </div>
                </div>

                <!-- Video Players Grid (Both Original Videos) -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                    <!-- Video 1: AI Voice Agent — Demo 01 -->
                    <div class="glass-card rounded-2xl overflow-hidden p-6 space-y-5 flex flex-col justify-between">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-mono tracking-widest uppercase px-2.5 py-1 rounded-full bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                    Demonstration 01
                                </span>
                                <span class="text-xs font-mono text-zinc-500">Inbound Qualification</span>
                            </div>
                            <h3 class="text-xl font-light text-white tracking-tight">
                                AI Voice Agent — Inbound Reception & Intake Demo
                            </h3>
                            <p class="text-xs sm:text-sm text-zinc-300 font-light leading-relaxed">
                                Live recording showcasing instant call pickup, natural conversational speech flow, prospect intent classification, and real-time response handling with zero lag.
                            </p>
                        </div>

                        <!-- Video Player 1 -->
                        <div class="rounded-xl overflow-hidden bg-black border border-white/10 aspect-video relative shadow-lg">
                            <video class="w-full h-full object-cover" controls preload="metadata">
                                <source src="{{ asset('assets/img/AI AUTOMATION/WhatsApp Video 2026-11-25 at 2.02.50 AM.mp4') }}" type="video/mp4">
                                Your browser does not support HTML5 video.
                            </video>
                        </div>

                        <div class="flex items-center justify-between text-xs text-zinc-400 pt-2 border-t border-white/5">
                            <span class="flex items-center gap-1.5 text-[#ccf799]">
                                <span class="w-2 h-2 rounded-full bg-[#ccf799] animate-pulse"></span>
                                <span>Original Video Recording</span>
                            </span>
                            <span class="font-mono text-zinc-500">Demo 01</span>
                        </div>
                    </div>

                    <!-- Video 2: AI Voice Agent — Demo 02 -->
                    <div class="glass-card rounded-2xl overflow-hidden p-6 space-y-5 flex flex-col justify-between">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-mono tracking-widest uppercase px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                    Demonstration 02
                                </span>
                                <span class="text-xs font-mono text-zinc-500">Calendar Booking Dialogue</span>
                            </div>
                            <h3 class="text-xl font-light text-white tracking-tight">
                                AI Voice Agent — Autonomous Consultation Scheduling
                            </h3>
                            <p class="text-xs sm:text-sm text-zinc-300 font-light leading-relaxed">
                                Demonstration of intelligent calendar coordination, date/time confirmation, polite conversational back-and-forth, and automated confirmation dispatch.
                            </p>
                        </div>

                        <!-- Video Player 2 -->
                        <div class="rounded-xl overflow-hidden bg-black border border-white/10 aspect-video relative shadow-lg">
                            <video class="w-full h-full object-cover" controls preload="metadata">
                                <source src="{{ asset('assets/img/AI AUTOMATION/WhatsApp Video 2026-11-25 at 2.02.53 AM.mp4') }}" type="video/mp4">
                                Your browser does not support HTML5 video.
                            </video>
                        </div>

                        <div class="flex items-center justify-between text-xs text-zinc-400 pt-2 border-t border-white/5">
                            <span class="flex items-center gap-1.5 text-[#ccf799]">
                                <span class="w-2 h-2 rounded-full bg-[#ccf799] animate-pulse"></span>
                                <span>Original Video Recording</span>
                            </span>
                            <span class="font-mono text-zinc-500">Demo 02</span>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ==================== NAVIGATION BACK TO WORK ==================== -->
        <section class="py-14 px-6 md:px-12 bg-zinc-950/80 border-b border-zinc-900">
            <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-6">
                <a href="{{ route('ourwork') }}" class="text-xs uppercase tracking-widest font-semibold text-zinc-400 hover:text-white transition flex items-center gap-2">
                    <span>←</span> <span>Back to Our Work</span>
                </a>
                <button class="open-demo-trigger px-8 py-3.5 rounded-full bg-white text-black font-extrabold text-xs uppercase tracking-wider hover:bg-neutral-200 transition">
                    Book a Live Voice Demo
                </button>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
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

                <div class="col-span-1 md:col-span-1 lg:col-span-2 space-y-3">
                    <div class="text-xs font-mono uppercase tracking-widest text-[#ccf799]">NAVIGATION</div>
                    <ul class="space-y-2 text-xs md:text-sm text-zinc-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Services</a></li>
                        <li><a href="{{ route('ourwork') }}" class="hover:text-white transition">Our work</a></li>
                        <li><a href="{{ route('whyus') }}" class="hover:text-white transition">Why us</a></li>
                        <li><a href="{{ route('pricing') }}" class="hover:text-white transition">Pricing</a></li>
                        <li><a href="{{ route('enterprise') }}" class="hover:text-white transition">Enterprise</a></li>
                    </ul>
                </div>

                <div class="col-span-1 md:col-span-1 lg:col-span-3 space-y-3">
                    <div class="text-xs font-mono uppercase tracking-widest text-[#ccf799]">SERVICES</div>
                    <ul class="space-y-2 text-xs md:text-sm text-zinc-400">
                        <li><a href="{{ route('services.ai-automation') }}" class="hover:text-white transition">AI Automation</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Product Design</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Full-Stack Development</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Brand Identity</a></li>
                    </ul>
                </div>

                <div class="col-span-1 md:col-span-2 lg:col-span-3 space-y-4">
                    <div class="text-xs font-mono uppercase tracking-widest text-[#ccf799]">GET STARTED</div>
                    <p class="text-xs text-zinc-400 leading-relaxed">
                        Ready to automate your operations and deploy high-performance AI agents?
                    </p>
                    <button class="open-demo-trigger w-full py-3.5 rounded-full bg-white text-black font-extrabold text-xs uppercase tracking-wider hover:bg-neutral-200 transition">
                        Book a demo
                    </button>
                </div>
            </div>

            <div class="pt-8 border-t border-zinc-900 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-zinc-500">
                <div>&copy; {{ date('Y') }} Square One. All rights reserved.</div>
                <div class="flex items-center gap-6">
                    <a href="{{ route('contact') }}" class="hover:text-white transition">Privacy Policy</a>
                    <a href="{{ route('contact') }}" class="hover:text-white transition">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Interactive script for modal and mobile menu -->
    <script>
        const mobileMenu = document.getElementById('mobile-menu');
        const menuOpenBtn = document.getElementById('menu-open-btn');
        const menuCloseBtn = document.getElementById('menu-close-btn');

        if (menuOpenBtn && mobileMenu) {
            menuOpenBtn.addEventListener('click', () => {
                mobileMenu.classList.remove('hidden');
                mobileMenu.classList.add('flex');
            });
        }
        if (menuCloseBtn && mobileMenu) {
            menuCloseBtn.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                mobileMenu.classList.remove('flex');
            });
        }
    </script>
</body>
</html>

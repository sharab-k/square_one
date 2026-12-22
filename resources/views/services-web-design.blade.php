<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebDesign & Dev — Square One</title>
    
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

        /* Glassmorphism Card Style */
        .glass-card {
            background: linear-gradient(180deg, rgba(24, 24, 27, 0.75) 0%, rgba(12, 12, 14, 0.85) 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .glass-card:hover {
            border-color: rgba(204, 247, 153, 0.35);
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.7);
        }

        .highlight-glow-card {
            background: linear-gradient(135deg, #02231c 0%, #032b24 50%, #011410 100%);
            border: 1px solid rgba(204, 247, 153, 0.25);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .highlight-glow-card:hover {
            border-color: rgba(204, 247, 153, 0.55);
            transform: translateY(-4px);
            box-shadow: 0 24px 45px -15px rgba(2, 35, 28, 0.85);
        }

        /* Custom Video Player Controls Glow */
        .video-glow-wrapper {
            position: relative;
        }
        .video-glow-wrapper::before {
            content: '';
            position: absolute;
            inset: -2px;
            background: linear-gradient(135deg, rgba(204, 247, 153, 0.35), rgba(255, 255, 255, 0.05), rgba(204, 247, 153, 0.2));
            border-radius: 1.25rem;
            z-index: 0;
            filter: blur(12px);
            opacity: 0.6;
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
            <a href="{{ route('services') }}" class="mobile-nav-link text-white transition duration-300 flex items-center justify-between group py-2 border-b border-neutral-900 font-extrabold">
                <span class="flex items-center gap-2">Services <span class="text-[10px] uppercase font-bold tracking-widest px-2 py-0.5 rounded-full bg-[#ccf799] text-black">Active</span></span>
                <span class="text-2xl text-white transition">→</span>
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

    <!-- MAIN NAVBAR (Exact same global navbar identity as all pages) -->
    <header class="w-full sticky top-0 z-50 px-6 md:px-12 py-6" style="background-color: var(--bg-black);">
        <div class="max-w-7xl mx-auto flex justify-between items-center w-full gap-4 relative">
            
            <div class="text-2xl font-extrabold tracking-tight text-white cursor-pointer shrink-0">
                <a href="{{ route('home') }}" class="navbar_heading">S Q U A R E  O N E</a> 
            </div>
            
            <nav class="hidden lg:flex items-center space-x-6 xl:space-x-8 text-sm font-medium text-neutral-400 whitespace-nowrap overflow-hidden">
                <a href="{{ route('services') }}" class="text-white font-semibold transition duration-200 flex items-center gap-1.5">
                    <span>Services</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#ccf799]"></span>
                </a>
                <a href="{{ route('ourwork') }}" class="hover:text-white transition duration-200">Our work</a>
                <a href="{{ route('whyus') }}" class="hover:text-white transition duration-200 flex items-center gap-1">Why us </a>
                <a href="{{ route('pricing') }}" class="hover:text-white transition duration-200">Pricing</a>
                <a href="{{ route('enterprise') }}" class="hover:text-white transition duration-200 flex items-center gap-2">
                    <span>Enterprise</span>
                </a>
            </nav>

            <div class="hidden lg:flex items-center space-x-3 sm:space-x-4 shrink-0">
                <a href="{{ route('contact') }}" class="text-xs sm:text-sm font-medium text-white px-3 sm:px-4 py-2 hover:text-neutral-300 transition duration-200">Contact us</a>
                <button class="open-demo-trigger text-xs sm:text-sm font-extrabold text-black bg-white px-4 sm:px-5 py-2 sm:py-2.5 rounded-full hover:bg-neutral-200 transition duration-200">
                    Book a demo
                </button>
            </div>

            <!-- Hamburger Button for Mobile -->
            <div class="lg:hidden flex items-center">
                <button id="menu-open-btn" class="p-2 text-white hover:text-neutral-300 focus:outline-none" aria-label="Open Menu">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </header>

        <main class="w-full flex-grow relative overflow-hidden bg-black text-white">
        <section class="relative pt-24 pb-16 px-6 md:px-12 border-b border-zinc-900 overflow-hidden">
            <div class="absolute inset-0 z-0 bg-[radial-gradient(ellipse_60%_50%_at_50%_0%,rgba(204,247,153,0.12),rgba(0,0,0,0))] pointer-events-none"></div>
            <div class="max-w-7xl mx-auto relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <a href="{{ route('services') }}" class="inline-flex items-center gap-2 text-xs font-mono text-zinc-400 hover:text-[#ccf799] transition-colors">
                        <span>← Back to All Services</span>
                    </a>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#ccf799]/10 border border-[#ccf799]/20 text-[#ccf799] text-xs font-mono block w-fit">
                        <span>01 // CORE INFRASTRUCTURE</span>
                    </div>
                    <h1 class="text-4xl sm:text-5xl md:text-6xl font-light tracking-tight text-white leading-tight">
                        WebDesign & <span class="italic font-serif text-[#ccf799]">Dev</span>
                    </h1>
                    <p class="text-sm sm:text-base text-zinc-400 font-light max-w-2xl leading-relaxed">
                        Custom websites built from scratch for speed, Google & AI search visibility, online booking, and owner dashboards.
                    </p>
                </div>
                <div class="lg:col-span-5">
                    <div class="relative rounded-3xl overflow-hidden border border-white/10 bg-zinc-950 p-2.5 shadow-[0_20px_60px_rgba(0,0,0,0.9)]">
                        <div class="relative rounded-2xl overflow-hidden aspect-[16/10]">
                            <img src="{{ asset('assets/img/projects/websites/framd-two.png') }}" alt="Custom WebDesign & Dev Showcase" class="w-full h-full object-cover object-top">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-[11px] font-mono">
                                <span class="px-2.5 py-1 rounded-full bg-black/70 backdrop-blur-md text-[#ccf799] border border-white/10">● 40+ Custom Builds Live</span>
                                <span class="text-zinc-300 bg-black/60 px-2.5 py-1 rounded-full">Zero Templates</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="py-16 px-6 md:px-12 bg-black">
            <div class="max-w-7xl mx-auto space-y-12">
                <!-- LOCAL BUSINESS & CUSTOM WEB BUILDS SHOWCASE -->
            <div id="custom-local-websites" class="mt-8 rounded-2xl bg-zinc-950/80 border border-white/10 p-6 md:p-8 space-y-10">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 border-b border-white/5 pb-6">
                    <div class="space-y-3 max-w-2xl">
                        <div class="inline-flex items-center gap-2 text-[10px] font-mono text-[#ccf799] uppercase tracking-widest">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#ccf799] animate-pulse"></span>
                            <span>40+ Custom Builds Live · Zero Templates</span>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-light text-white tracking-tight">
                            Custom Websites Built for <span class="italic font-serif text-zinc-400">Real Local Businesses</span>
                        </h3>
                        <p class="text-xs text-zinc-400 font-light leading-relaxed">
                            Every site is built from scratch for speed, Google & AI search visibility, online booking, and owner dashboards for jobs, calendars, and invoices.
                        </p>
                    </div>

                    <div class="flex items-center flex-wrap gap-2 text-xs font-semibold shrink-0">
                        <button type="button" class="web-filter-btn active bg-[#ccf799] text-black px-4 py-2 rounded-full transition-all duration-300" data-region="all">All (11)</button>
                        <button type="button" class="web-filter-btn bg-white/5 hover:bg-white/10 text-zinc-300 px-4 py-2 rounded-full border border-white/10 transition-all duration-300" data-region="florida">Florida (4)</button>
                        <button type="button" class="web-filter-btn bg-white/5 hover:bg-white/10 text-zinc-300 px-4 py-2 rounded-full border border-white/10 transition-all duration-300" data-region="pennsylvania">Pennsylvania (2)</button>
                        <button type="button" class="web-filter-btn bg-white/5 hover:bg-white/10 text-zinc-300 px-4 py-2 rounded-full border border-white/10 transition-all duration-300" data-region="ohio">Ohio (1)</button>
                        <button type="button" class="web-filter-btn bg-white/5 hover:bg-white/10 text-zinc-300 px-4 py-2 rounded-full border border-white/10 transition-all duration-300" data-region="arizona">Arizona (1)</button>
                        <button type="button" class="web-filter-btn bg-white/5 hover:bg-white/10 text-zinc-300 px-4 py-2 rounded-full border border-white/10 transition-all duration-300" data-region="online">Online & Studio (3)</button>
                    </div>
                </div>

                <!-- Capability Highlights Strip -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="p-4 rounded-xl bg-white/[0.02] border border-white/5 space-y-1">
                        <div class="text-xs font-semibold text-[#ccf799]">Online Booking</div>
                        <p class="text-[11px] text-zinc-400 font-light">Customers pick a time themselves without back-and-forth calls.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-white/[0.02] border border-white/5 space-y-1">
                        <div class="text-xs font-semibold text-[#ccf799]">Owner Dashboard</div>
                        <p class="text-[11px] text-zinc-400 font-light">Manage jobs, calendars, and invoices in one place.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-white/[0.02] border border-white/5 space-y-1">
                        <div class="text-xs font-semibold text-[#ccf799]">Google & AI Search</div>
                        <p class="text-[11px] text-zinc-400 font-light">Structured to show up on Google and AI search like ChatGPT.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-white/[0.02] border border-white/5 space-y-1">
                        <div class="text-xs font-semibold text-[#ccf799]">Lightning Fast Mobile</div>
                        <p class="text-[11px] text-zinc-400 font-light">Built for phones first where local customers search and book.</p>
                    </div>
                </div>

                <!-- Websites Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- 1. Breeze Thru Rescreen -->
                    <a href="https://breezethrurescreen.com" target="_blank" rel="noopener noreferrer" class="web-card group rounded-2xl overflow-hidden bg-zinc-950 border border-white/10 hover:border-[#ccf799]/50 transition-all duration-300 flex flex-col justify-between" data-region="florida">
                        <div class="aspect-[16/10] w-full overflow-hidden bg-zinc-900 relative">
                            <img src="{{ asset('assets/img/projects/websites/breezethrurescreen.png') }}" alt="Breeze Thru Rescreen" loading="lazy" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 left-3 text-[10px] font-mono uppercase tracking-wider px-2.5 py-1 rounded-full bg-black/70 backdrop-blur-md text-[#ccf799] border border-white/10">Florida</span>
                        </div>
                        <div class="p-5 space-y-2 flex-1 flex flex-col justify-between">
                            <div>
                                <h4 class="text-base font-medium text-white group-hover:text-[#ccf799] transition-colors">Breeze Thru Rescreen</h4>
                                <p class="text-xs text-zinc-400 font-light mt-1">Pool cage painting, full & partial rescreens, and lanai enclosures across Southwest Florida.</p>
                            </div>
                            <div class="pt-3 flex items-center justify-between text-xs text-zinc-400 border-t border-white/5">
                                <span class="font-mono text-[11px] truncate">breezethrurescreen.com</span>
                                <span class="text-[#ccf799] font-medium shrink-0 ml-2">Visit ↗</span>
                            </div>
                        </div>
                    </a>

                    <!-- 2. Palm & Pearl Cleaning -->
                    <a href="https://palmandpearlcleaning.com" target="_blank" rel="noopener noreferrer" class="web-card group rounded-2xl overflow-hidden bg-zinc-950 border border-white/10 hover:border-[#ccf799]/50 transition-all duration-300 flex flex-col justify-between" data-region="florida">
                        <div class="aspect-[16/10] w-full overflow-hidden bg-zinc-900 relative">
                            <img src="{{ asset('assets/img/projects/websites/palmandpearlcleaning.png') }}" alt="Palm & Pearl Cleaning" loading="lazy" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 left-3 text-[10px] font-mono uppercase tracking-wider px-2.5 py-1 rounded-full bg-black/70 backdrop-blur-md text-[#ccf799] border border-white/10">Cape Coral, FL</span>
                        </div>
                        <div class="p-5 space-y-2 flex-1 flex flex-col justify-between">
                            <div>
                                <h4 class="text-base font-medium text-white group-hover:text-[#ccf799] transition-colors">Palm & Pearl Cleaning</h4>
                                <p class="text-xs text-zinc-400 font-light mt-1">Residential, commercial, and post-construction cleaning services in Cape Coral & SWFL.</p>
                            </div>
                            <div class="pt-3 flex items-center justify-between text-xs text-zinc-400 border-t border-white/5">
                                <span class="font-mono text-[11px] truncate">palmandpearlcleaning.com</span>
                                <span class="text-[#ccf799] font-medium shrink-0 ml-2">Visit ↗</span>
                            </div>
                        </div>
                    </a>

                    <!-- 3. Shaun the Tile Guy -->
                    <a href="https://shaunthetileguy.com" target="_blank" rel="noopener noreferrer" class="web-card group rounded-2xl overflow-hidden bg-zinc-950 border border-white/10 hover:border-[#ccf799]/50 transition-all duration-300 flex flex-col justify-between" data-region="florida">
                        <div class="aspect-[16/10] w-full overflow-hidden bg-gradient-to-br from-zinc-900 via-zinc-950 to-black relative flex flex-col items-center justify-center p-6 text-center border-b border-white/5">
                            <span class="text-[10px] font-mono uppercase tracking-widest text-[#ccf799]/80 mb-2">Cape Coral, FL</span>
                            <div class="text-2xl font-serif italic text-white group-hover:text-[#ccf799] transition-colors">Shaun the Tile Guy</div>
                            <div class="text-[11px] text-zinc-400 mt-1">Union-Trained Tile Installation & Handyman</div>
                            <span class="absolute top-3 left-3 text-[10px] font-mono uppercase tracking-wider px-2.5 py-1 rounded-full bg-black/70 backdrop-blur-md text-[#ccf799] border border-white/10">Cape Coral, FL</span>
                        </div>
                        <div class="p-5 space-y-2 flex-1 flex flex-col justify-between">
                            <div>
                                <h4 class="text-base font-medium text-white group-hover:text-[#ccf799] transition-colors">Shaun the Tile Guy</h4>
                                <p class="text-xs text-zinc-400 font-light mt-1">Owner-run, union-trained tile installation and handyman services in Cape Coral, Florida.</p>
                            </div>
                            <div class="pt-3 flex items-center justify-between text-xs text-zinc-400 border-t border-white/5">
                                <span class="font-mono text-[11px] truncate">shaunthetileguy.com</span>
                                <span class="text-[#ccf799] font-medium shrink-0 ml-2">Visit ↗</span>
                            </div>
                        </div>
                    </a>

                    <!-- 4. Valor Detail Co -->
                    <a href="https://valordetailco.com" target="_blank" rel="noopener noreferrer" class="web-card group rounded-2xl overflow-hidden bg-zinc-950 border border-white/10 hover:border-[#ccf799]/50 transition-all duration-300 flex flex-col justify-between" data-region="florida">
                        <div class="aspect-[16/10] w-full overflow-hidden bg-zinc-900 relative">
                            <img src="{{ asset('assets/img/projects/websites/valordetailco.png') }}" alt="Valor Detail Co" loading="lazy" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 left-3 text-[10px] font-mono uppercase tracking-wider px-2.5 py-1 rounded-full bg-black/70 backdrop-blur-md text-[#ccf799] border border-white/10">Florida</span>
                        </div>
                        <div class="p-5 space-y-2 flex-1 flex flex-col justify-between">
                            <div>
                                <h4 class="text-base font-medium text-white group-hover:text-[#ccf799] transition-colors">Valor Detail Co.</h4>
                                <p class="text-xs text-zinc-400 font-light mt-1">Veteran-owned mobile detailing for cars, trucks, boats & aircraft across SWFL & South Florida.</p>
                            </div>
                            <div class="pt-3 flex items-center justify-between text-xs text-zinc-400 border-t border-white/5">
                                <span class="font-mono text-[11px] truncate">valordetailco.com</span>
                                <span class="text-[#ccf799] font-medium shrink-0 ml-2">Visit ↗</span>
                            </div>
                        </div>
                    </a>

                    <!-- 5. The Bark Wagon -->
                    <a href="https://the-bark-wagon.com" target="_blank" rel="noopener noreferrer" class="web-card group rounded-2xl overflow-hidden bg-zinc-950 border border-white/10 hover:border-[#ccf799]/50 transition-all duration-300 flex flex-col justify-between" data-region="pennsylvania">
                        <div class="aspect-[16/10] w-full overflow-hidden bg-zinc-900 relative">
                            <img src="{{ asset('assets/img/projects/websites/the-bark-wagon.png') }}" alt="The Bark Wagon" loading="lazy" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 left-3 text-[10px] font-mono uppercase tracking-wider px-2.5 py-1 rounded-full bg-black/70 backdrop-blur-md text-[#ccf799] border border-white/10">Pennsylvania</span>
                        </div>
                        <div class="p-5 space-y-2 flex-1 flex flex-col justify-between">
                            <div>
                                <h4 class="text-base font-medium text-white group-hover:text-[#ccf799] transition-colors">The Bark Wagon</h4>
                                <p class="text-xs text-zinc-400 font-light mt-1">Safe, quiet pet taxi and in-home pet sitting across Lebanon County, Pennsylvania.</p>
                            </div>
                            <div class="pt-3 flex items-center justify-between text-xs text-zinc-400 border-t border-white/5">
                                <span class="font-mono text-[11px] truncate">the-bark-wagon.com</span>
                                <span class="text-[#ccf799] font-medium shrink-0 ml-2">Visit ↗</span>
                            </div>
                        </div>
                    </a>

                    <!-- 6. Elevated Enterprise -->
                    <a href="https://elevated412.com" target="_blank" rel="noopener noreferrer" class="web-card group rounded-2xl overflow-hidden bg-zinc-950 border border-white/10 hover:border-[#ccf799]/50 transition-all duration-300 flex flex-col justify-between" data-region="pennsylvania">
                        <div class="aspect-[16/10] w-full overflow-hidden bg-zinc-900 relative">
                            <img src="{{ asset('assets/img/projects/websites/elevated412.png') }}" alt="Elevated Enterprise" loading="lazy" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 left-3 text-[10px] font-mono uppercase tracking-wider px-2.5 py-1 rounded-full bg-black/70 backdrop-blur-md text-[#ccf799] border border-white/10">Pittsburgh, PA</span>
                        </div>
                        <div class="p-5 space-y-2 flex-1 flex flex-col justify-between">
                            <div>
                                <h4 class="text-base font-medium text-white group-hover:text-[#ccf799] transition-colors">Elevated Enterprise</h4>
                                <p class="text-xs text-zinc-400 font-light mt-1">FAA Part 107 certified real estate & drone photography serving Pittsburgh, PA.</p>
                            </div>
                            <div class="pt-3 flex items-center justify-between text-xs text-zinc-400 border-t border-white/5">
                                <span class="font-mono text-[11px] truncate">elevated412.com</span>
                                <span class="text-[#ccf799] font-medium shrink-0 ml-2">Visit ↗</span>
                            </div>
                        </div>
                    </a>

                    <!-- 7. Viars Impact Painting -->
                    <a href="https://viars-impact-painting.vercel.app" target="_blank" rel="noopener noreferrer" class="web-card group rounded-2xl overflow-hidden bg-zinc-950 border border-white/10 hover:border-[#ccf799]/50 transition-all duration-300 flex flex-col justify-between" data-region="ohio">
                        <div class="aspect-[16/10] w-full overflow-hidden bg-zinc-900 relative">
                            <img src="{{ asset('assets/img/projects/websites/viars-impact-painting.png') }}" alt="Viars Impact Painting" loading="lazy" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 left-3 text-[10px] font-mono uppercase tracking-wider px-2.5 py-1 rounded-full bg-black/70 backdrop-blur-md text-[#ccf799] border border-white/10">Ohio</span>
                        </div>
                        <div class="p-5 space-y-2 flex-1 flex flex-col justify-between">
                            <div>
                                <h4 class="text-base font-medium text-white group-hover:text-[#ccf799] transition-colors">Viars Impact Painting</h4>
                                <p class="text-xs text-zinc-400 font-light mt-1">Residential & commercial painting and home repair in Richland County, Ohio.</p>
                            </div>
                            <div class="pt-3 flex items-center justify-between text-xs text-zinc-400 border-t border-white/5">
                                <span class="font-mono text-[11px] truncate">viars-impact-painting.vercel.app</span>
                                <span class="text-[#ccf799] font-medium shrink-0 ml-2">Visit ↗</span>
                            </div>
                        </div>
                    </a>

                    <!-- 8. Scorchos Pizza -->
                    <a href="https://scorchospizza.com" target="_blank" rel="noopener noreferrer" class="web-card group rounded-2xl overflow-hidden bg-zinc-950 border border-white/10 hover:border-[#ccf799]/50 transition-all duration-300 flex flex-col justify-between" data-region="arizona">
                        <div class="aspect-[16/10] w-full overflow-hidden bg-zinc-900 relative">
                            <img src="{{ asset('assets/img/projects/websites/scorchospizza.png') }}" alt="Scorchos Pizza" loading="lazy" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 left-3 text-[10px] font-mono uppercase tracking-wider px-2.5 py-1 rounded-full bg-black/70 backdrop-blur-md text-[#ccf799] border border-white/10">Arizona</span>
                        </div>
                        <div class="p-5 space-y-2 flex-1 flex flex-col justify-between">
                            <div>
                                <h4 class="text-base font-medium text-white group-hover:text-[#ccf799] transition-colors">Scorchos Pizza</h4>
                                <p class="text-xs text-zinc-400 font-light mt-1">Scratch-made, wood-fired pizza catering trailer across Yavapai County, Arizona.</p>
                            </div>
                            <div class="pt-3 flex items-center justify-between text-xs text-zinc-400 border-t border-white/5">
                                <span class="font-mono text-[11px] truncate">scorchospizza.com</span>
                                <span class="text-[#ccf799] font-medium shrink-0 ml-2">Visit ↗</span>
                            </div>
                        </div>
                    </a>

                    <!-- 9. Hey From Santa -->
                    <a href="https://heyfromsanta.com" target="_blank" rel="noopener noreferrer" class="web-card group rounded-2xl overflow-hidden bg-zinc-950 border border-white/10 hover:border-[#ccf799]/50 transition-all duration-300 flex flex-col justify-between" data-region="online">
                        <div class="aspect-[16/10] w-full overflow-hidden bg-zinc-900 relative">
                            <img src="{{ asset('assets/img/projects/websites/heyfromsanta.png') }}" alt="Hey From Santa" loading="lazy" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 left-3 text-[10px] font-mono uppercase tracking-wider px-2.5 py-1 rounded-full bg-black/70 backdrop-blur-md text-[#ccf799] border border-white/10">Online · Nationwide</span>
                        </div>
                        <div class="p-5 space-y-2 flex-1 flex flex-col justify-between">
                            <div>
                                <h4 class="text-base font-medium text-white group-hover:text-[#ccf799] transition-colors">Hey From Santa</h4>
                                <p class="text-xs text-zinc-400 font-light mt-1">Personalized holiday video messages and letters from the North Pole, delivered nationwide.</p>
                            </div>
                            <div class="pt-3 flex items-center justify-between text-xs text-zinc-400 border-t border-white/5">
                                <span class="font-mono text-[11px] truncate">heyfromsanta.com</span>
                                <span class="text-[#ccf799] font-medium shrink-0 ml-2">Visit ↗</span>
                            </div>
                        </div>
                    </a>

                    <!-- 10. FRAMD. -->
                    <a href="https://framd-two.vercel.app/" target="_blank" rel="noopener noreferrer" class="web-card group rounded-2xl overflow-hidden bg-zinc-950 border border-white/10 hover:border-[#ccf799]/50 transition-all duration-300 flex flex-col justify-between" data-region="online">
                        <div class="aspect-[16/10] w-full overflow-hidden bg-zinc-900 relative">
                            <img src="{{ asset('assets/img/projects/websites/framd-two.png') }}" alt="FRAMD AI Video Studio" loading="lazy" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 left-3 text-[10px] font-mono uppercase tracking-wider px-2.5 py-1 rounded-full bg-black/70 backdrop-blur-md text-[#ccf799] border border-white/10">AI Video Studio</span>
                        </div>
                        <div class="p-5 space-y-2 flex-1 flex flex-col justify-between">
                            <div>
                                <h4 class="text-base font-medium text-white group-hover:text-[#ccf799] transition-colors">FRAMD.</h4>
                                <p class="text-xs text-zinc-400 font-light mt-1">Full AI video production studio for short-form reels, long-form YouTube, and ad creative.</p>
                            </div>
                            <div class="pt-3 flex items-center justify-between text-xs text-zinc-400 border-t border-white/5">
                                <span class="font-mono text-[11px] truncate">framd-two.vercel.app</span>
                                <span class="text-[#ccf799] font-medium shrink-0 ml-2">Visit ↗</span>
                            </div>
                        </div>
                    </a>

                    <!-- 11. Digital Undrworld -->
                    <a href="https://digitalundrworld.com" target="_blank" rel="noopener noreferrer" class="web-card group rounded-2xl overflow-hidden bg-zinc-950 border border-white/10 hover:border-[#ccf799]/50 transition-all duration-300 flex flex-col justify-between" data-region="online">
                        <div class="aspect-[16/10] w-full overflow-hidden bg-gradient-to-br from-zinc-900 via-black to-zinc-950 relative flex flex-col items-center justify-center p-6 text-center border-b border-white/5">
                            <span class="text-[10px] font-mono uppercase tracking-widest text-[#ccf799]/80 mb-2">Cape Coral, FL · Studio</span>
                            <div class="text-2xl font-serif italic text-white group-hover:text-[#ccf799] transition-colors">Digital Undrworld</div>
                            <div class="text-[11px] text-zinc-400 mt-1">Custom Websites, AI Integration & Apps</div>
                            <span class="absolute top-3 left-3 text-[10px] font-mono uppercase tracking-wider px-2.5 py-1 rounded-full bg-black/70 backdrop-blur-md text-[#ccf799] border border-white/10">Studio</span>
                        </div>
                        <div class="p-5 space-y-2 flex-1 flex flex-col justify-between">
                            <div>
                                <h4 class="text-base font-medium text-white group-hover:text-[#ccf799] transition-colors">Digital Undrworld</h4>
                                <p class="text-xs text-zinc-400 font-light mt-1">Based in Cape Coral, FL — building custom websites, booking systems, and AI tools nationwide.</p>
                            </div>
                            <div class="pt-3 flex items-center justify-between text-xs text-zinc-400 border-t border-white/5">
                                <span class="font-mono text-[11px] truncate">digitalundrworld.com</span>
                                <span class="text-[#ccf799] font-medium shrink-0 ml-2">Visit ↗</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const filterBtns = document.querySelectorAll('.web-filter-btn');
                    const webCards = document.querySelectorAll('.web-card');
                    filterBtns.forEach(btn => {
                        btn.addEventListener('click', () => {
                            filterBtns.forEach(b => {
                                b.classList.remove('active', 'bg-[#ccf799]', 'text-black');
                                b.classList.add('bg-white/5', 'text-zinc-300');
                            });
                            btn.classList.add('active', 'bg-[#ccf799]', 'text-black');
                            btn.classList.remove('bg-white/5', 'text-zinc-300');
                            const region = btn.getAttribute('data-region');
                            webCards.forEach(card => {
                                card.style.display = (region === 'all' || card.getAttribute('data-region') === region) ? 'flex' : 'none';
                            });
                        });
                    });
                });
            </script>
        
            </div>
        </section>

<!-- ==================== G. FINAL CONSULTATION CTA ==================== -->
        <section class="py-24 md:py-32 px-6 md:px-12 relative overflow-hidden bg-black text-center">
            <div class="absolute inset-0 z-0 bg-[radial-gradient(ellipse_60%_60%_at_50%_50%,rgba(204,247,153,0.15),rgba(0,0,0,0))] pointer-events-none"></div>

            <div class="max-w-4xl mx-auto space-y-8 relative z-10">
                <span class="text-xs font-mono uppercase tracking-widest text-[#ccf799]">START YOUR AI TRANSFORMATION</span>
                
                <h2 class="text-4xl sm:text-5xl md:text-6xl font-light tracking-tight text-white leading-tight">
                    Ready to Automate Your Business Operations?
                </h2>
                
                <p class="text-base sm:text-lg text-zinc-300 font-light max-w-2xl mx-auto leading-relaxed">
                    Book a direct consultation with our AI automation engineers to map out your high-impact automation opportunities and calculate ROI.
                </p>

                <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                    <button class="open-demo-trigger w-full sm:w-auto px-10 py-5 rounded-full bg-white text-black font-extrabold text-sm sm:text-base hover:bg-neutral-200 transition-all duration-300 shadow-2xl hover:scale-[1.03]">
                        Book a Consultation →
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
                        <li><a href="{{ route('services.ai-automation') }}" class="text-[#ccf799] hover:text-white transition font-medium">AI Automation</a></li>
                        <li><a href="{{ route('enterprise') }}" class="hover:text-white transition">Enterprise Scale</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Growth Marketing</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Product Design</a></li>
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

    <!-- FULLSCREEN VIDEO VIEWER MODAL -->
    <div id="video-modal" class="fixed inset-0 z-[1000] bg-black/95 backdrop-blur-xl hidden flex-col justify-between p-4 sm:p-8 transition-opacity duration-300 opacity-0 pointer-events-none">
        <!-- Top Bar with Title and Close Button -->
        <div class="max-w-6xl w-full mx-auto flex items-center justify-between pb-4 border-b border-white/10 z-10">
            <div class="flex items-center gap-3">
                <span class="w-2.5 h-2.5 rounded-full bg-[#ccf799] animate-pulse"></span>
                <span id="modal-video-title" class="text-sm sm:text-base font-light text-white tracking-wide">Video Player</span>
                <span class="text-[10px] font-mono text-zinc-400 bg-white/10 px-2.5 py-0.5 rounded-full uppercase tracking-wider hidden sm:inline-block">Square One Featured Work</span>
            </div>
            <button id="modal-video-close" class="p-2.5 rounded-full bg-white/10 hover:bg-white text-white hover:text-black transition-all duration-200 focus:outline-none" aria-label="Close Fullscreen Video (Esc)">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Center Player -->
        <div class="max-w-6xl w-full mx-auto flex-1 flex items-center justify-center my-auto py-4">
            <div class="w-full max-h-[80vh] aspect-video rounded-2xl overflow-hidden bg-black border border-white/15 shadow-[0_25px_60px_-15px_rgba(0,0,0,0.9)] relative flex items-center justify-center">
                <video id="modal-video-player" class="w-full h-full object-contain" controls preload="auto" playsinline>
                    <source id="modal-video-source" src="" type="video/mp4">
                    Your browser does not support HTML5 video.
                </video>
            </div>
        </div>

        <!-- Bottom Footer Meta -->
        <div class="max-w-6xl w-full mx-auto flex flex-col sm:flex-row items-center justify-between pt-4 border-t border-white/10 text-xs text-zinc-400 gap-2 z-10">
            <div>Press <kbd class="px-2 py-0.5 rounded bg-white/10 text-white font-mono text-[11px]">Esc</kbd> or click the close button to exit viewer.</div>
            <div class="text-[#ccf799] flex items-center gap-1.5 font-mono text-[11px]">
                <span>●</span> <span>Original Production Recording</span>
            </div>
        </div>
    </div>

    <!-- INTERACTIVE JAVASCRIPT -->
    <script>
        // Global Fullscreen Video Controller
        function openFullscreenVideo(videoSrc, title) {
            const modal = document.getElementById("video-modal");
            const player = document.getElementById("modal-video-player");
            const source = document.getElementById("modal-video-source");
            const titleElem = document.getElementById("modal-video-title");

            if (!modal || !player || !source) return;

            titleElem.textContent = title || "AI Voice Agent Demo";
            source.src = videoSrc;
            player.load();

            modal.classList.remove("hidden");
            modal.classList.remove("pointer-events-none");
            requestAnimationFrame(() => {
                modal.classList.remove("opacity-0");
                modal.classList.add("opacity-100");
            });

            // Start playback with permission catch
            player.play().catch(err => {
                console.log("Autoplay blocked or user gesture required:", err);
            });

            document.body.style.overflow = "hidden";
        }

        function closeFullscreenVideo() {
            const modal = document.getElementById("video-modal");
            const player = document.getElementById("modal-video-player");

            if (!modal || !player) return;

            player.pause();
            modal.classList.remove("opacity-100");
            modal.classList.add("opacity-0");
            modal.classList.add("pointer-events-none");

            setTimeout(() => {
                modal.classList.add("hidden");
                player.currentTime = 0;
            }, 300);

            document.body.style.overflow = "";
        }

        document.addEventListener("DOMContentLoaded", () => {
            // Video modal close button & backdrop
            const closeBtn = document.getElementById("modal-video-close");
            const modal = document.getElementById("video-modal");

            if (closeBtn) {
                closeBtn.addEventListener("click", closeFullscreenVideo);
            }

            if (modal) {
                modal.addEventListener("click", (e) => {
                    if (e.target === modal) {
                        closeFullscreenVideo();
                    }
                });
            }

            // Escape key listener for video modal
            document.addEventListener("keydown", (e) => {
                if (e.key === "Escape") {
                    const videoModal = document.getElementById("video-modal");
                    if (videoModal && !videoModal.classList.contains("hidden")) {
                        closeFullscreenVideo();
                    }
                }
            });

            // Category Filter Functionality
            const filterBtns = document.querySelectorAll("#portfolio-filters .filter-btn");
            const projectItems = document.querySelectorAll("#projects-grid .project-item");
            
            // Dynamic Project Counts
            const countAll = document.getElementById("count-all");
            const countVoice = document.getElementById("count-voice");
            const countWorkflows = document.getElementById("count-workflows");
            const countSaas = document.getElementById("count-saas");

            let voiceCount = 0;
            let workflowCount = 0;
            let saasCount = 0;

            projectItems.forEach(item => {
                const cat = item.getAttribute("data-category");
                if (cat === "voice-ai") voiceCount++;
                if (cat === "workflows") workflowCount++;
                if (cat === "custom-saas") saasCount++;
            });

            if (countAll) countAll.textContent = projectItems.length;
            if (countVoice) countVoice.textContent = voiceCount;
            if (countWorkflows) countWorkflows.textContent = workflowCount;
            if (countSaas) countSaas.textContent = saasCount;

            filterBtns.forEach(btn => {
                btn.addEventListener("click", () => {
                    const filter = btn.getAttribute("data-filter");

                    // Update active button state
                    filterBtns.forEach(b => {
                        b.classList.remove("bg-[#ccf799]", "text-black", "font-semibold");
                        b.classList.add("bg-white/5", "text-zinc-400", "border-white/10");
                    });
                    btn.classList.add("bg-[#ccf799]", "text-black", "font-semibold");
                    btn.classList.remove("bg-white/5", "text-zinc-400", "border-white/10");

                    // Filter project items with smooth transition
                    projectItems.forEach(item => {
                        const itemCat = item.getAttribute("data-category");
                        if (filter === "all" || itemCat === filter) {
                            item.style.display = "flex";
                            setTimeout(() => {
                                item.style.opacity = "1";
                                item.style.transform = "scale(1)";
                            }, 50);
                        } else {
                            item.style.opacity = "0";
                            item.style.transform = "scale(0.96)";
                            setTimeout(() => {
                                item.style.display = "none";
                            }, 200);
                        }
                    });
                });
            });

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
            const mobileCloseBtn = document.getElementById("menu-close-btn");
            const mobileMenu = document.getElementById("mobile-menu");

            if (openBtn && mobileMenu && mobileCloseBtn) {
                openBtn.addEventListener("click", () => {
                    mobileMenu.classList.remove("hidden");
                    mobileMenu.classList.add("flex");
                });
                mobileCloseBtn.addEventListener("click", () => {
                    mobileMenu.classList.add("hidden");
                    mobileMenu.classList.remove("flex");
                });
            }
        });
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Square One</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
     <link rel="stylesheet" href="{{ asset('assets/css/index.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    
    <style>
        .navbar_heading{
        font-family: "Montserrat", sans-serif !important;

        }
        /* Base Theme Settings */
        *{
            font-family: "Inter Tight", sans-serif;
        }
        :root {
            --bg-black: #000000;
            --text-white: #ffffff;
        }

        body {
            background-color: var(--bg-black);
            color: var(--text-white);
        
            font-optical-sizing: auto;
            font-variation-settings: "wdth" 100;
        }

        /* Pure CSS Marquee Core Animations */
        @keyframes marqueeUp {
            0% { transform: translateY(0); }
            100% { transform: translateY(-50%); }
        }

        @keyframes marqueeDown {
            0% { transform: translateY(-50%); }
            100% { transform: translateY(0); }
        }

        .animate-marquee-up {
            animation: marqueeUp 24s linear infinite;
        }

        .animate-marquee-down {
            animation: marqueeDown 24s linear infinite;
        }

        /* Hover behavior to pause animation smoothly */
        .marquee-container:hover .animate-marquee-up,
        .marquee-container:hover .animate-marquee-down {
            animation-play-state: paused;
        }

        /* Hide default scrollbars */
        ::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>
<body class="min-h-screen overflow-x-hidden flex flex-col justify-between relative">

    @include('components.demo-modal')
    

    <div id="mobile-menu" class="fixed inset-0 w-full h-screen bg-black z-[999] hidden flex-col justify-between px-8 py-12 lg:hidden">
        
        <div class="flex justify-between items-center w-full">
          <a href="{{ route('home') }}"> <span class="navbar_heading text-2xl font-extrabold tracking-tight text-white">S Q U A R E O N E</span></a> 
            
            <button id="menu-close-btn" class="p-2 text-white hover:text-neutral-400 transition focus:outline-none" aria-label="Close Menu">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <nav class="flex flex-col space-y-8 text-4xl font-bold tracking-tight text-left my-auto w-full">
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

    <header class="w-full sticky top-0 z-50 px-6 md:px-12 py-6" style="background-color: var(--bg-black);">
        <div class="max-w-7xl mx-auto flex justify-between items-center w-full gap-4 relative">
            
            <div class="text-2xl font-extrabold tracking-tight text-white cursor-pointer shrink-0">
        <a href="{{ route('home') }}" class="navbar_heading">S Q U A R E  O N E</a> 
            </div>
            
            <nav class="hidden lg:flex items-center space-x-6 xl:space-x-8 text-sm font-medium text-neutral-400 whitespace-nowrap overflow-hidden">
                <a href="{{ route('services') }}" class="text-white transition duration-200 flex items-center gap-1">Services</a>
                <a href="{{ route('ourwork') }}" class="hover:text-white transition duration-200">Our work</a>
                <a href="{{ route('whyus') }}" class="hover:text-white transition duration-200 flex items-center gap-1">Why us </a>
                <a href="{{ route('pricing') }}" class="hover:text-white hover:text-white transition duration-200">Pricing</a>
                <a href="{{ route('enterprise') }}" class="hover:text-white transition duration-200">Enterprise</a>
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

  
  <section class="w-full min-h-screen relative flex items-center justify-start py-32 px-6 sm:px-12 lg:px-24 bg-black overflow-hidden">
    
    <!-- BACKGROUND IMAGE LAYER -->
    <div class="absolute inset-0 z-0 select-none pointer-events-none">
        <img src="{{ asset('assets/img/services_hero.webp') }}" 
             alt="Square One Creative Space Backdrop" 
             class="w-full h-full object-cover object-center block opacity-60 md:opacity-70">
        
        <!-- HIGH-END CINEMATIC GRADIENT OVERLAY (Fixes Contrast and Readability) -->
        <!-- Left side heavy black for solid text contrast, fading smoothly to dark transparency on the right -->
        <div class="absolute inset-0 bg-gradient-to-r from-black via-black/80 to-black/20 lg:from-black lg:via-black/70 lg:to-transparent"></div>
        <!-- Bottom vignette to bleed smoothly into the next section -->
        <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent"></div>
    </div>

    <!-- CONTENT LAYER (Z-20 keeps it safely on top of overlays) -->
    <div class="w-full max-w-4xl relative z-20 text-left space-y-6">
        
        <!-- Kicker -->
        <div class="text-[#ccf799] text-xs sm:text-sm font-semibold tracking-[0.25em] uppercase pl-0.5">
            Creative Services
        </div>

        <div class="space-y-6">
            <!-- Heading (Tweaked with font-light & custom italic for Square One signature feel) -->
            <h1 class="text-4xl sm:text-6xl lg:text-7xl xl:text-[80px] font-light tracking-tight text-white leading-[1.05] max-w-3xl">
                Design services for <br class="hidden sm:inline"><span class="italic font-serif text-zinc-300">ambitious brands</span>
            </h1>
            
            <!-- Paragraph (Shifted from full white to zinc-300 for premium editorial balance) -->
            <p class="text-lg sm:text-xl text-zinc-300 font-normal leading-relaxed max-w-2xl">
                Teams at fast-growing companies use Square One to get quality graphic design done at scale. Book a call today and get access to your dedicated design team.
            </p>
        </div>

        <!-- Action Module -->
        <div class="pt-4">
            <button class="open-demo-trigger inline-flex items-center justify-center bg-[#ccf799] text-black font-bold px-8 py-4 rounded-full text-sm sm:text-base hover:bg-[#bfe68a] transition-all duration-300 shadow-xl tracking-wide transform hover:-translate-y-0.5">
                Book a demo
            </button>
        </div>

    </div>
</section>
<!-- START: SQUARE ONE SERVICES DETAIL DEEP-DIVE SPLIT SECTION -->
<section class="w-full bg-white text-neutral-900 py-16 md:py-28 overflow-hidden font-sans select-none">
    <div class="max-w-7xl mx-auto flex flex-col space-y-24 md:space-y-40">

        <!-- BLOCK 01: DESIGN & CODE ENGINEERING (TEXT LEFT / IMAGE RIGHT) -->
        <div class="px-6 md:px-12 lg:px-16 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            
            <div class="lg:col-span-6 flex flex-col justify-center pt-2">
                <div class="w-full mb-6">
                    <span class="text-xs md:text-sm font-semibold tracking-[0.15em] uppercase text-neutral-500 block pb-3">
                        Design & Code Infrastructure
                    </span>
                    <div class="w-full h-[1px] bg-neutral-300"></div>
                </div>

                <h2 class="text-4xl sm:text-5xl md:text-[56px] leading-[1.08] tracking-tight text-neutral-900 mb-8">
                    High-end digital assets.<br>
                    <span class="italic font-serif font-light text-neutral-800">Production-ready design,</span> built to scale your infrastructure.
                </h2>

                <h3 class="text-xl md:text-2xl leading-relaxed text-neutral-800 max-w-xl mb-6">
                    What happens when premium aesthetics meet native code engineering?
                </h3>

                <p class="text-neutral-600 text-sm md:text-base leading-relaxed max-w-xl mb-10">
                    From hyper-clean responsive web layouts and multi-platform mobile app development to cinematic video structures and absolute on-model graphic assets. We deploy comprehensive visual ecosystems that protect your brand identity across every screen size.
                </p>

                <div class="open-demo-trigger flex items-center">
                    <a href="#" class="inline-block bg-[#02231c] text-white text-sm font-bold tracking-wide px-8 py-4 rounded-full transition-all duration-300 hover:bg-[#043b2f] hover:shadow-lg transform hover:-translate-y-0.5">
                        Explore our workflow
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 w-full flex justify-center lg:justify-end items-center">
                <div class="w-full max-w-[540px] aspect-[3/4] rounded-lg overflow-hidden bg-neutral-100 shadow-xl">
                    <img src="{{ asset('assets/img/services2.webp') }}" alt="Square One design and development workspace showcase" class="w-full h-full object-cover object-center rounded-lg pointer-events-none">
                </div>
            </div>

        </div>

        <!-- BLOCK 02: MARKETING, AI AUTOMATION & INTELLIGENCE (IMAGE LEFT / TEXT RIGHT) -->
        <div class="px-6 md:px-12 lg:px-16 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            
            <div class="lg:col-span-6 w-full flex justify-center lg:justify-start items-center order-2 lg:order-1">
                <div class="w-full max-w-[560px] aspect-[16/10] bg-neutral-900 rounded-2xl overflow-hidden shadow-2xl relative">
                    <img src="{{ asset('assets/img/services1.webp') }}" alt="Square One design and development workspace showcase" class="w-full h-full object-cover object-center rounded-lg pointer-events-none">
                    
                    <div class="absolute inset-0 bg-black/5 pointer-events-none"></div>
                </div>
            </div>

            <div class="lg:col-span-6 flex flex-col justify-center pt-2 order-1 lg:order-2">
                <div class="w-full mb-6">
                    <span class="text-xs md:text-sm font-semibold tracking-[0.15em] uppercase text-neutral-500 block pb-3">
                        Intelligence & Performance Scaling
                    </span>
                    <div class="w-full h-[1px] bg-neutral-300"></div>
                </div>

                <h2 class="text-4xl sm:text-5xl md:text-[54px] leading-[1.1] tracking-tight text-neutral-900 mb-8">
                    Data-driven acquisition met by <span class="italic font-serif font-light text-neutral-800">intelligent automation pipelines.</span>
                </h2>

                <h3 class="text-xl md:text-2xl font-medium leading-snug text-neutral-800 max-w-xl mb-6">
                    Square One builds advanced growth matrices, custom AI agent nodes, and meticulous academic knowledge maps.
                </h3>

                <p class="text-neutral-600 text-sm md:text-base leading-relaxed max-w-xl mb-10">
                    We eliminate operational lag by embedding specialized AI automation layers directly into your active marketing funnels and research stacks. The result is structured conversion models, cleaner data operations, and rapid deployment frameworks that perform around the clock.
                </p>

                <div class="flex items-center">
                    <a href="#" class="open-demo-trigger inline-block bg-[#02231c] text-white text-sm font-bold tracking-wide px-8 py-4 rounded-full transition-all duration-300 hover:bg-[#043b2f] hover:shadow-lg transform hover:-translate-y-0.5">
                        Build your pipeline
                    </a>
                </div>
            </div>

        </div>

    </div>
</section>
<!-- END: SQUARE ONE SERVICES DETAIL DEEP-DIVE SPLIT SECTION -->

<!-- START: PREMIUM DARK GRADIENT BENTO GRID (CUSTOM SERVICES MATRICES) -->
<section class="w-full bg-black text-white py-16 px-6 sm:px-12 lg:px-24 border-t border-white/10 overflow-hidden select-none">
    <div class="max-w-7xl mx-auto space-y-10">
        
        <!-- HEADER MODULE: PREMIUM DARK ARCHITECTURE -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="space-y-2">
                <span class="text-xs font-bold tracking-[0.25em] uppercase text-[#ccf799] block">Our Offerings</span>
                <h2 class="text-4xl sm:text-5xl lg:text-6xl font-light tracking-tight text-white leading-none max-w-2xl">
                    High-impact services <br><span class="italic font-serif text-zinc-400">built to scale operations</span>
                </h2>
            </div>
            <div>
                <a href="#" class="inline-flex items-center justify-center border border-white/20 text-white hover:text-black hover:bg-[#ccf799] hover:border-[#ccf799] px-6 py-3 rounded-full text-sm font-medium tracking-wide transition-all duration-300 shrink-0">
                    Explore all capabilities
                </a>
            </div>
        </div>

        <!-- 12-COLUMN INTERACTIVE FLAT BENTO GRID -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
            
            <!-- ==================== ROW 1 ==================== -->

            <!-- CARD 01: HORIZONTAL RECTANGLE (WebDesign / Dev) -->
            <a href="{{ route('services.web-design') }}" class="md:col-span-6 group flex flex-col justify-between rounded-lg p-6 overflow-hidden relative min-h-[300px] md:h-[320px] shadow-none border border-white/5 bg-zinc-900/40 cursor-pointer block hover:border-[#ccf799]/30 transition-all duration-300">
                <div class="absolute inset-0 z-0 transition-transform duration-700 ease-out group-hover:scale-105 filter grayscale-[40%] group-hover:grayscale-0 opacity-80">
                    <img src="{{ asset('assets/img/field-thumbnails/web-design.jpeg') }}" alt="WebDesign & Frontend Dev Pipeline" class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent"></div>
                </div>
                <div class="flex justify-between items-start relative z-10">
                    <span class="text-xs font-mono text-zinc-400 tracking-wider">01 // CORE INFRASTRUCTURE</span>
                    <div class="w-1.5 h-1.5 rounded-full bg-[#ccf799] animate-pulse"></div>
                </div>
                <div class="space-y-2 relative z-10 mt-auto text-white">
                    <h3 class="text-xl sm:text-2xl font-light tracking-tight group-hover:text-[#ccf799] transition-colors duration-300">WebDesign & Dev</h3>
                    <p class="text-xs sm:text-sm text-zinc-300 max-w-md font-light leading-relaxed">
                        High-end premium UI/UX design components paired with fast frontend Next.js stacks and clean fluid Tailwind deployments.
                    </p>
                </div>
            </a>

            <!-- CARD 02: SQUARE 1 (Graphic Design) -->
            <a href="{{ route('services.graphic-design') }}" class="md:col-span-3 group flex flex-col justify-between rounded-lg p-6 overflow-hidden relative min-h-[300px] md:h-[320px] shadow-none border border-white/5 bg-zinc-900/40 cursor-pointer block hover:border-[#ccf799]/30 transition-all duration-300">
                <div class="absolute inset-0 z-0 transition-transform duration-700 ease-out group-hover:scale-105 filter grayscale-[30%] group-hover:grayscale-0 opacity-80">
                    <img src="{{ asset('assets/img/field-thumbnails/graphic-design.jpg') }}" alt="Graphic Design Creative Space" class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-black/30"></div>
                </div>
                <div class="flex justify-between items-start relative z-10">
                    <span class="text-xs font-mono text-zinc-400 tracking-wider">02 // VISUAL ASSETS</span>
                    <span class="text-[10px] font-mono text-[#ccf799] border border-[#ccf799]/30 bg-black/40 px-2 py-0.5 rounded-full">CREATIVE</span>
                </div>
                <div class="space-y-1 relative z-10 mt-auto text-white">
                    <h3 class="text-lg sm:text-xl font-light tracking-tight group-hover:text-[#ccf799] transition-colors duration-300">Graphic Design</h3>
                    <p class="text-xs text-zinc-300 font-light leading-relaxed">
                        Logo systems, asset vectors, typography structures, and complete corporate identity frameworks.
                    </p>
                </div>
            </a>

            <!-- CARD 03: SQUARE 2 (Video Editing) -->
            <a href="{{ route('services.video-editing') }}" class="md:col-span-3 group flex flex-col justify-between rounded-lg p-6 overflow-hidden relative min-h-[300px] md:h-[320px] shadow-none border border-white/5 bg-zinc-900/40 cursor-pointer block hover:border-[#ccf799]/30 transition-all duration-300">
                <div class="absolute inset-0 z-0 transition-transform duration-700 ease-out group-hover:scale-105 filter grayscale-[40%] group-hover:grayscale-0 opacity-70">
                    <img src="{{ asset('assets/img/field-thumbnails/video-editing.webp') }}" alt="Video Editing Studio" class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent"></div>
                </div>
                <span class="text-xs font-mono text-zinc-400 tracking-wider relative z-10">03 // MOTION MEDIA</span>
                <div class="space-y-1 relative z-10 mt-auto text-white">
                    <h3 class="text-lg sm:text-xl font-light tracking-tight group-hover:text-[#ccf799] transition-colors duration-300">Video Editing</h3>
                    <p class="text-xs text-zinc-300 font-light leading-relaxed">
                        Cinematic cuts, high-impact explainer dynamics, motion graphics, and premium post-production cycles.
                    </p>
                </div>
            </a>

            <!-- ==================== ROW 2 ==================== -->

            <!-- CARD 04: SQUARE 3 (App Development) -->
            <a href="{{ route('services.app-development') }}" class="md:col-span-3 group flex flex-col justify-between rounded-lg p-6 overflow-hidden relative min-h-[300px] md:h-[320px] shadow-none border border-white/5 bg-zinc-900/40 cursor-pointer block hover:border-[#ccf799]/30 transition-all duration-300">
                <div class="absolute inset-0 z-0 transition-transform duration-700 ease-out group-hover:scale-105 filter grayscale-[30%] group-hover:grayscale-0 opacity-75">
                    <img src="{{ asset('assets/img/graphic-designing/images/design-02.jpeg') }}" alt="App Development Engineering" class="w-full h-full object-cover object-top">
                    <img src="{{ asset('assets/img/field-thumbnails/app-development.avif') }}" alt="Mobile App Development" class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-black/30"></div>
                </div>
                <div class="flex justify-between items-start relative z-10">
                    <span class="text-xs font-mono text-zinc-400 tracking-wider">04 // MOBILE LAYER</span>
                    <span class="text-[10px] font-mono text-[#ccf799] border border-[#ccf799]/30 bg-black/40 px-2 py-0.5 rounded-full">iOS & ANDROID</span>
                </div>
                <div class="space-y-1 relative z-10 mt-auto text-white">
                    <h3 class="text-lg sm:text-xl font-light tracking-tight group-hover:text-[#ccf799] transition-colors duration-300">App Development</h3>
                    <p class="text-xs text-zinc-300 font-light leading-relaxed">
                        Native and cross-platform architecture built cleanly for maximum runtime speed and performance.
                    </p>
                </div>
            </a>

            <!-- CARD 05: SQUARE 4 (AI Automation) -->
            <a href="{{ route('services.ai-automation') }}" class="md:col-span-3 group flex flex-col justify-between rounded-lg p-6 overflow-hidden relative min-h-[300px] md:h-[320px] shadow-none border border-white/5 bg-zinc-900/40 cursor-pointer block hover:border-[#ccf799]/30 transition-all duration-300">
                <div class="absolute inset-0 z-0 transition-transform duration-700 ease-out group-hover:scale-105 filter grayscale-[40%] group-hover:grayscale-0 opacity-70">
                    <img src="{{ asset('assets/img/field-thumbnails/ai-automation.avif') }}" alt="AI Automation Intelligence" class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent"></div>
                </div>
                <div class="flex items-center justify-between relative z-10">
                    <span class="text-xs font-mono text-zinc-400 tracking-wider">05 // INTELLIGENCE</span>
                    <span class="w-6 h-6 rounded-full bg-white/10 group-hover:bg-[#ccf799] flex items-center justify-center text-white group-hover:text-black transition-colors duration-300 text-xs">↗</span>
                </div>
                <div class="space-y-1 relative z-10 mt-auto text-white">
                    <h3 class="text-lg sm:text-xl font-light tracking-tight group-hover:text-[#ccf799] transition-colors duration-300">AI Automation</h3>
                    <p class="text-xs text-zinc-300 font-light leading-relaxed">
                        Intelligent workflows, autonomous execution nodes, and secure system automation integrations.
                    </p>
                </div>
            </a>

            <!-- CARD 06: HORIZONTAL RECTANGLE (Marketing) -->
            <a href="{{ route('services.marketing') }}" class="md:col-span-6 group flex flex-col justify-between rounded-lg p-6 overflow-hidden relative min-h-[300px] md:h-[320px] shadow-none border border-white/5 bg-zinc-900/40 cursor-pointer block hover:border-[#ccf799]/30 transition-all duration-300">
                <div class="absolute inset-0 z-0 transition-transform duration-700 ease-out group-hover:scale-105 filter grayscale-[30%] group-hover:grayscale-0 opacity-75">
                    <img src="{{ asset('assets/img/field-thumbnails/marketing.jpg') }}" alt="Growth Marketing & Paid Ads" class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-black/30"></div>
                </div>
                <div class="flex justify-between items-start relative z-10">
                    <span class="text-xs font-mono text-zinc-400 tracking-wider">06 // SCALING SYSTEMS</span>
                    <div class="px-2.5 py-0.5 rounded-full border border-[#ccf799]/40 text-[#ccf799] text-[10px] font-medium tracking-wide bg-black/50 uppercase">Performance Live</div>
                </div>
                <div class="space-y-2 relative z-10 mt-auto text-white">
                    <h3 class="text-xl sm:text-2xl font-light tracking-tight group-hover:text-[#ccf799] transition-colors duration-300">Marketing & Paid Ads</h3>
                    <p class="text-xs sm:text-sm text-zinc-300 max-w-md font-light leading-relaxed">
                        Data-driven paid ads execution, multi-channel performance tracking, algorithmic creative scale testing, and verified ROAS acquisition funnels.
                    </p>
                </div>
            </a>

        </div>

    </div>
</section>
<!-- START: HIGH-END CINEMATIC ANIMATED SERVICES BREAKOUT SECTION -->
<section id="animated-breakout-container" class="hidden w-full bg-black text-white py-16 px-6 sm:px-12 lg:px-24 select-none overflow-hidden border-t border-white/10" style="perspective: 1200px;">
    <div class="max-w-7xl mx-auto space-y-20">
        <div class="flex justify-end">
            <button type="button" onclick="closeServiceField()" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-mono text-zinc-300 hover:text-[#ccf799] transition-colors cursor-pointer">
                <span>✕ Close Section</span>
            </button>
        </div>

        <!-- ==================== BREAKOUT MODULE 01: WEB DESIGN & DEV ==================== -->
        <div id="web-design-breakdown" class="service-module-row hidden space-y-6 scroll-mt-28">
            <div class="service-header flex items-center space-x-4 opacity-0">
                <span class="text-xs font-mono text-[#ccf799] tracking-widest">01 // VISUAL CODE</span>
                <div class="h-px bg-white/10 flex-1"></div>
                <h2 class="text-2xl sm:text-3xl font-light tracking-tight text-white">WebDesign & Dev <span class="italic font-serif text-zinc-400">breakdown</span></h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="service-card group relative flex flex-col justify-between rounded-lg p-8 overflow-hidden min-h-[280px] md:h-[320px] bg-zinc-900/40 cursor-pointer opacity-0 will-change-transform">
                    <div class="absolute inset-0 z-0 transition-transform duration-700 ease-out group-hover:scale-105 opacity-60">
                        <img src="https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?q=80&w=800&auto=format&fit=crop" alt="UI UX Ecosystems" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-black/20"></div>
                    </div>
                    <div class="relative z-10 space-y-2 max-w-md mt-auto">
                        <h3 class="text-xl sm:text-2xl font-light tracking-tight text-white group-hover:text-[#ccf799] transition-colors">Premium UI/UX Core</h3>
                        <p class="text-xs sm:text-sm text-zinc-300 font-light leading-relaxed">
                            We architecture heavy design files, robust component libraries, and hyper-mapped conversion mockups tailored perfectly inside Figma before engineering.
                        </p>
                        <div class="pt-4 flex items-center space-x-1.5 text-xs text-[#ccf799] font-medium tracking-wider uppercase opacity-80 group-hover:opacity-100 transition-opacity">
                            <span>Learn more</span><span class="transform group-hover:translate-x-1 group-hover:-translate-y-0.5 transition-transform text-sm">↗</span>
                        </div>
                    </div>
                </div>
                <div class="service-card group relative flex flex-col justify-between rounded-lg p-8 overflow-hidden min-h-[280px] md:h-[320px] bg-zinc-900/40 cursor-pointer opacity-0 will-change-transform">
                    <div class="absolute inset-0 z-0 transition-transform duration-700 ease-out group-hover:scale-105 opacity-60">
                        <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=80&w=800&auto=format&fit=crop" alt="Next.js Systems" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-black/20"></div>
                    </div>
                    <div class="relative z-10 space-y-2 max-w-md mt-auto">
                        <h3 class="text-xl sm:text-2xl font-light tracking-tight text-white group-hover:text-[#ccf799] transition-colors">Fluid Frontend Systems</h3>
                        <p class="text-xs sm:text-sm text-zinc-300 font-light leading-relaxed">
                            Deploying highly-responsive, SEO-optimized structures natively built inside Next.js and pure server-side rendered Tailwind setups.
                        </p>
                        <div class="pt-4 flex items-center space-x-1.5 text-xs text-[#ccf799] font-medium tracking-wider uppercase opacity-80 group-hover:opacity-100 transition-opacity">
                            <span>Learn more</span><span class="transform group-hover:translate-x-1 group-hover:-translate-y-0.5 transition-transform text-sm">↗</span>
                        </div>
                    </div>
                </div>
            </div>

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

        <!-- ==================== BREAKOUT MODULE 02: GRAPHIC DESIGN & VIDEO EDITING ==================== -->
        <div id="graphic-design-breakdown" class="service-module-row hidden space-y-6 scroll-mt-28">
            <div class="service-header flex items-center space-x-4 opacity-0">
                <span class="text-xs font-mono text-[#ccf799] tracking-widest">02 // ASSET STUDIO</span>
                <div class="h-px bg-white/10 flex-1"></div>
                <h2 class="text-2xl sm:text-3xl font-light tracking-tight text-white">Design & Motion <span class="italic font-serif text-zinc-400">breakdown</span></h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="service-card group relative flex flex-col justify-between rounded-lg p-8 overflow-hidden min-h-[300px] md:h-[340px] bg-zinc-900/40 cursor-pointer opacity-0 will-change-transform">
                    <div class="absolute inset-0 z-0 transition-transform duration-700 ease-out group-hover:scale-105 opacity-65">
                        <img src="{{ asset('assets/Portfolio/PORTFOLIO/Banners/3.png') }}" alt="Graphic Design Portfolio" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-black/30"></div>
                    </div>
                    <div class="relative z-10 flex items-center justify-between">
                        <span class="text-[10px] font-mono text-[#ccf799] uppercase tracking-wider bg-black/60 backdrop-blur-md px-3 py-1 rounded-full border border-white/10">02.1 Creative Collateral</span>
                        <span class="text-[10px] font-mono text-zinc-400">Thumbnails • Banners • 2D/3D Art</span>
                    </div>
                    <div class="relative z-10 space-y-2 max-w-md mt-auto">
                        <h3 class="text-xl sm:text-2xl font-light tracking-tight text-white group-hover:text-[#ccf799] transition-colors">Graphic Design Architecture</h3>
                        <p class="text-xs sm:text-sm text-zinc-300 font-light leading-relaxed">
                            Complete visual identity systems, YouTube high-CTR thumbnails, social brand banners, custom avatars, and character art designed for modern creator and enterprise audiences.
                        </p>
                        <div class="pt-4 flex items-center space-x-1.5 text-xs text-[#ccf799] font-medium tracking-wider uppercase opacity-80 group-hover:opacity-100 transition-opacity">
                            <span>View Gallery Below</span><span class="transform group-hover:translate-y-0.5 transition-transform text-sm">↓</span>
                        </div>
                    </div>
                </div>
                <div class="service-card group relative flex flex-col justify-between rounded-lg p-8 overflow-hidden min-h-[300px] md:h-[340px] bg-zinc-900/40 cursor-pointer opacity-0 will-change-transform">
                    <div class="absolute inset-0 z-0 transition-transform duration-700 ease-out group-hover:scale-105 opacity-65">
                        <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=800&auto=format&fit=crop" alt="Video Timeline" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-black/30"></div>
                    </div>
                    <div class="relative z-10 flex items-center justify-between">
                        <span class="text-[10px] font-mono text-[#ccf799] uppercase tracking-wider bg-black/60 backdrop-blur-md px-3 py-1 rounded-full border border-white/10">02.2 Cinematics & Motion</span>
                        <span class="text-[10px] font-mono text-zinc-400">2D/3D Motion • Commercials</span>
                    </div>
                    <div class="relative z-10 space-y-2 max-w-md mt-auto">
                        <h3 class="text-xl sm:text-2xl font-light tracking-tight text-white group-hover:text-[#ccf799] transition-colors">High-Impact Video Editing</h3>
                        <p class="text-xs sm:text-sm text-zinc-300 font-light leading-relaxed">
                            Premium rhythmic cuts, audio restoration layouts, pacing corrections, and dynamic motion graphics designed for scaling continuous user attention.
                        </p>
                        <div class="pt-4 flex items-center space-x-1.5 text-xs text-[#ccf799] font-medium tracking-wider uppercase opacity-80 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('ourwork') }}" class="inline-flex items-center space-x-1 hover:underline">
                                <span>Explore Video Reels</span><span class="transform group-hover:translate-x-1 group-hover:-translate-y-0.5 transition-transform text-sm">↗</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CURATED GRAPHIC DESIGN PORTFOLIO SHOWCASE (Thumbnails, Banners, Avatars, Overlays) -->
            <div class="mt-8 rounded-2xl bg-zinc-950/80 border border-white/10 p-6 md:p-8 space-y-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-white/5 pb-6">
                    <div>
                        <div class="inline-flex items-center gap-2 text-[10px] font-mono text-[#ccf799] uppercase tracking-widest mb-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#ccf799]"></span>
                            <span>Square One Creative Vault</span>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-light text-white tracking-tight">
                            Selected Graphic & Visual Collateral
                        </h3>
                        <p class="text-xs text-zinc-400 font-light mt-1">
                            A curated preview of high-conversion thumbnails, brand banners, custom avatars, and character illustrations from our production library.
                        </p>
                    </div>

                    <a href="{{ route('ourwork') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-black bg-[#ccf799] hover:bg-[#bbf080] px-4 py-2 rounded-full transition-all self-start sm:self-auto shrink-0 shadow-md">
                        <span>Full Portfolio Work</span>
                        <span>→</span>
                    </a>
                </div>

                <!-- Category Sub-tabs: Visual Preview Grid -->
                <div class="space-y-6">
                    <!-- 1. Banners & Header Showcase -->
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="text-xs font-mono uppercase tracking-wider text-zinc-400 flex items-center gap-2">
                                <span class="text-[#ccf799]">●</span> Brand & Platform Banners
                            </h4>
                            <span class="text-[11px] text-zinc-500 font-mono">16:9 / Ultra-Wide</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-video">
                                <img src="{{ asset('assets/Portfolio/PORTFOLIO/Banners/1.jpg') }}" alt="Brand Banner 1" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-3 flex items-end">
                                    <span class="text-xs text-white font-medium">Digital Brand Identity Banner</span>
                                </div>
                            </div>
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-video">
                                <img src="{{ asset('assets/Portfolio/PORTFOLIO/Banners/2.jpg') }}" alt="Brand Banner 2" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-3 flex items-end">
                                    <span class="text-xs text-white font-medium">Stream & Creator Platform Header</span>
                                </div>
                            </div>
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-video">
                                <img src="{{ asset('assets/Portfolio/PORTFOLIO/Banners/3.png') }}" alt="Brand Banner 3" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-3 flex items-end">
                                    <span class="text-xs text-white font-medium">Dark Mode Esports Banner</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. High-CTR Thumbnails Showcase -->
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="text-xs font-mono uppercase tracking-wider text-zinc-400 flex items-center gap-2">
                                <span class="text-[#ccf799]">●</span> High-CTR YouTube & Video Thumbnails
                            </h4>
                            <span class="text-[11px] text-zinc-500 font-mono">Engagement Optimized</span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 md:gap-4">
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-video">
                                <img src="{{ asset('assets/Portfolio/PORTFOLIO/Thumbnails/1.jpeg') }}" alt="Thumbnail 1" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-2 flex items-end">
                                    <span class="text-[11px] text-white font-medium">Gaming Campaign</span>
                                </div>
                            </div>
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-video">
                                <img src="{{ asset('assets/Portfolio/PORTFOLIO/Thumbnails/2.jpeg') }}" alt="Thumbnail 2" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-2 flex items-end">
                                    <span class="text-[11px] text-white font-medium">Viral Strategy Cover</span>
                                </div>
                            </div>
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-video">
                                <img src="{{ asset('assets/Portfolio/PORTFOLIO/Thumbnails/3.jpeg') }}" alt="Thumbnail 3" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-2 flex items-end">
                                    <span class="text-[11px] text-white font-medium">Creator Series Layout</span>
                                </div>
                            </div>
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-video">
                                <img src="{{ asset('assets/Portfolio/PORTFOLIO/Thumbnails/10.jpeg') }}" alt="Thumbnail 10" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-2 flex items-end">
                                    <span class="text-[11px] text-white font-medium">High Retention Visual</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Character Art, PFP & Streaming Avatars -->
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="text-xs font-mono uppercase tracking-wider text-zinc-400 flex items-center gap-2">
                                <span class="text-[#ccf799]">●</span> Custom Character Art, Mascot Avatars & PFP
                            </h4>
                            <span class="text-[11px] text-zinc-500 font-mono">Vector & Raster</span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-3">
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-square">
                                <img src="{{ asset('assets/Portfolio/PORTFOLIO/PFP & PNG/1.jpg') }}" alt="Avatar 1" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </div>
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-square">
                                <img src="{{ asset('assets/Portfolio/PORTFOLIO/PFP & PNG/2.jpg') }}" alt="Avatar 2" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </div>
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-square">
                                <img src="{{ asset('assets/Portfolio/PORTFOLIO/PFP & PNG/4.jpg') }}" alt="Avatar 4" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </div>
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-square">
                                <img src="{{ asset('assets/Portfolio/PORTFOLIO/PFP & PNG/9.jpg') }}" alt="Avatar 9" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </div>
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-square">
                                <img src="{{ asset('assets/Portfolio/PORTFOLIO/Ch arts/1.jpg') }}" alt="Character Art 1" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </div>
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-square">
                                <img src="{{ asset('assets/Portfolio/PORTFOLIO/Ch arts/4.jpg') }}" alt="Character Art 4" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </div>
                        </div>
                    </div>

                    <!-- 4. Brand Graphics, Posters & Social Media Creatives (91 Assets) -->
                    <div class="pt-4 border-t border-white/5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                            <h4 class="text-xs font-mono uppercase tracking-wider text-zinc-400 flex items-center gap-2">
                                <span class="text-[#ccf799]">●</span> Brand Graphics, Posters & Social Media Creatives (91)
                            </h4>
                            <button type="button" id="toggle-all-designs-btn" onclick="toggleAllDesigns()" class="text-[11px] font-mono text-[#ccf799] hover:underline self-start sm:self-auto cursor-pointer">
                                Show All 91 Designs ↓
                            </button>
                        </div>
                        <div id="brand-designs-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                            @for ($i = 1; $i <= 91; $i++)
                                @php $num = str_pad($i, 2, '0', STR_PAD_LEFT); @endphp
                                <div class="brand-design-tile group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-[4/5] {{ $i > 12 ? 'hidden extra-design-tile' : '' }}">
                                    <img src="{{ asset('assets/img/graphic-designing/images/design-' . $num . '.jpeg') }}"
                                         alt="Brand Graphic Design {{ $num }}"
                                         loading="lazy" decoding="async"
                                         class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-2.5 flex items-end justify-between">
                                        <span class="text-[10px] font-mono text-[#ccf799]">Design #{{ $num }}</span>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>

                    <!-- 5. Motion Graphics & Short-Form Video Reels (13 Videos) -->
                    <div class="pt-4 border-t border-white/5">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-xs font-mono uppercase tracking-wider text-zinc-400 flex items-center gap-2">
                                <span class="text-[#ccf799]">●</span> Motion Graphics & Short-Form Video Reels (13)
                            </h4>
                            <span class="text-[11px] text-zinc-500 font-mono">High-Impact Video Editing</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                            @for ($v = 1; $v <= 13; $v++)
                                @php $vnum = str_pad($v, 2, '0', STR_PAD_LEFT); @endphp
                                <div class="motion-reel-card group relative rounded-2xl overflow-hidden border border-white/10 bg-zinc-950 shadow-xl hover:border-[#ccf799]/40 transition-all duration-300 flex flex-col">
                                    <!-- Top Studio Bar -->
                                    <div class="px-3.5 py-2 bg-zinc-900/90 border-b border-white/5 flex items-center justify-between">
                                        <div class="flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#ccf799] animate-pulse"></span>
                                            <span class="text-[10px] font-mono text-zinc-300 tracking-wider uppercase">REEL #{{ $vnum }}</span>
                                        </div>
                                        <span class="text-[9px] font-mono text-[#ccf799] bg-[#ccf799]/10 border border-[#ccf799]/20 px-2 py-0.5 rounded-full">MP4 HD</span>
                                    </div>

                                    <!-- Video Viewport -->
                                    <div class="relative aspect-[9/16] max-h-[380px] w-full bg-black overflow-hidden flex items-center justify-center cursor-pointer" onclick="toggleReelVideo('motion-reel-{{ $vnum }}')">
                                        <video id="motion-reel-{{ $vnum }}" preload="metadata" playsinline loop class="w-full h-full object-cover">
                                            <source src="{{ asset('assets/img/graphic-designing/videos/motion-' . $vnum . '.mp4') }}#t=0.1" type="video/mp4">
                                        </video>

                                        <!-- Subtle Vignette -->
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-black/20 pointer-events-none"></div>

                                        <!-- Center Floating Play Button -->
                                        <button type="button" aria-label="Play Reel {{ $vnum }}" class="reel-center-play absolute z-20 w-14 h-14 rounded-full bg-[#ccf799] text-black flex items-center justify-center shadow-[0_0_25px_rgba(204,247,153,0.45)] group-hover:scale-110 active:scale-95 transition-all duration-300">
                                            <svg class="w-5 h-5 ml-0.5 reel-play-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        </button>

                                        <!-- Bottom Glass Control Bar -->
                                        <div class="absolute bottom-0 inset-x-0 z-20 p-3 bg-gradient-to-t from-black via-black/90 to-transparent flex flex-col gap-2" onclick="event.stopPropagation()">
                                            <div class="relative w-full h-1 bg-white/20 rounded-full overflow-hidden cursor-pointer" onclick="seekReelVideo('motion-reel-{{ $vnum }}', event, this)">
                                                <div id="motion-reel-{{ $vnum }}-progress" class="absolute left-0 top-0 bottom-0 bg-[#ccf799] w-0 transition-all duration-100 rounded-full"></div>
                                            </div>
                                            <div class="flex items-center justify-between text-white text-xs">
                                                <div class="flex items-center gap-2">
                                                    <button type="button" onclick="toggleReelVideo('motion-reel-{{ $vnum }}')" class="hover:text-[#ccf799] transition-colors p-0.5">
                                                        <svg class="w-4 h-4 reel-bar-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                                    </button>
                                                    <button type="button" onclick="toggleReelMute('motion-reel-{{ $vnum }}', this)" class="text-zinc-400 hover:text-white transition-colors p-0.5">
                                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/></svg>
                                                    </button>
                                                </div>
                                                <button type="button" onclick="fullscreenVideo('motion-reel-{{ $vnum }}')" class="text-zinc-400 hover:text-[#ccf799] transition-colors p-0.5">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function toggleAllDesigns() {
                const extras = document.querySelectorAll('.extra-design-tile');
                const btn = document.getElementById('toggle-all-designs-btn');
                const isHidden = extras[0]?.classList.contains('hidden');
                extras.forEach(el => el.classList.toggle('hidden', !isHidden));
                if (btn) {
                    btn.textContent = isHidden ? 'Show Less ↑' : 'Show All 91 Designs ↓';
                }
            }

            function toggleReelVideo(videoId) {
                const video = document.getElementById(videoId);
                if (!video) return;
                const card = video.closest('.motion-reel-card');
                const centerBtn = card.querySelector('.reel-center-play');
                const barIcon = card.querySelector('.reel-bar-icon');

                if (video.paused) {
                    document.querySelectorAll('.motion-reel-card video').forEach(v => {
                        if (v !== video && !v.paused) {
                            v.pause();
                            const c = v.closest('.motion-reel-card');
                            c.querySelector('.reel-center-play')?.classList.remove('opacity-0', 'pointer-events-none');
                            const bi = c.querySelector('.reel-bar-icon');
                            if (bi) bi.innerHTML = '<path d="M8 5v14l11-7z"/>';
                        }
                    });
                    video.play().catch(() => {});
                    centerBtn?.classList.add('opacity-0', 'pointer-events-none');
                    if (barIcon) barIcon.innerHTML = '<path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>';
                } else {
                    video.pause();
                    centerBtn?.classList.remove('opacity-0', 'pointer-events-none');
                    if (barIcon) barIcon.innerHTML = '<path d="M8 5v14l11-7z"/>';
                }
            }

            function toggleReelMute(videoId, btn) {
                const video = document.getElementById(videoId);
                if (!video) return;
                video.muted = !video.muted;
                btn.innerHTML = video.muted
                    ? '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/></svg>'
                    : '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/></svg>';
            }

            function seekReelVideo(videoId, event, bar) {
                const video = document.getElementById(videoId);
                if (!video || !video.duration) return;
                const rect = bar.getBoundingClientRect();
                video.currentTime = ((event.clientX - rect.left) / rect.width) * video.duration;
            }

            document.addEventListener('DOMContentLoaded', () => {
                document.querySelectorAll('.motion-reel-card video').forEach(video => {
                    const progress = document.getElementById(video.id + '-progress');
                    video.addEventListener('timeupdate', () => {
                        if (!video.duration || !progress) return;
                        progress.style.width = ((video.currentTime / video.duration) * 100) + '%';
                    });
                });
            });
        </script>

        <!-- ==================== BREAKOUT MODULE 03: APP DEVELOPMENT & AI AUTOMATION ==================== -->
        <div id="app-development-breakdown" class="service-module-row hidden space-y-6 scroll-mt-28">
            <div class="service-header flex items-center space-x-4 opacity-0">
                <span class="text-xs font-mono text-[#ccf799] tracking-widest">03 // FUTURES & CODE</span>
                <div class="h-px bg-white/10 flex-1"></div>
                <h2 class="text-2xl sm:text-3xl font-light tracking-tight text-white">App Dev & AI <span class="italic font-serif text-zinc-400">breakdown</span></h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="service-card group relative flex flex-col justify-between rounded-lg p-8 overflow-hidden min-h-[280px] md:h-[320px] bg-zinc-900/40 cursor-pointer opacity-0 will-change-transform">
                    <div class="absolute inset-0 z-0 transition-transform duration-700 ease-out group-hover:scale-105 opacity-60">
                        <img src="{{ asset('assets/img/graphic-designing/images/design-02.jpeg') }}" alt="Mobile Apps Development" class="w-full h-full object-cover object-top">
                        <img src="{{ asset('assets/img/app-development/app-01.jpeg') }}" alt="Mobile Apps Development" class="w-full h-full object-cover object-top">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/70 to-black/30"></div>
                    </div>
                    <div class="relative z-10 space-y-2 max-w-md mt-auto">
                        <h3 class="text-xl sm:text-2xl font-light tracking-tight text-white group-hover:text-[#ccf799] transition-colors">Native App Development</h3>
                        <p class="text-xs sm:text-sm text-zinc-300 font-light leading-relaxed">
                            Building production-grade Android/iOS mobile environments with fast load structures and bulletproof asset token parameters.
                        </p>
                        <div class="pt-4 flex items-center space-x-1.5 text-xs text-[#ccf799] font-medium tracking-wider uppercase opacity-80 group-hover:opacity-100 transition-opacity">
                            <span>Explore Mobile UI Feed</span><span class="transform group-hover:translate-y-0.5 transition-transform text-sm">↓</span>
                        </div>
                    </div>
                </div>
                <a href="{{ route('services.ai-automation') }}" class="service-card group relative flex flex-col justify-between rounded-lg p-8 overflow-hidden min-h-[280px] md:h-[320px] bg-zinc-900/40 cursor-pointer opacity-0 will-change-transform block border border-white/5 hover:border-[#ccf799]/30 transition-all duration-300">
                    <div class="absolute inset-0 z-0 transition-transform duration-700 ease-out group-hover:scale-105 opacity-60">
                        <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=800&auto=format&fit=crop" alt="AI Agent Matrix" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-black/20"></div>
                    </div>
                    <div class="relative z-10 space-y-2 max-w-md mt-auto">
                        <h3 class="text-xl sm:text-2xl font-light tracking-tight text-white group-hover:text-[#ccf799] transition-colors">Advanced AI Automation</h3>
                        <p class="text-xs sm:text-sm text-zinc-300 font-light leading-relaxed">
                            Engineering secure server automation layers and autonomous neural nodes to shift execution cycles into complete autopilot arrays.
                        </p>
                        <div class="pt-4 flex items-center space-x-1.5 text-xs text-[#ccf799] font-medium tracking-wider uppercase opacity-80 group-hover:opacity-100 transition-opacity">
                            <span>Learn more</span><span class="transform group-hover:translate-x-1 group-hover:-translate-y-0.5 transition-transform text-sm">↗</span>
                        </div>
                    </div>
                </a>
            </div>

            <!-- IG-STYLE MOBILE APP UI & DEVELOPMENT SHOWCASE -->
            <div id="mobile-app-ig-gallery" class="mt-8 rounded-2xl bg-zinc-950/90 border border-white/10 p-6 md:p-8 space-y-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-white/5 pb-6">
                    <div>
                        <div class="inline-flex items-center gap-2 text-[10px] font-mono text-[#ccf799] uppercase tracking-widest mb-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#ccf799] animate-pulse"></span>
                            <span>Mobile App UI & Engineering Feed</span>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-light text-white tracking-tight">
                            iOS & Android <span class="italic font-serif text-zinc-400">App Interfaces</span>
                        </h3>
                        <p class="text-xs text-zinc-400 font-light mt-1">
                            48 production mobile app screens — property booking, CRM, AI chat, notifications, and user dashboards. Click any screen to preview.
                            53 production mobile app screens — property booking, CRM, AI chat, notifications, and user dashboards. Click any screen to preview.
                        </p>
                    </div>
                    <button type="button" id="toggle-all-apps-btn" onclick="toggleAllAppScreens()" class="inline-flex items-center gap-1.5 text-xs font-semibold text-black bg-[#ccf799] hover:bg-[#bbf080] px-4 py-2 rounded-full transition-all self-start sm:self-auto shrink-0 shadow-md cursor-pointer">
                        Show All 48 App Screens ↓
                        Show All 53 App Screens ↓
                    </button>
                </div>

                <!-- IG-Style 4-Column Portrait Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
                    @for ($m = 1; $m <= 53; $m++)
                        @php
                            $mnum = str_pad($m, 2, '0', STR_PAD_LEFT);
                            $idx = $m - 1;
                            $imgSrc = asset('assets/img/graphic-designing/images/design-' . $mnum . '.jpeg');
                            $imgSrc = asset('assets/img/app-development/app-' . $mnum . '.jpeg');
                        @endphp
                        <div onclick="openAppLightbox('{{ $imgSrc }}', 'App Screen #{{ str_pad($idx, 2, '0', STR_PAD_LEFT) }}')"
                             class="app-ig-tile group relative rounded-2xl overflow-hidden border border-white/10 bg-zinc-900 aspect-[4/5] cursor-pointer shadow-lg hover:border-[#ccf799]/50 transition-all duration-300 {{ $idx > 12 ? 'hidden extra-app-tile' : '' }}">
                        <div onclick="openAppLightbox('{{ $imgSrc }}', 'App Screen #{{ $mnum }}')"
                             class="app-ig-tile group relative rounded-2xl overflow-hidden border border-white/10 bg-zinc-900 aspect-[4/5] cursor-pointer shadow-lg hover:border-[#ccf799]/50 transition-all duration-300 {{ $m > 12 ? 'hidden extra-app-tile' : '' }}">
                            <img src="{{ $imgSrc }}"
                                 alt="Mobile App Screen {{ $idx }}"
                                 alt="Mobile App Screen {{ $m }}"
                                 loading="lazy" decoding="async"
                                 class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                            <!-- IG-style subtle top-right pill & bottom hover overlay -->
                            <div class="absolute top-2.5 right-2.5 w-7 h-7 rounded-full bg-black/50 backdrop-blur-md border border-white/15 flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-opacity">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 p-3.5 flex items-end justify-between">
                                <span class="text-[11px] font-mono text-[#ccf799]">Screen #{{ str_pad($idx, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="text-[11px] font-mono text-[#ccf799]">Screen #{{ $mnum }}</span>
                                <span class="text-[10px] text-zinc-300 font-medium">Mobile UI</span>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- IG-Style App Screen Lightbox Modal -->
        <div id="app-ig-lightbox" class="fixed inset-0 z-[1000] bg-black/95 backdrop-blur-xl hidden items-center justify-center p-4 md:p-8" onclick="if(event.target === this) closeAppLightbox()">
            <button type="button" onclick="closeAppLightbox()" class="absolute top-5 right-5 p-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white transition cursor-pointer" aria-label="Close preview">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="max-w-md w-full flex flex-col items-center gap-3">
                <img id="app-lightbox-img" src="" alt="Mobile App Preview" class="max-h-[82vh] w-auto rounded-2xl shadow-2xl border border-white/10 object-contain">
                <span id="app-lightbox-caption" class="text-xs font-mono text-[#ccf799]"></span>
            </div>
        </div>

        <script>
            function toggleAllAppScreens() {
                const extras = document.querySelectorAll('.extra-app-tile');
                const btn = document.getElementById('toggle-all-apps-btn');
                const isHidden = extras[0]?.classList.contains('hidden');
                extras.forEach(el => el.classList.toggle('hidden', !isHidden));
                if (btn) {
                    btn.textContent = isHidden ? 'Show Less ↑' : 'Show All 48 App Screens ↓';
                    btn.textContent = isHidden ? 'Show Less ↑' : 'Show All 53 App Screens ↓';
                }
            }
            function openAppLightbox(src, caption) {
                const lb = document.getElementById('app-ig-lightbox');
                document.getElementById('app-lightbox-img').src = src;
                document.getElementById('app-lightbox-caption').textContent = caption;
                lb.classList.remove('hidden');
                lb.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }
            function closeAppLightbox() {
                const lb = document.getElementById('app-ig-lightbox');
                lb.classList.add('hidden');
                lb.classList.remove('flex');
                document.body.style.overflow = '';
            }
        </script>

        <!-- ==================== BREAKOUT MODULE 04: MARKETING & ACADEMICS ==================== -->
        <div id="marketing-breakdown" class="service-module-row hidden space-y-6 scroll-mt-28">
            <div class="service-header flex items-center space-x-4 opacity-0">
                <span class="text-xs font-mono text-[#ccf799] tracking-widest">04 // EXPANSION & GROWTH</span>
                <div class="h-px bg-white/10 flex-1"></div>
                <h2 class="text-2xl sm:text-3xl font-light tracking-tight text-white">Marketing & Academics <span class="italic font-serif text-zinc-400">breakdown</span></h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="service-card group relative flex flex-col justify-between rounded-lg p-8 overflow-hidden min-h-[300px] md:h-[340px] bg-zinc-900/40 cursor-pointer opacity-0 will-change-transform">
                    <div class="absolute inset-0 z-0 transition-transform duration-700 ease-out group-hover:scale-105 opacity-65">
                        <img src="{{ asset('assets/Portfolio/Highbram Paid Ads Result-20261125T105819Z-1-001/Highbram Paid Ads Result/IMG-20260817-WA0040.jpg') }}" alt="Growth Marketing Engine" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/70 to-black/30"></div>
                    </div>
                    <div class="relative z-10 flex items-center justify-between">
                        <span class="text-[10px] font-mono text-[#ccf799] uppercase tracking-wider bg-black/60 backdrop-blur-md px-3 py-1 rounded-full border border-white/10">04.1 Performance Engine</span>
                        <span class="text-[10px] font-mono text-zinc-400">ROAS • Meta Ads • Scale</span>
                    </div>
                    <div class="relative z-10 space-y-2 max-w-md mt-auto">
                        <h3 class="text-xl sm:text-2xl font-light tracking-tight text-white group-hover:text-[#ccf799] transition-colors">Growth Marketing Engine</h3>
                        <p class="text-xs sm:text-sm text-zinc-300 font-light leading-relaxed">
                            Structuring algorithmic multi-channel ad matrices, scale testing frameworks, conversion rate optimization, and tactical creative optimization assets.
                        </p>
                        <div class="pt-4 flex items-center space-x-1.5 text-xs text-[#ccf799] font-medium tracking-wider uppercase opacity-80 group-hover:opacity-100 transition-opacity">
                            <span>View Live Proof Below</span><span class="transform group-hover:translate-y-0.5 transition-transform text-sm">↓</span>
                        </div>
                    </div>
                </div>
                <div class="service-card group relative flex flex-col justify-between rounded-lg p-8 overflow-hidden min-h-[300px] md:h-[340px] bg-zinc-900/40 cursor-pointer opacity-0 will-change-transform">
                    <div class="absolute inset-0 z-0 transition-transform duration-700 ease-out group-hover:scale-105 opacity-60">
                        <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=800&auto=format&fit=crop" alt="Academic System Structures" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-black/20"></div>
                    </div>
                    <div class="relative z-10 flex items-center justify-between">
                        <span class="text-[10px] font-mono text-[#ccf799] uppercase tracking-wider bg-black/60 backdrop-blur-md px-3 py-1 rounded-full border border-white/10">04.2 Research Layer</span>
                        <span class="text-[10px] font-mono text-zinc-400">Documentation & Training</span>
                    </div>
                    <div class="relative z-10 space-y-2 max-w-md mt-auto">
                        <h3 class="text-xl sm:text-2xl font-light tracking-tight text-white group-hover:text-[#ccf799] transition-colors">Academic Systems</h3>
                        <p class="text-xs sm:text-sm text-zinc-300 font-light leading-relaxed">
                            Developing institutional training pipelines, curated structural asset resources, and deep documentation systems.
                        </p>
                        <div class="pt-4 flex items-center space-x-1.5 text-xs text-[#ccf799] font-medium tracking-wider uppercase opacity-80 group-hover:opacity-100 transition-opacity">
                            <span>Learn more</span><span class="transform group-hover:translate-x-1 group-hover:-translate-y-0.5 transition-transform text-sm">↗</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- HIGHBRAM PAID ADS PERFORMANCE VAULT (Live ROAS & Campaign Proof) -->
            <div class="mt-8 rounded-2xl bg-zinc-950/80 border border-white/10 p-6 md:p-8 space-y-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-white/5 pb-6">
                    <div>
                        <div class="inline-flex items-center gap-2 text-[10px] font-mono text-[#ccf799] uppercase tracking-widest mb-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#ccf799] animate-pulse"></span>
                            <span>Highbram Verified Performance Data</span>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-light text-white tracking-tight">
                            Live Paid Ads Execution & Verified ROAS
                        </h3>
                        <p class="text-xs text-zinc-400 font-light mt-1">
                            Real account metrics from Meta Ads Manager, showing high-velocity ad spend management, scalable ROAS, and continuous lead conversion volume.
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="text-[11px] font-mono text-[#ccf799] bg-[#ccf799]/10 border border-[#ccf799]/20 px-3 py-1.5 rounded-full">
                            ● Meta Ads Verified
                        </span>
                    </div>
                </div>

                <!-- Metrics Highlights Overview -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="p-4 rounded-xl bg-white/[0.02] border border-white/5">
                        <div class="text-[10px] font-mono text-zinc-500 uppercase tracking-wider">CAMPAIGN FORMAT</div>
                        <div class="text-lg font-semibold text-white mt-1">Meta / FB Ads</div>
                        <div class="text-[11px] text-zinc-400 mt-0.5">Direct Conversion</div>
                    </div>
                    <div class="p-4 rounded-xl bg-white/[0.02] border border-white/5">
                        <div class="text-[10px] font-mono text-zinc-500 uppercase tracking-wider">EXECUTION</div>
                        <div class="text-lg font-semibold text-[#ccf799] mt-1">Real-Time Sync</div>
                        <div class="text-[11px] text-zinc-400 mt-0.5">Budget Scaling</div>
                    </div>
                    <div class="p-4 rounded-xl bg-white/[0.02] border border-white/5">
                        <div class="text-[10px] font-mono text-zinc-500 uppercase tracking-wider">METRICS TRACKED</div>
                        <div class="text-lg font-semibold text-white mt-1">ROAS & CPA</div>
                        <div class="text-[11px] text-zinc-400 mt-0.5">High Conversion Velocity</div>
                    </div>
                    <div class="p-4 rounded-xl bg-white/[0.02] border border-white/5">
                        <div class="text-[10px] font-mono text-zinc-500 uppercase tracking-wider">CREATIVE TESTING</div>
                        <div class="text-lg font-semibold text-emerald-400 mt-1">Multi-Variant</div>
                        <div class="text-[11px] text-zinc-400 mt-0.5">Video & Static Ads</div>
                    </div>
                </div>

                <!-- Performance Screen Captures & Video Proof Grid -->
                <div class="space-y-6">
                    <!-- Top: Video Screen Recordings (Creative OS Browser Shell & Custom Player) -->
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-xs font-mono uppercase tracking-wider text-zinc-400 flex items-center gap-2">
                                <span class="text-[#ccf799]">●</span> Live Ads Manager Dashboard Recordings
                            </h4>
                            <span class="text-[11px] text-zinc-500 font-mono">Interactive Console Proof</span>
                        </div>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            
                            <!-- Video Player Console 01 -->
                            <div class="creative-video-card group rounded-2xl overflow-hidden bg-black/90 border border-white/10 shadow-[0_12px_40px_rgba(0,0,0,0.8)] transition-all duration-500 hover:border-[#ccf799]/40 relative">
                                <!-- Safari/Arc Style Top Window Bar -->
                                <div class="px-4 py-2.5 bg-zinc-900/90 border-b border-white/10 flex items-center justify-between backdrop-blur-md">
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-red-500/80 inline-block"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-yellow-500/80 inline-block"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500/80 inline-block"></span>
                                    </div>
                                    <div class="px-3 py-0.5 rounded-full bg-black/60 border border-white/5 text-[10px] font-mono text-zinc-400 flex items-center gap-1.5 max-w-[240px] truncate">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                        <span>adsmanager.facebook.com/campaigns</span>
                                    </div>
                                    <span class="text-[10px] font-mono text-[#ccf799] tracking-wider uppercase bg-[#ccf799]/10 px-2 py-0.5 rounded">Live Proof 01</span>
                                </div>

                                <!-- Video Screen & Custom Overlays -->
                                <div class="relative aspect-[16/10] bg-black overflow-hidden flex items-center justify-center">
                                    <video id="ads-video-1" class="w-full h-full object-cover" preload="metadata" playsinline>
                                        <source src="{{ asset('assets/Portfolio/Highbram Paid Ads Result-20261125T105819Z-1-001/Highbram Paid Ads Result/VID-20260817-WA0044.mp4') }}" type="video/mp4">
                                    </video>

                                    <!-- Ambient Dark Vignette -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-transparent to-black/20 pointer-events-none transition-opacity duration-300"></div>

                                    <!-- Big Center Floating Play Button (Hides when playing) -->
                                    <button type="button" aria-label="Play recording 01" onclick="toggleCustomVideo('ads-video-1', this)" class="custom-center-play absolute inset-auto z-20 w-16 h-16 rounded-full bg-[#ccf799] text-black flex items-center justify-center shadow-[0_0_30px_rgba(204,247,153,0.5)] transform group-hover:scale-110 active:scale-95 transition-all duration-300 cursor-pointer">
                                        <svg class="w-6 h-6 ml-1 play-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        <svg class="w-6 h-6 pause-icon hidden" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                                    </button>

                                    <!-- Bottom Creative Floating Control Bar -->
                                    <div class="absolute bottom-0 inset-x-0 z-20 p-3 sm:p-4 bg-gradient-to-t from-black via-black/95 to-transparent flex flex-col gap-2">
                                        <!-- Scrubber / Progress Bar -->
                                        <div class="relative w-full h-1 bg-white/20 rounded-full overflow-hidden cursor-pointer group/bar" onclick="seekCustomVideo('ads-video-1', event, this)">
                                            <div id="ads-video-1-progress" class="absolute left-0 top-0 bottom-0 bg-[#ccf799] w-0 transition-all duration-100 rounded-full"></div>
                                        </div>

                                        <div class="flex items-center justify-between text-xs text-white pt-1">
                                            <div class="flex items-center gap-3">
                                                <button type="button" onclick="toggleCustomVideo('ads-video-1')" class="hover:text-[#ccf799] transition-colors p-1">
                                                    <svg class="w-4 h-4 play-state-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                                </button>
                                                <button type="button" onclick="toggleMuteVideo('ads-video-1', this)" class="hover:text-[#ccf799] transition-colors p-1 text-zinc-400 hover:text-white">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/></svg>
                                                </button>
                                                <span id="ads-video-1-timer" class="font-mono text-[11px] text-zinc-400">0:00 / 0:19</span>
                                            </div>

                                            <div class="flex items-center gap-3">
                                                <span class="text-[10px] font-mono text-zinc-400 hidden sm:inline-block">14 Leads • $3.55 CPL</span>
                                                <button type="button" onclick="fullscreenVideo('ads-video-1')" class="hover:text-[#ccf799] transition-colors p-1 text-zinc-400 hover:text-white">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Footer Quick Stats -->
                                <div class="px-4 py-3 bg-zinc-950 border-t border-white/5 flex items-center justify-between text-[11px] font-mono">
                                    <div class="flex items-center gap-2 text-zinc-400">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#ccf799]"></span>
                                        <span>Highbram Paid Campaign Intake</span>
                                    </div>
                                    <div class="text-[#ccf799] font-semibold">$3.55 Cost / Result</div>
                                </div>
                            </div>

                            <!-- Video Player Console 02 -->
                            <div class="creative-video-card group rounded-2xl overflow-hidden bg-black/90 border border-white/10 shadow-[0_12px_40px_rgba(0,0,0,0.8)] transition-all duration-500 hover:border-[#ccf799]/40 relative">
                                <!-- Safari/Arc Style Top Window Bar -->
                                <div class="px-4 py-2.5 bg-zinc-900/90 border-b border-white/10 flex items-center justify-between backdrop-blur-md">
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-red-500/80 inline-block"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-yellow-500/80 inline-block"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500/80 inline-block"></span>
                                    </div>
                                    <div class="px-3 py-0.5 rounded-full bg-black/60 border border-white/5 text-[10px] font-mono text-zinc-400 flex items-center gap-1.5 max-w-[240px] truncate">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                        <span>adsmanager.facebook.com/performance</span>
                                    </div>
                                    <span class="text-[10px] font-mono text-[#ccf799] tracking-wider uppercase bg-[#ccf799]/10 px-2 py-0.5 rounded">Live Proof 02</span>
                                </div>

                                <!-- Video Screen & Custom Overlays -->
                                <div class="relative aspect-[16/10] bg-black overflow-hidden flex items-center justify-center">
                                    <video id="ads-video-2" class="w-full h-full object-cover" preload="metadata" playsinline>
                                        <source src="{{ asset('assets/Portfolio/Highbram Paid Ads Result-20261125T105819Z-1-001/Highbram Paid Ads Result/VID-20260817-WA0046.mp4') }}" type="video/mp4">
                                    </video>

                                    <!-- Ambient Dark Vignette -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-transparent to-black/20 pointer-events-none transition-opacity duration-300"></div>

                                    <!-- Big Center Floating Play Button (Hides when playing) -->
                                    <button type="button" aria-label="Play recording 02" onclick="toggleCustomVideo('ads-video-2', this)" class="custom-center-play absolute inset-auto z-20 w-16 h-16 rounded-full bg-[#ccf799] text-black flex items-center justify-center shadow-[0_0_30px_rgba(204,247,153,0.5)] transform group-hover:scale-110 active:scale-95 transition-all duration-300 cursor-pointer">
                                        <svg class="w-6 h-6 ml-1 play-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        <svg class="w-6 h-6 pause-icon hidden" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                                    </button>

                                    <!-- Bottom Creative Floating Control Bar -->
                                    <div class="absolute bottom-0 inset-x-0 z-20 p-3 sm:p-4 bg-gradient-to-t from-black via-black/95 to-transparent flex flex-col gap-2">
                                        <!-- Scrubber / Progress Bar -->
                                        <div class="relative w-full h-1 bg-white/20 rounded-full overflow-hidden cursor-pointer group/bar" onclick="seekCustomVideo('ads-video-2', event, this)">
                                            <div id="ads-video-2-progress" class="absolute left-0 top-0 bottom-0 bg-[#ccf799] w-0 transition-all duration-100 rounded-full"></div>
                                        </div>

                                        <div class="flex items-center justify-between text-xs text-white pt-1">
                                            <div class="flex items-center gap-3">
                                                <button type="button" onclick="toggleCustomVideo('ads-video-2')" class="hover:text-[#ccf799] transition-colors p-1">
                                                    <svg class="w-4 h-4 play-state-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                                </button>
                                                <button type="button" onclick="toggleMuteVideo('ads-video-2', this)" class="hover:text-[#ccf799] transition-colors p-1 text-zinc-400 hover:text-white">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/></svg>
                                                </button>
                                                <span id="ads-video-2-timer" class="font-mono text-[11px] text-zinc-400">0:00 / 0:28</span>
                                            </div>

                                            <div class="flex items-center gap-3">
                                                <span class="text-[10px] font-mono text-zinc-400 hidden sm:inline-block">7 Leads • $1.43 CPL</span>
                                                <button type="button" onclick="fullscreenVideo('ads-video-2')" class="hover:text-[#ccf799] transition-colors p-1 text-zinc-400 hover:text-white">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Footer Quick Stats -->
                                <div class="px-4 py-3 bg-zinc-950 border-t border-white/5 flex items-center justify-between text-[11px] font-mono">
                                    <div class="flex items-center gap-2 text-zinc-400">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#ccf799]"></span>
                                        <span>Performance Scale Optimization</span>
                                    </div>
                                    <div class="text-[#ccf799] font-semibold">$1.43 Cost / Result</div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Bottom: Performance Screenshots Grid -->
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="text-xs font-mono uppercase tracking-wider text-zinc-400 flex items-center gap-2">
                                <span class="text-[#ccf799]">●</span> Client ROAS & Spend Result Snapshots
                            </h4>
                            <span class="text-[11px] text-zinc-500 font-mono">Actual Campaign Returns</span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-[4/5]">
                                <img src="{{ asset('assets/Portfolio/Highbram Paid Ads Result-20261125T105819Z-1-001/Highbram Paid Ads Result/IMG-20260817-WA0029.jpg') }}" alt="Ads Result 1" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-2 flex items-end">
                                    <span class="text-[10px] text-[#ccf799] font-mono">ROAS Breakdown</span>
                                </div>
                            </div>
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-[4/5]">
                                <img src="{{ asset('assets/Portfolio/Highbram Paid Ads Result-20261125T105819Z-1-001/Highbram Paid Ads Result/IMG-20260817-WA0034.jpg') }}" alt="Ads Result 2" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-2 flex items-end">
                                    <span class="text-[10px] text-[#ccf799] font-mono">Campaign Metrics</span>
                                </div>
                            </div>
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-[4/5]">
                                <img src="{{ asset('assets/Portfolio/Highbram Paid Ads Result-20261125T105819Z-1-001/Highbram Paid Ads Result/IMG-20260817-WA0035.jpg') }}" alt="Ads Result 3" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-2 flex items-end">
                                    <span class="text-[10px] text-[#ccf799] font-mono">Purchase Value</span>
                                </div>
                            </div>
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-[4/5]">
                                <img src="{{ asset('assets/Portfolio/Highbram Paid Ads Result-20261125T105819Z-1-001/Highbram Paid Ads Result/IMG-20260817-WA0036.jpg') }}" alt="Ads Result 4" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-2 flex items-end">
                                    <span class="text-[10px] text-[#ccf799] font-mono">Cost Per Result</span>
                                </div>
                            </div>
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-[4/5]">
                                <img src="{{ asset('assets/Portfolio/Highbram Paid Ads Result-20261125T105819Z-1-001/Highbram Paid Ads Result/IMG-20260817-WA0038.jpg') }}" alt="Ads Result 5" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-2 flex items-end">
                                    <span class="text-[10px] text-[#ccf799] font-mono">Scale Spend</span>
                                </div>
                            </div>
                            <div class="group relative rounded-xl overflow-hidden border border-white/10 bg-zinc-900 aspect-[4/5]">
                                <img src="{{ asset('assets/Portfolio/Highbram Paid Ads Result-20261125T105819Z-1-001/Highbram Paid Ads Result/IMG-20260817-WA0040.jpg') }}" alt="Ads Result 6" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-2 flex items-end">
                                    <span class="text-[10px] text-[#ccf799] font-mono">Conversion Velocity</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ENGINE SCRIPT: HIGH RETENTION SCROLL TRIGGER EXECUTION -->
<script>
    function openServiceField(targetId) {
        const container = document.getElementById('animated-breakout-container');
        const target = document.getElementById(targetId);
        if (!container || !target) return;

        container.classList.remove('hidden');
        document.querySelectorAll('.service-module-row').forEach(row => {
            row.classList.add('hidden');
        });
        target.classList.remove('hidden');

        // Ensure header and cards inside the opened field are immediately visible
        target.querySelectorAll('.service-header, .service-card').forEach(el => {
            el.classList.remove('opacity-0');
            el.style.opacity = '1';
            el.style.transform = 'none';
        });

        setTimeout(() => {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 40);
    }

    function closeServiceField() {
        const container = document.getElementById('animated-breakout-container');
        if (container) container.classList.add('hidden');
        document.querySelectorAll('.service-module-row').forEach(row => row.classList.add('hidden'));
    }

    document.addEventListener("DOMContentLoaded", () => {
        if (window.location.hash) {
            const hashId = window.location.hash.slice(1);
            if (['web-design-breakdown', 'graphic-design-breakdown', 'app-development-breakdown', 'marketing-breakdown'].includes(hashId)) {
                openServiceField(hashId);
            }
        }
        // These cards and headers are opacity-0 in the markup and only become
        // visible when the animation below runs. If GSAP did not load — blocked
        // or slow CDN, offline, an ad blocker — or the visitor asked for reduced
        // motion, show them immediately instead of leaving the section blank.
        const revealTargets = document.querySelectorAll('.service-card, .service-header');
        const revealNow = () => revealTargets.forEach(el => el.classList.remove('opacity-0'));

        if (!window.gsap || !window.ScrollTrigger ||
            window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            revealNow();

            return;
        }

        // Register ScrollTrigger Plugin securely
        gsap.registerPlugin(ScrollTrigger);

        // Loop through each distinct service block layer
        const rows = document.querySelectorAll('.service-module-row');

        rows.forEach((row) => {
            const header = row.querySelector('.service-header');
            const cards = row.querySelectorAll('.service-card');

            // 1. Header Line Fade-In Matrix (Shifts right elegantly)
            gsap.fromTo(header, 
                { opacity: 0, x: -30 },
                { 
                    opacity: 1, 
                    x: 0, 
                    duration: 0.8, 
                    ease: "power2.out",
                    scrollTrigger: {
                        trigger: row,
                        start: "top 85%", // Triggers slightly before entry
                        toggleActions: "play none none none"
                    }
                }
            );

            // 2. Parallel Cards Cinematic Entry (Reveals upwards with subtle perspective distortion)
            gsap.fromTo(cards, 
                { 
                    opacity: 0, 
                    y: 70, 
                    rotationX: -12,
                    scale: 0.96 
                },
                { 
                    opacity: 1, 
                    y: 0, 
                    rotationX: 0,
                    scale: 1,
                    duration: 1.1, 
                    stagger: 0.22, // High-end continuous sequence delay
                    ease: "power4.out",
                    scrollTrigger: {
                        trigger: row,
                        start: "top 80%",
                        toggleActions: "play none none none"
                    }
                }
            );
        });
    });

    // Custom Creative Video Console Controller
    function toggleCustomVideo(videoId, triggerBtn) {
        const video = document.getElementById(videoId);
        if (!video) return;

        const container = video.closest('.creative-video-card');
        const playCenterBtn = container.querySelector('.custom-center-play');
        const playIcon = playCenterBtn?.querySelector('.play-icon');
        const pauseIcon = playCenterBtn?.querySelector('.pause-icon');
        const bottomPlayIcon = container.querySelector('.play-state-icon');

        if (video.paused) {
            // Pause any other playing video for a clean experience
            document.querySelectorAll('.creative-video-card video').forEach(v => {
                if (v !== video && !v.paused) v.pause();
            });

            video.play();
            if (playIcon) playIcon.classList.add('hidden');
            if (pauseIcon) pauseIcon.classList.remove('hidden');
            if (playCenterBtn) playCenterBtn.classList.add('opacity-0', 'pointer-events-none');
            if (bottomPlayIcon) {
                bottomPlayIcon.innerHTML = '<path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>';
            }
        } else {
            video.pause();
            if (playIcon) playIcon.classList.remove('hidden');
            if (pauseIcon) pauseIcon.classList.add('hidden');
            if (playCenterBtn) playCenterBtn.classList.remove('opacity-0', 'pointer-events-none');
            if (bottomPlayIcon) {
                bottomPlayIcon.innerHTML = '<path d="M8 5v14l11-7z"/>';
            }
        }
    }

    function toggleMuteVideo(videoId, btn) {
        const video = document.getElementById(videoId);
        if (!video) return;
        video.muted = !video.muted;
        if (video.muted) {
            btn.innerHTML = '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/></svg>';
        } else {
            btn.innerHTML = '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/></svg>';
        }
    }

    function seekCustomVideo(videoId, event, progressBar) {
        const video = document.getElementById(videoId);
        if (!video || !video.duration) return;
        const rect = progressBar.getBoundingClientRect();
        const pos = (event.clientX - rect.left) / rect.width;
        video.currentTime = pos * video.duration;
    }

    function fullscreenVideo(videoId) {
        const video = document.getElementById(videoId);
        if (!video) return;
        if (video.requestFullscreen) {
            video.requestFullscreen();
        } else if (video.webkitRequestFullscreen) {
            video.webkitRequestFullscreen();
        }
    }

    // Auto-update timeline and scrubber for custom video cards
    document.addEventListener("DOMContentLoaded", () => {
        ['ads-video-1', 'ads-video-2'].forEach(id => {
            const video = document.getElementById(id);
            if (!video) return;
            const progress = document.getElementById(id + '-progress');
            const timer = document.getElementById(id + '-timer');

            const formatTime = (seconds) => {
                const mins = Math.floor(seconds / 60);
                const secs = Math.floor(seconds % 60);
                return `${mins}:${secs < 10 ? '0' : ''}${secs}`;
            };

            video.addEventListener('timeupdate', () => {
                if (!video.duration) return;
                const pct = (video.currentTime / video.duration) * 100;
                if (progress) progress.style.width = pct + '%';
                if (timer) timer.textContent = `${formatTime(video.currentTime)} / ${formatTime(video.duration)}`;
            });

            video.addEventListener('ended', () => {
                const container = video.closest('.creative-video-card');
                const playCenterBtn = container.querySelector('.custom-center-play');
                const playIcon = playCenterBtn?.querySelector('.play-icon');
                const pauseIcon = playCenterBtn?.querySelector('.pause-icon');
                const bottomPlayIcon = container.querySelector('.play-state-icon');

                if (playIcon) playIcon.classList.remove('hidden');
                if (pauseIcon) pauseIcon.classList.add('hidden');
                if (playCenterBtn) playCenterBtn.classList.remove('opacity-0', 'pointer-events-none');
                if (bottomPlayIcon) bottomPlayIcon.innerHTML = '<path d="M8 5v14l11-7z"/>';
            });
        });
    });
</script>


<section class="w-full bg-black text-white py-24 md:py-36 overflow-hidden font-sans relative select-none">
    <div class="max-w-7xl mx-auto px-6 md:px-12 lg:px-16 space-y-36 md:space-y-48">
        
        <!-- PART 1: HIGH-END WIDE GRID SPLIT (MODIFIED FOR WHITESPACE) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            
            <!-- LEFT COLUMN: WIDE TYPOGRAPHY ARCHITECTURE (2-LINE HEADING FOCUS) -->
            <div class="lg:col-span-7 flex flex-col justify-center space-y-8">
                
                <!-- Expanded 2-Line Heading with Global Breathing Room -->
                <h2 class="text-4xl sm:text-5xl lg:text-[58px] leading-[1.1] tracking-tight font-light text-white max-w-2xl">
                    <span class="italic font-serif text-zinc-300">Better rates</span> than hiring <br class="hidden sm:inline">designers in-house
                </h2>

                <!-- Premium High-Comfort Paragraph -->
                <p class="text-xl md:text-2xl leading-relaxed text-zinc-300 font-normal max-w-xl">
                    Between the cost of hiring, retaining, supporting and growing the careers of designers and creatives, it ends up being <span class="italic font-serif text-white">a lot of money.</span>
                </p>

                <!-- Clean Editorial Description -->
                <p class="text-zinc-500 text-sm md:text-base leading-relaxed max-w-lg font-light">
                    Superside is 20x faster than hiring internally and about half the cost of traditional design agencies. Our people are continuously trained on all the latest tools and processes, so you don't have to be.
                </p>

                <!-- Action Module -->
                <div class="pt-4 flex items-center">
                    <a href="#" class="open-demo-trigger inline-block bg-[#ccf799] text-black text-sm font-bold tracking-wide px-8 py-4 rounded-full transition-all duration-300 hover:bg-[#bfe68a] hover:shadow-xl transform hover:-translate-y-0.5">
                        Book a demo
                    </a>
                </div>
            </div>

            <!-- RIGHT COLUMN: PUSHED TO THE FAR RIGHT BY COL-SPAN ADJUSTMENT -->
            <div class="lg:col-span-5 w-full flex justify-center lg:justify-end items-center lg:pl-12">
                <div class="w-full max-w-[460px] aspect-[4/5] bg-zinc-900 rounded-2xl overflow-hidden border border-white/10 shadow-2xl relative">
                    <!-- Your exact high-end Unsplash image asset -->
                    <img 
                        src="https://images.unsplash.com/photo-1780328766286-23e6cb082cb9?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" 
                        alt="Square One premium design execution workspace asset" 
                        class="w-full h-full object-cover object-center pointer-events-none transform scale-100 hover:scale-105 transition-transform duration-700 ease-out"
                    >
                    <!-- Soft high-end ambient dark layer overlay -->
                    <div class="absolute inset-0 bg-black/10 pointer-events-none"></div>
                </div>
            </div>

        </div>

        <!-- AMBIENT MATRIX LINE -->
        <div class="w-full border-t border-white/10"></div>

        <!-- PART 2: SUCCESS IN NUMBERS (ROI MATRIX) -->
        <div id="roi-trigger-element" class="w-full">
            
            <div class="w-full text-center max-w-2xl mx-auto mb-20 md:mb-28">
                <span class="text-xs md:text-sm font-semibold tracking-[0.25em] uppercase text-neutral-500 block mb-4">
                    Success In Numbers
                </span>
                <h3 class="text-3xl sm:text-4xl md:text-[46px] leading-[1.15] tracking-tight font-normal text-white">
                    The best return on <br><span class="italic font-serif font-light text-neutral-400">your investment</span>
                </h3>
            </div>

            <!-- Balanced Count Grid Layout with Luxury Width Padding -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-20 gap-y-16 items-start">
                
                <!-- Counter Node 01 -->
                <div class="flex flex-col space-y-4 pb-10 border-b border-white/10">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                        <p class="text-sm md:text-base text-neutral-400 max-w-xs leading-relaxed order-2 sm:order-1">
                            Startup, enterprises and mid-market companies trust our network to deliver pixel-perfect creative, at scale.
                        </p>
                        <div class="text-6xl sm:text-7xl md:text-[80px] font-extralight tracking-tighter text-white font-sans order-1 sm:order-2 flex items-center leading-none">
                            <span class="gsap-counter" data-target="500">0</span>+
                        </div>
                    </div>
                </div>

                <!-- Counter Node 02 -->
                <div class="flex flex-col space-y-4 pb-10 border-b border-white/10">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                        <p class="text-sm md:text-base text-neutral-400 max-w-xs leading-relaxed order-2 sm:order-1">
                            AI-powered projects delivered with ~35% more efficiency across teams.
                        </p>
                        <div class="text-6xl sm:text-7xl md:text-[80px] font-extralight tracking-tighter text-white font-sans order-1 sm:order-2 flex items-center leading-none">
                            <span class="gsap-counter" data-target="12">0</span>k+
                        </div>
                    </div>
                </div>

                <!-- Counter Node 03 -->
                <div class="flex flex-col space-y-4 pb-10 border-b border-white/10 md:border-none">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                        <p class="text-sm md:text-base text-neutral-400 max-w-xs leading-relaxed order-2 sm:order-1">
                            Brands see a three-year ROI of 94% on their corporate subscription model.<br>
                            <a href="#" class="text-xs text-white hover:text-[#ccf799] underline transition mt-3 inline-block font-medium tracking-wide">Read more in the Forrester TEI report ↗</a>
                        </p>
                        <div class="text-6xl sm:text-7xl md:text-[80px] font-extralight tracking-tighter text-white font-sans order-1 sm:order-2 flex items-center leading-none">
                            <span class="gsap-counter" data-target="94">0</span>%
                        </div>
                    </div>
                </div>

                <!-- Counter Node 04 -->
                <div class="flex flex-col space-y-4 pb-10 md:pb-0">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                        <p class="text-sm md:text-base text-neutral-400 max-w-xs leading-relaxed order-2 sm:order-1">
                            Brands see a 6-month payback period on their custom service tiers.<br>
                            <a href="#" class="text-xs text-white hover:text-[#ccf799] underline transition mt-3 inline-block font-medium tracking-wide">Read more in the Forrester TEI report ↗</a>
                        </p>
                        <div class="text-6xl sm:text-7xl md:text-[80px] font-extralight tracking-tighter text-white font-sans order-1 sm:order-2 flex items-center whitespace-nowrap leading-none">
                            <span class="gsap-counter" data-target="6">0</span>&nbsp;<span class="text-3xl font-light text-neutral-500 tracking-normal">mo</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>
<!-- START: INVERTED LUXURY SPLIT (IMAGE LEFT / TEXT RIGHT) - PLACED AFTER ROI MATRIX -->
<div class="w-full border-t border-white/10 my-24 md:my-36"></div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center pb-12">
    
    <!-- LEFT COLUMN: IMAGE ASSET (SAME ASPECT RATIO, PRECISELY ALIGNED LEFT) -->
    <div class="lg:col-span-5 w-full flex justify-center lg:justify-start items-center lg:pr-12 order-2 lg:order-1">
        <div class="w-full max-w-[460px] aspect-[4/5] bg-zinc-900 rounded-2xl overflow-hidden border border-white/10 shadow-2xl relative">
            <!-- Your exact high-end keyboard/workspace Unsplash asset -->
            <img 
                src="https://images.unsplash.com/photo-1541807084-5c52b6b3adef?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" 
                alt="Square One premium engineering hardware asset" 
                class="w-full h-full object-cover object-center pointer-events-none transform scale-100 hover:scale-105 transition-transform duration-700 ease-out"
            >
            <!-- Ambient premium dark layer overlay -->
            <div class="absolute inset-0 bg-black/10 pointer-events-none"></div>
        </div>
    </div>

    <!-- RIGHT COLUMN: OPEN TYPOGRAPHY ARCHITECTURE (SHIFTED RIGHT) -->
    <div class="lg:col-span-7 flex flex-col justify-center space-y-8 order-1 lg:order-2">
        
        <!-- Expanded 2-Line Inverse Heading -->
        <h2 class="text-4xl sm:text-5xl lg:text-[58px] leading-[1.1] tracking-tight font-light text-white max-w-2xl">
            Streamlined pipelines <br class="hidden sm:inline">built for <span class="italic font-serif text-zinc-300">unmatched speed</span>
        </h2>

        <!-- Premium High-Comfort Paragraph -->
        <p class="text-xl md:text-2xl leading-relaxed text-zinc-300 font-normal max-w-xl">
            By embedding dedicated engineering nodes directly into your operations, we eliminate traditional friction points so your product evolves <span class="italic font-serif text-white">much faster.</span>
        </p>

        <!-- Clean Editorial Description -->
        <p class="text-zinc-500 text-sm md:text-base leading-relaxed max-w-lg font-light">
            No endless standups, no communication decay. We deploy native code architectures alongside pixel-perfect assets to maintain absolute deployment precision from day one.
        </p>

        <!-- Action Module -->
        <div class="pt-4 flex items-center">
            <a href="#" class="open-demo-trigger inline-block bg-[#ccf799] text-black text-sm font-bold tracking-wide px-8 py-4 rounded-full transition-all duration-300 hover:bg-[#bfe68a] hover:shadow-lg transform hover:-translate-y-0.5">
                Optimize your stack
            </a>
        </div>
    </div>

</div>
<!-- END: INVERTED LUXURY SPLIT -->
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        if (typeof gsap !== "undefined" && typeof ScrollTrigger !== "undefined") {
            gsap.registerPlugin(ScrollTrigger);

            gsap.utils.toArray(".gsap-counter").forEach(function (counter) {
                var targetValue = parseInt(counter.getAttribute("data-target"), 10);
                
                gsap.fromTo(counter, 
                    { textContent: 0 }, 
                    {
                        textContent: targetValue,
                        duration: 2.2,
                        ease: "power2.out",
                        snap: { textContent: 1 }, 
                        scrollTrigger: {
                            trigger: "#roi-trigger-element",
                            start: "top 80%", 
                            toggleActions: "play none none none"
                        }
                    }
                );
            });
        }
    });
</script>

<section class="w-full bg-[#F4F4F4] text-black py-24 px-6 sm:px-12 lg:px-24 border-t border-zinc-200">
    <div class="max-w-7xl mx-auto">
        
        <!-- FAQ HEADER -->
        <div class="mb-16 text-left space-y-2">
            <span class="text-xs font-bold tracking-[0.25em] uppercase text-zinc-500 block">FAQS</span>
            <h2 class="text-4xl sm:text-5xl lg:text-6xl font-normal tracking-tight text-black leading-none">
                Frequently asked <span class="italic font-serif font-light text-zinc-600">questions</span>
            </h2>
        </div>

        <!-- FAQ TWO-COLUMN GRID -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-16 xl:gap-x-24 items-start">
            
            <!-- LEFT COLUMN: CORE SERVICE & CAPABILITIES -->
            <div class="space-y-0 w-full divide-y divide-zinc-300/80 border-t border-b border-zinc-300/80">
                
                <!-- FAQ 1 -->
                <div class="faq-item group py-6">
                    <button class="faq-trigger w-full flex justify-between items-center text-left focus:outline-none" aria-expanded="false">
                        <span class="text-base sm:text-lg font-medium tracking-tight text-neutral-900 group-hover:text-zinc-600 transition-colors duration-200">What exactly does Square One cover under "Design & Code"?</span>
                        <span class="faq-icon text-xl font-light text-zinc-400 ml-4 transform transition-transform duration-300 shrink-0">+</span>
                    </button>
                    <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                        <p class="pt-4 text-sm sm:text-base text-zinc-600 font-normal leading-relaxed">
                            Unlike traditional agencies that only hand over Figma files, Square One bridges the gap completely. We cover high-end UI/UX design, brand identity, motion graphics, and premium frontend development (including custom React, Next.js, Tailwind CSS, and Webflow deployments). You get production-ready code alongside pixel-perfect design.
                        </p>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="faq-item group py-6">
                    <button class="faq-trigger w-full flex justify-between items-center text-left focus:outline-none" aria-expanded="false">
                        <span class="text-base sm:text-lg font-medium tracking-tight text-neutral-900 group-hover:text-zinc-600 transition-colors duration-200">How do the revision cycles work?</span>
                        <span class="faq-icon text-xl font-light text-zinc-400 ml-4 transform transition-transform duration-300 shrink-0">+</span>
                    </button>
                    <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                        <p class="pt-4 text-sm sm:text-base text-zinc-600 font-normal leading-relaxed">
                            We believe friction slows down growth. Revisions are continuous and systematically prioritized through your dedicated Slack channel or dashboard. Once a sprint draft is delivered, you can drop inline comments, and our nodes iterate instantly. There are no corporate protocols or extra invoices for refinement loops.
                        </p>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="faq-item group py-6">
                    <button class="faq-trigger w-full flex justify-between items-center text-left focus:outline-none" aria-expanded="false">
                        <span class="text-base sm:text-lg font-medium tracking-tight text-neutral-900 group-hover:text-zinc-600 transition-colors duration-200">What tech stacks and design frameworks do you support?</span>
                        <span class="faq-icon text-xl font-light text-zinc-400 ml-4 transform transition-transform duration-300 shrink-0">+</span>
                    </button>
                    <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                        <p class="pt-4 text-sm sm:text-base text-zinc-600 font-normal leading-relaxed">
                            For design, we are native to Figma, Adobe Creative Suite, and advanced 3D tooling like Blender/Spline. On the engineering side, we specialize in high-performance Web-vitals: Next.js, React, Tailwind CSS, GSAP for premium animations, and native clean JavaScript setups.
                        </p>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="faq-item group py-6">
                    <button class="faq-trigger w-full flex justify-between items-center text-left focus:outline-none" aria-expanded="false">
                        <span class="text-base sm:text-lg font-medium tracking-tight text-neutral-900 group-hover:text-zinc-600 transition-colors duration-200">How fast can we onboard and see the first deliverables?</span>
                        <span class="faq-icon text-xl font-light text-zinc-400 ml-4 transform transition-transform duration-300 shrink-0">+</span>
                    </button>
                    <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                        <p class="pt-4 text-sm sm:text-base text-zinc-600 font-normal leading-relaxed">
                            Onboarding takes less than 48 hours. Right after your kick-off call, we set up your dedicated pipeline channels, digest your existing brand guidelines or asset banks, and activate the design sprint. First-look high-fidelity concepts or wireframes are typically ready within 3 to 4 business days.
                        </p>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: PRICING, VALUE & OPERATION LOGISTICS -->
            <div class="space-y-0 w-full divide-y divide-zinc-300/80 border-t border-b border-zinc-300/80 mt-12 lg:mt-0">
                
                <!-- FAQ 5 -->
                <div class="faq-item group py-6">
                    <button class="faq-trigger w-full flex justify-between items-center text-left focus:outline-none" aria-expanded="false">
                        <span class="text-base sm:text-lg font-medium tracking-tight text-neutral-900 group-hover:text-zinc-600 transition-colors duration-200">Why is this better than hiring in-house design engineers?</span>
                        <span class="faq-icon text-xl font-light text-zinc-400 ml-4 transform transition-transform duration-300 shrink-0">+</span>
                    </button>
                    <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                        <p class="pt-4 text-sm sm:text-base text-zinc-600 font-normal leading-relaxed">
                            Hiring a senior UI/UX designer and a premium frontend developer costs upwards of $200k/year combined, not including onboarding friction, benefits, and management overhead. Square One gives you a fully managed, multi-disciplinary squad (designers, copywriters, and developers) for a fraction of that cost, instantly scalable.
                        </p>
                    </div>
                </div>

                <!-- FAQ 6 -->
                <div class="faq-item group py-6">
                    <button class="faq-trigger w-full flex justify-between items-center text-left focus:outline-none" aria-expanded="false">
                        <span class="text-base sm:text-lg font-medium tracking-tight text-neutral-900 group-hover:text-zinc-600 transition-colors duration-200">What happens if my design or deployment volume fluctuates?</span>
                        <span class="faq-icon text-xl font-light text-zinc-400 ml-4 transform transition-transform duration-300 shrink-0">+</span>
                    </button>
                    <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                        <p class="pt-4 text-sm sm:text-base text-zinc-600 font-normal leading-relaxed">
                            We don't believe in "use it or lose it" retainers. Our model is built to scale alongside your product roadmap cycles. If you have a slow month, your unused operational flex budget automatically rolls over for up to 3 months, ensuring your investment is always translated directly into asset equity.
                        </p>
                    </div>
                </div>

                <!-- FAQ 7 -->
                <div class="faq-item group py-6">
                    <button class="faq-trigger w-full flex justify-between items-center text-left focus:outline-none" aria-expanded="false">
                        <span class="text-base sm:text-lg font-medium tracking-tight text-neutral-900 group-hover:text-zinc-600 transition-colors duration-200">What is a Project Booster and when should we use it?</span>
                        <span class="faq-icon text-xl font-light text-zinc-400 ml-4 transform transition-transform duration-300 shrink-0">+</span>
                    </button>
                    <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                        <p class="pt-4 text-sm sm:text-base text-zinc-600 font-normal leading-relaxed">
                            A Project Booster is an on-demand velocity inject mechanism. If you are approaching a major funding announcement, product launch, or seasonal campaign drop and need immediate short-term bandwidth, a Booster adds secondary execution nodes to your pipeline without forcing you to change your baseline subscription tier.
                        </p>
                    </div>
                </div>

                <!-- FAQ 8 -->
                <div class="faq-item group py-6">
                    <button class="faq-trigger w-full flex justify-between items-center text-left focus:outline-none" aria-expanded="false">
                        <span class="text-base sm:text-lg font-medium tracking-tight text-neutral-900 group-hover:text-zinc-600 transition-colors duration-200">How do you ensure enterprise data security and IP rights?</span>
                        <span class="faq-icon text-xl font-light text-zinc-400 ml-4 transform transition-transform duration-300 shrink-0">+</span>
                    </button>
                    <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                        <p class="pt-4 text-sm sm:text-base text-zinc-600 font-normal leading-relaxed">
                            100% of all code structures, source files, asset nodes, and custom elements developed by Square One are owned exclusively by you from the exact millisecond they are compiled. We operate on enterprise-grade secure internal environments and strictly adhere to non-disclosure protocols across all client ecosystems.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const faqTriggers = document.querySelectorAll(".faq-trigger");

        faqTriggers.forEach(trigger => {
            trigger.addEventListener("click", () => {
                const item = trigger.closest(".faq-item");
                const content = item.querySelector(".faq-content");
                const icon = item.querySelector(".faq-icon");
                const isExpanded = trigger.getAttribute("aria-expanded") === "true";

                // Toggle logic
                if (!isExpanded) {
                    content.style.maxHeight = content.scrollHeight + "px";
                    trigger.setAttribute("aria-expanded", "true");
                    icon.textContent = "—";
                    icon.classList.add("rotate-180");
                } else {
                    content.style.maxHeight = "0px";
                    trigger.setAttribute("aria-expanded", "false");
                    icon.textContent = "+";
                    icon.classList.remove("rotate-180");
                }
            });
        });
    });

    // Custom Creative Video Console Controller
    function toggleCustomVideo(videoId, triggerBtn) {
        const video = document.getElementById(videoId);
        if (!video) return;

        const container = video.closest('.creative-video-card');
        const playCenterBtn = container.querySelector('.custom-center-play');
        const playIcon = playCenterBtn?.querySelector('.play-icon');
        const pauseIcon = playCenterBtn?.querySelector('.pause-icon');
        const bottomPlayIcon = container.querySelector('.play-state-icon');

        if (video.paused) {
            // Pause any other playing video for a clean experience
            document.querySelectorAll('.creative-video-card video').forEach(v => {
                if (v !== video && !v.paused) v.pause();
            });

            video.play();
            if (playIcon) playIcon.classList.add('hidden');
            if (pauseIcon) pauseIcon.classList.remove('hidden');
            if (playCenterBtn) playCenterBtn.classList.add('opacity-0', 'pointer-events-none');
            if (bottomPlayIcon) {
                bottomPlayIcon.innerHTML = '<path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>';
            }
        } else {
            video.pause();
            if (playIcon) playIcon.classList.remove('hidden');
            if (pauseIcon) pauseIcon.classList.add('hidden');
            if (playCenterBtn) playCenterBtn.classList.remove('opacity-0', 'pointer-events-none');
            if (bottomPlayIcon) {
                bottomPlayIcon.innerHTML = '<path d="M8 5v14l11-7z"/>';
            }
        }
    }

    function toggleMuteVideo(videoId, btn) {
        const video = document.getElementById(videoId);
        if (!video) return;
        video.muted = !video.muted;
        if (video.muted) {
            btn.innerHTML = '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/></svg>';
        } else {
            btn.innerHTML = '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/></svg>';
        }
    }

    function seekCustomVideo(videoId, event, progressBar) {
        const video = document.getElementById(videoId);
        if (!video || !video.duration) return;
        const rect = progressBar.getBoundingClientRect();
        const pos = (event.clientX - rect.left) / rect.width;
        video.currentTime = pos * video.duration;
    }

    function fullscreenVideo(videoId) {
        const video = document.getElementById(videoId);
        if (!video) return;
        if (video.requestFullscreen) {
            video.requestFullscreen();
        } else if (video.webkitRequestFullscreen) {
            video.webkitRequestFullscreen();
        }
    }

    // Auto-update timeline and scrubber for custom video cards
    document.addEventListener("DOMContentLoaded", () => {
        ['ads-video-1', 'ads-video-2'].forEach(id => {
            const video = document.getElementById(id);
            if (!video) return;
            const progress = document.getElementById(id + '-progress');
            const timer = document.getElementById(id + '-timer');

            const formatTime = (seconds) => {
                const mins = Math.floor(seconds / 60);
                const secs = Math.floor(seconds % 60);
                return `${mins}:${secs < 10 ? '0' : ''}${secs}`;
            };

            video.addEventListener('timeupdate', () => {
                if (!video.duration) return;
                const pct = (video.currentTime / video.duration) * 100;
                if (progress) progress.style.width = pct + '%';
                if (timer) timer.textContent = `${formatTime(video.currentTime)} / ${formatTime(video.duration)}`;
            });

            video.addEventListener('ended', () => {
                const container = video.closest('.creative-video-card');
                const playCenterBtn = container.querySelector('.custom-center-play');
                const playIcon = playCenterBtn?.querySelector('.play-icon');
                const pauseIcon = playCenterBtn?.querySelector('.pause-icon');
                const bottomPlayIcon = container.querySelector('.play-state-icon');

                if (playIcon) playIcon.classList.remove('hidden');
                if (pauseIcon) pauseIcon.classList.add('hidden');
                if (playCenterBtn) playCenterBtn.classList.remove('opacity-0', 'pointer-events-none');
                if (bottomPlayIcon) bottomPlayIcon.innerHTML = '<path d="M8 5v14l11-7z"/>';
            });
        });
    });
</script>
<!-- END: LUXURY OPEN-WIDTH HERO SPLIT WITH ROI MATRIX -->
    <section id="pre-footer-cta-matrix" class="w-full bg-black text-white py-28 md:py-40 overflow-hidden border-t border-zinc-900 relative flex items-center justify-center">
    
    <div class="absolute inset-0 z-0 pointer-events-none select-none overflow-hidden">
        <img src="{{ asset('assets/img/services_hero1.webp') }}" 
             alt="Creative team workspace synergy texture" 
             class="w-full h-full object-cover object-center opacity-25 brightness-125 contrast-[1.05] filter scale-[1.02]">
        
        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-black"></div>
        <div class="absolute inset-0 bg-radial-gradient from-transparent via-black/30 to-black"></div>
    </div>

    <div class="max-w-5xl mx-auto px-6 md:px-12 lg:px-16 relative z-10 text-center flex flex-col items-center justify-center space-y-12 md:space-y-16">
        
        <div class="space-y-6 max-w-4xl">
            <span class="text-xs md:text-sm font-semibold tracking-[0.3em] uppercase text-zinc-400 block drop-shadow-sm">
                Get Started Instantly
            </span>
            <h2 class="text-4xl sm:text-6xl md:text-[68px] lg:text-[76px] xl:text-[84px] leading-[1.05] tracking-tight font-normal text-white drop-shadow-md">
                Ready to transform <br class="hidden sm:inline">
                your <span class="italic font-serif font-light text-zinc-300">creative velocity?</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-12 sm:gap-24 border-t border-b border-zinc-800/60 py-10 w-full max-w-3xl justify-center">
            <div class="space-y-2 text-center">
                <div class="text-4xl sm:text-5xl md:text-6xl font-normal tracking-tight text-white flex items-baseline justify-center drop-shadow-sm">
                    12-24<span class="text-xl md:text-2xl text-zinc-400 font-light ml-1">hrs</span>
                </div>
                <p class="text-xs md:text-sm text-zinc-400 font-medium tracking-tight uppercase">Average asset delivery velocity</p>
            </div>
            <div class="space-y-2 text-center">
                <div class="text-4xl sm:text-5xl md:text-6xl font-normal tracking-tight text-white drop-shadow-sm">
                    500+
                </div>
                <p class="text-xs md:text-sm text-zinc-400 font-medium tracking-tight uppercase">Global enterprises scaling safely</p>
            </div>
        </div>

        <div class="pt-2">
            <button class="open-demo-trigger inline-flex items-center justify-center px-10 py-5 rounded-full bg-white text-black text-sm md:text-base font-semibold hover:bg-zinc-200 transition-all duration-300 hover:scale-[1.03] shadow-2xl group">
                <span>Book a live platform tour</span>
                <span class="ml-2.5 transform group-hover:translate-x-1 transition-transform duration-300">→</span>
            </button>
        </div>

    </div>
    </section>
    

    <footer id="main-brand-footer" class="w-full bg-black text-white pt-20 pb-12 overflow-hidden border-t border-zinc-900/60">
    <div class="max-w-7xl mx-auto px-6 md:px-12 lg:px-16">
        
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-12 gap-10 md:gap-8 lg:gap-12 pb-16 border-b border-zinc-900">
            
            <div class="col-span-2 md:col-span-4 lg:col-span-4 space-y-5">
                <div class="text-xl font-bold tracking-tight text-white flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-white"></span>
                    <span>Square One</span>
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
                    <li><a href="{{ route('services') }}" class="hover:text-white transition-colors duration-200">Capabilities</a></li>
                    <li><a href="{{ route('ourwork') }}" class="hover:text-white transition-colors duration-200">How it Works</a></li>
                    <li><a href="{{ route('pricing') }}" class="hover:text-white transition-colors duration-200">Pricing Models</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-white transition-colors duration-200">Integrations</a></li>
                </ul>
            </div>

            <div class="col-span-1 md:col-span-2 lg:col-span-2 space-y-4">
                <h4 class="text-xs font-semibold tracking-wider text-zinc-500 uppercase">Solutions</h4>
                <ul class="space-y-2.5 text-xs md:text-sm text-zinc-400">
                    <li><a href="{{ route('services') }}" class="hover:text-white transition-colors duration-200">Enterprise Scale</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-white transition-colors duration-200">Growth Marketing</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-white transition-colors duration-200">Product Design</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-white transition-colors duration-200">For Agencies</a></li>
                </ul>
            </div>

            <div class="col-span-1 md:col-span-2 lg:col-span-2 space-y-4">
                <h4 class="text-xs font-semibold tracking-wider text-zinc-500 uppercase">Resources</h4>
                <ul class="space-y-2.5 text-xs md:text-sm text-zinc-400">
                    <li><a href="{{ route('ourwork') }}" class="hover:text-white transition-colors duration-200">Case Studies</a></li>
                    <li><a href="{{ route('whyus') }}" class="hover:text-white transition-colors duration-200">Design Ops Guides</a></li>
                    <li><a href="{{ route('whyus') }}" class="hover:text-white transition-colors duration-200">Journal & News</a></li>
                    <li><a href="{{ route('whyus') }}" class="hover:text-white transition-colors duration-200">Careers</a></li>
                </ul>
            </div>

            <div class="col-span-1 md:col-span-2 lg:col-span-2 space-y-4">
                <h4 class="text-xs font-semibold tracking-wider text-zinc-500 uppercase">Support</h4>
                <ul class="space-y-2.5 text-xs md:text-sm text-zinc-400">
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors duration-200 text-white font-medium">Contact Us</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors duration-200">Help Desk</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors duration-200">System Status</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors duration-200">Security Vault</a></li>
                </ul>
            </div>

        </div>

        <div class="pt-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 text-[11px] font-medium tracking-tight text-zinc-500">
            
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4">
                <span>&copy; 2026 Square One Technologies Inc. All rights reserved.</span>
                <span class="hidden sm:inline text-zinc-800">|</span>
                <span class="text-zinc-600">Built for speed globally.</span>
            </div>
            
            <div class="flex items-center flex-wrap gap-x-5 gap-y-2 text-zinc-500">
                <a href="#privacy" class="hover:text-zinc-300 transition">Privacy Policy</a>
                <a href="#terms" class="hover:text-zinc-300 transition">Terms of Service</a>
                <a href="#cookies" class="hover:text-zinc-300 transition">Cookie Preferences</a>
                <a href="#trust" class="hover:text-zinc-300 transition">Trust Center</a>
            </div>

        </div>

    </div>
    </footer>

    <script>
        
        document.addEventListener("DOMContentLoaded", () => {
            
          
            const menuOpenBtn = document.getElementById("menu-open-btn");
            const menuCloseBtn = document.getElementById("menu-close-btn");
            const mobileMenu = document.getElementById("mobile-menu");
            const mobileLinks = document.querySelectorAll(".mobile-nav-link");
            const mobileFooter = document.querySelector(".mobile-nav-footer");

            const demoModal = document.getElementById("demo-modal");
            const modalCard = document.getElementById("modal-card");
            const modalCloseBtn = document.getElementById("modal-close-btn");
            const openDemoTriggers = document.querySelectorAll(".open-demo-trigger");

            // ==========================================
            // GSAP TIMELINE 1: MOBILE OVERLAY MENU
            // ==========================================
            const menuTl = gsap.timeline({ paused: true });
            menuTl.set(mobileMenu, { display: "flex" }) 
                  .to(mobileMenu, {
                      opacity: 1,
                      duration: 0.35,
                      ease: "power2.out"
                  })
                  .fromTo(mobileLinks, 
                      { y: 25, opacity: 0 }, 
                      { y: 0, opacity: 1, stagger: 0.08, duration: 0.35, ease: "power2.out" }, 
                      "-=0.15"
                  )
                  .fromTo(mobileFooter, 
                      { y: 15, opacity: 0 }, 
                      { y: 0, opacity: 1, duration: 0.3, ease: "power2.out" }, 
                      "-=0.15"
                  );

            menuOpenBtn.addEventListener("click", () => {
                document.body.style.overflow = "hidden";
                menuTl.play();
            });

            menuCloseBtn.addEventListener("click", () => {
                document.body.style.overflow = "auto";
                menuTl.reverse();
            });

            mobileLinks.forEach(link => {
                link.addEventListener("click", () => {
                    document.body.style.overflow = "auto";
                    menuTl.reverse();
                });
            });

            // ==========================================
            // GSAP TIMELINE 2: PREMIUM BLUR DEMO MODAL
            // ==========================================
            const modalTl = gsap.timeline({ paused: true });
            modalTl.set(demoModal, { display: "flex" })
                   .to(demoModal, {
                       opacity: 1,
                       duration: 0.3,
                       ease: "power1.out"
                   })
                   .fromTo(modalCard, {
                       opacity: 0,
                       y: 35,
                       scale: 0.96
                   }, {
                       opacity: 1,
                       y: 0,
                       scale: 1,
                       duration: 0.4,
                       ease: "power3.out"
                   }, "-=0.15");

            // Bind triggers to open Demo Modal gracefully
            openDemoTriggers.forEach(btn => {
                btn.addEventListener("click", () => {
                    // Agar mobile overlay open ho, toh use foran revert karein bina delay ke
                    if (mobileMenu.style.display === "flex") {
                        menuTl.reverse();
                    }
                    document.body.style.overflow = "hidden"; 
                    modalTl.play();
                });
            });

            // Close Modal Event
            modalCloseBtn.addEventListener("click", () => {
                document.body.style.overflow = "auto";
                modalTl.reverse();
            });

            // Click outside the modal box container to dismiss look
            demoModal.addEventListener("click", (e) => {
                if (e.target === demoModal) {
                    document.body.style.overflow = "auto";
                    modalTl.reverse();
                }
            });
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Graphic Design — Square One</title>
    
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
        <!-- HERO SECTION WITH STUDIO PREVIEW IMAGE -->
        <section class="relative pt-24 pb-16 px-6 md:px-12 border-b border-zinc-900 overflow-hidden">
            <div class="absolute inset-0 z-0 bg-[radial-gradient(ellipse_60%_50%_at_50%_0%,rgba(204,247,153,0.12),rgba(0,0,0,0))] pointer-events-none"></div>
            <div class="max-w-7xl mx-auto relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <a href="{{ route('services') }}" class="inline-flex items-center gap-2 text-xs font-mono text-zinc-400 hover:text-[#ccf799] transition-colors">
                        <span>← Back to All Services</span>
                    </a>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#ccf799]/10 border border-[#ccf799]/20 text-[#ccf799] text-xs font-mono block w-fit">
                        <span>02 // VISUAL ASSETS</span>
                    </div>
                    <h1 class="text-4xl sm:text-5xl md:text-6xl font-light tracking-tight text-white leading-tight">
                        Graphic <span class="italic font-serif text-[#ccf799]">Design</span>
                    </h1>
                    <p class="text-sm sm:text-base text-zinc-400 font-light max-w-2xl leading-relaxed">
                        Logo systems, high-CTR thumbnails, brand banners, custom avatars, and 91+ production social media &amp; brand creatives. Click any design to preview in fullscreen.
                    </p>

                    <!-- Category Filter Pills -->
                    <div class="pt-2 flex items-center flex-wrap gap-2 text-xs font-semibold">
                        <button type="button" class="gfx-filter-btn active bg-[#ccf799] text-black px-4 py-2 rounded-full transition-all duration-300 cursor-pointer" data-cat="all">
                            All Work (32)
                        </button>
                        <button type="button" class="gfx-filter-btn bg-white/5 hover:bg-white/10 text-zinc-300 px-4 py-2 rounded-full border border-white/10 transition-all duration-300 cursor-pointer" data-cat="creatives">
                            Logos &amp; Brand Design (19)
                        </button>
                        <button type="button" class="gfx-filter-btn bg-white/5 hover:bg-white/10 text-zinc-300 px-4 py-2 rounded-full border border-white/10 transition-all duration-300 cursor-pointer" data-cat="banners">
                            Brand Banners (3)
                        </button>
                        <button type="button" class="gfx-filter-btn bg-white/5 hover:bg-white/10 text-zinc-300 px-4 py-2 rounded-full border border-white/10 transition-all duration-300 cursor-pointer" data-cat="thumbnails">
                            Thumbnails (4)
                        </button>
                        <button type="button" class="gfx-filter-btn bg-white/5 hover:bg-white/10 text-zinc-300 px-4 py-2 rounded-full border border-white/10 transition-all duration-300 cursor-pointer" data-cat="avatars">
                            Avatars &amp; Art (6)
                        </button>
                    </div>
                </div>

                <!-- Right: Attractive Graphic Design Hero Visual -->
                <div class="lg:col-span-5">
                    <div class="relative rounded-3xl overflow-hidden border border-white/10 bg-zinc-950 p-2.5 shadow-[0_20px_60px_rgba(0,0,0,0.9)]">
                        <div class="relative rounded-2xl overflow-hidden aspect-[16/10]">
                            <img src="{{ asset('assets/Portfolio/PORTFOLIO/Banners/3.png') }}" alt="Graphic Design Studio Showcase" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-[11px] font-mono">
                                <span class="px-2.5 py-1 rounded-full bg-black/70 backdrop-blur-md text-[#ccf799] border border-white/10">● Brand Identity &amp; Visuals</span>
                                <span class="text-zinc-300 bg-black/60 px-2.5 py-1 rounded-full">32 Designs + 13 Videos</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- GALLERY GRID -->
        <section class="py-16 px-6 md:px-12 bg-black">
            <div class="max-w-7xl mx-auto">
                <div id="gfx-gallery-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                    {{-- 1. Brand Banners --}}
                    @foreach ([
                        ['src' => asset('assets/Portfolio/PORTFOLIO/Banners/1.jpg'), 'title' => 'Digital Brand Identity Banner', 'tag' => 'Brand Banner'],
                        ['src' => asset('assets/Portfolio/PORTFOLIO/Banners/2.jpg'), 'title' => 'Stream & Creator Platform Header', 'tag' => 'Brand Banner'],
                        ['src' => asset('assets/Portfolio/PORTFOLIO/Banners/3.png'), 'title' => 'Dark Mode Esports Banner', 'tag' => 'Brand Banner'],
                    ] as $item)
                        <div class="gfx-card group relative rounded-2xl overflow-hidden border border-white/10 bg-zinc-950 aspect-[4/5] cursor-pointer hover:border-[#ccf799]/50 transition-all duration-300 shadow-lg" data-cat="banners" data-src="{{ $item['src'] }}" data-title="{{ $item['title'] }}" data-tag="{{ $item['tag'] }}" onclick="openGfxLightbox(this)">
                            <img src="{{ $item['src'] }}" alt="{{ $item['title'] }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-3 flex flex-col justify-between">
                                <span class="text-[9px] font-mono uppercase tracking-wider px-2 py-0.5 rounded-full bg-black/70 text-[#ccf799] w-fit border border-white/10">{{ $item['tag'] }}</span>
                                <span class="text-xs font-medium text-white truncate">{{ $item['title'] }}</span>
                            </div>
                        </div>
                    @endforeach

                    {{-- 2. YouTube Thumbnails --}}
                    @foreach ([
                        ['src' => asset('assets/Portfolio/PORTFOLIO/Thumbnails/1.jpeg'), 'title' => 'Gaming Campaign Thumbnail', 'tag' => 'Thumbnail'],
                        ['src' => asset('assets/Portfolio/PORTFOLIO/Thumbnails/2.jpeg'), 'title' => 'Viral Strategy Cover', 'tag' => 'Thumbnail'],
                        ['src' => asset('assets/Portfolio/PORTFOLIO/Thumbnails/3.jpeg'), 'title' => 'Creator Series Layout', 'tag' => 'Thumbnail'],
                        ['src' => asset('assets/Portfolio/PORTFOLIO/Thumbnails/10.jpeg'), 'title' => 'High Retention Visual', 'tag' => 'Thumbnail'],
                    ] as $item)
                        <div class="gfx-card group relative rounded-2xl overflow-hidden border border-white/10 bg-zinc-950 aspect-[4/5] cursor-pointer hover:border-[#ccf799]/50 transition-all duration-300 shadow-lg" data-cat="thumbnails" data-src="{{ $item['src'] }}" data-title="{{ $item['title'] }}" data-tag="{{ $item['tag'] }}" onclick="openGfxLightbox(this)">
                            <img src="{{ $item['src'] }}" alt="{{ $item['title'] }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-3 flex flex-col justify-between">
                                <span class="text-[9px] font-mono uppercase tracking-wider px-2 py-0.5 rounded-full bg-black/70 text-[#ccf799] w-fit border border-white/10">{{ $item['tag'] }}</span>
                                <span class="text-xs font-medium text-white truncate">{{ $item['title'] }}</span>
                            </div>
                        </div>
                    @endforeach

                    {{-- 3. Avatars & Character Art --}}
                    @foreach ([
                        ['src' => asset('assets/Portfolio/PORTFOLIO/PFP & PNG/1.jpg'), 'title' => 'Custom Mascot Avatar #01', 'tag' => 'Avatar & Art'],
                        ['src' => asset('assets/Portfolio/PORTFOLIO/PFP & PNG/2.jpg'), 'title' => 'Custom Mascot Avatar #02', 'tag' => 'Avatar & Art'],
                        ['src' => asset('assets/Portfolio/PORTFOLIO/PFP & PNG/4.jpg'), 'title' => 'Custom Mascot Avatar #03', 'tag' => 'Avatar & Art'],
                        ['src' => asset('assets/Portfolio/PORTFOLIO/PFP & PNG/9.jpg'), 'title' => 'Custom Mascot Avatar #04', 'tag' => 'Avatar & Art'],
                        ['src' => asset('assets/Portfolio/PORTFOLIO/Ch arts/1.jpg'), 'title' => 'Character Illustration #01', 'tag' => 'Avatar & Art'],
                        ['src' => asset('assets/Portfolio/PORTFOLIO/Ch arts/4.jpg'), 'title' => 'Character Illustration #02', 'tag' => 'Avatar & Art'],
                    ] as $item)
                        <div class="gfx-card group relative rounded-2xl overflow-hidden border border-white/10 bg-zinc-950 aspect-[4/5] cursor-pointer hover:border-[#ccf799]/50 transition-all duration-300 shadow-lg" data-cat="avatars" data-src="{{ $item['src'] }}" data-title="{{ $item['title'] }}" data-tag="{{ $item['tag'] }}" onclick="openGfxLightbox(this)">
                            <img src="{{ $item['src'] }}" alt="{{ $item['title'] }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-3 flex flex-col justify-between">
                                <span class="text-[9px] font-mono uppercase tracking-wider px-2 py-0.5 rounded-full bg-black/70 text-[#ccf799] w-fit border border-white/10">{{ $item['tag'] }}</span>
                                <span class="text-xs font-medium text-white truncate">{{ $item['title'] }}</span>
                            </div>
                        </div>
                    @endforeach

                    {{-- 4. 19 Pure Logos & Brand Designs --}}
                    @for ($i = 73; $i <= 91; $i++)
                        @php
                            $num = str_pad($i, 2, '0', STR_PAD_LEFT);
                            $src = asset('assets/img/graphic-designing/images/design-' . $num . '.jpeg');
                        @endphp
                        <div class="gfx-card group relative rounded-2xl overflow-hidden border border-white/10 bg-zinc-950 aspect-[4/5] cursor-pointer hover:border-[#ccf799]/50 transition-all duration-300 shadow-lg" data-cat="creatives" data-src="{{ $src }}" data-title="Brand Creative #{{ $num }}" data-tag="Brand & Social" onclick="openGfxLightbox(this)">
                            <img src="{{ $src }}" alt="Brand Creative {{ $num }}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-3 flex flex-col justify-between">
                                <span class="text-[9px] font-mono uppercase tracking-wider px-2 py-0.5 rounded-full bg-black/70 text-[#ccf799] w-fit border border-white/10">Brand &amp; Social</span>
                                <span class="text-xs font-medium text-white truncate">Creative #{{ $num }}</span>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </section>

        <!-- GRAPHIC DESIGN MOTION & ANIMATION VIDEOS (13 VIDEOS WITH CREATIVE STUDIO PLAYER) -->
        <section class="py-16 px-6 md:px-12 bg-zinc-950/60 border-t border-zinc-900">
            <div class="max-w-7xl mx-auto space-y-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <span class="text-xs font-mono text-[#ccf799] uppercase tracking-widest">● Motion &amp; Graphic Reels</span>
                        <h2 class="text-2xl sm:text-3xl font-light text-white mt-1">
                            Animated Brand <span class="italic font-serif text-zinc-400">Visuals (13)</span>
                        </h2>
                    </div>
                    <span class="text-xs font-mono text-zinc-400">Custom Studio Player</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                    @for ($v = 1; $v <= 13; $v++)
                        @php $vnum = str_pad($v, 2, '0', STR_PAD_LEFT); @endphp
                        <div class="gfx-video-card group rounded-2xl overflow-hidden bg-zinc-950 border border-white/10 shadow-[0_12px_40px_rgba(0,0,0,0.8)] hover:border-[#ccf799]/40 transition-all duration-300 flex flex-col">
                            <div class="px-3.5 py-2 bg-zinc-900/90 border-b border-white/5 flex items-center justify-between">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#ccf799] animate-pulse"></span>
                                    <span class="text-[10px] font-mono text-zinc-300 tracking-wider uppercase">MOTION #{{ $vnum }}</span>
                                </div>
                                <span class="text-[9px] font-mono text-[#ccf799] bg-[#ccf799]/10 border border-[#ccf799]/20 px-2 py-0.5 rounded-full">MP4 HD</span>
                            </div>

                            <div class="relative aspect-[9/16] max-h-[380px] w-full bg-zinc-900 overflow-hidden flex items-center justify-center cursor-pointer" onclick="toggleGfxVideo('gfx-vid-{{ $vnum }}')">
                                <video id="gfx-vid-{{ $vnum }}" src="{{ asset('assets/img/graphic-designing/videos/motion-' . $vnum . '.mp4') }}#t=0.5" preload="none" playsinline loop class="w-full h-full object-cover"></video>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-transparent to-black/20 pointer-events-none"></div>

                                <button type="button" aria-label="Play Motion {{ $vnum }}" class="gfx-center-play absolute z-20 w-14 h-14 rounded-full bg-[#ccf799]/95 text-black flex items-center justify-center shadow-[0_0_30px_rgba(204,247,153,0.5)] ring-4 ring-[#ccf799]/20 group-hover:scale-110 active:scale-95 transition-all duration-300">
                                    <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </button>

                                <div class="absolute bottom-0 inset-x-0 z-20 p-3 bg-gradient-to-t from-black via-black/90 to-transparent flex flex-col gap-2" onclick="event.stopPropagation()">
                                    <div class="relative w-full h-1 bg-white/20 rounded-full overflow-hidden cursor-pointer" onclick="seekGfxVideo('gfx-vid-{{ $vnum }}', event, this)">
                                        <div id="gfx-vid-{{ $vnum }}-progress" class="absolute left-0 top-0 bottom-0 bg-[#ccf799] w-0 transition-all duration-100 rounded-full"></div>
                                    </div>
                                    <div class="flex items-center justify-between text-white text-xs">
                                        <div class="flex items-center gap-2">
                                            <button type="button" onclick="toggleGfxVideo('gfx-vid-{{ $vnum }}')" class="hover:text-[#ccf799] transition-colors p-0.5">
                                                <svg class="w-4 h-4 gfx-bar-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                            </button>
                                            <button type="button" onclick="toggleGfxMute('gfx-vid-{{ $vnum }}', this)" class="text-zinc-400 hover:text-white transition-colors p-0.5">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/></svg>
                                            </button>
                                        </div>
                                        <button type="button" onclick="fullscreenGfxVideo('gfx-vid-{{ $vnum }}')" class="text-zinc-400 hover:text-[#ccf799] transition-colors p-0.5">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </section>

        <script>
            function toggleGfxVideo(id) {
                const v = document.getElementById(id);
                if (!v) return;
                const card = v.closest('.gfx-video-card');
                const center = card.querySelector('.gfx-center-play');
                const bar = card.querySelector('.gfx-bar-icon');
                if (v.paused) {
                    document.querySelectorAll('.gfx-video-card video').forEach(o => {
                        if (o !== v && !o.paused) {
                            o.pause();
                            const c = o.closest('.gfx-video-card');
                            c.querySelector('.gfx-center-play')?.classList.remove('opacity-0', 'pointer-events-none');
                            const b = c.querySelector('.gfx-bar-icon');
                            if (b) b.innerHTML = '<path d="M8 5v14l11-7z"/>';
                        }
                    });
                    if (v.readyState === 0) { v.preload = 'auto'; v.load(); }
                    v.play().catch(() => {});
                    center?.classList.add('opacity-0', 'pointer-events-none');
                    if (bar) bar.innerHTML = '<path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>';
                } else {
                    v.pause();
                    center?.classList.remove('opacity-0', 'pointer-events-none');
                    if (bar) bar.innerHTML = '<path d="M8 5v14l11-7z"/>';
                }
            }
            function toggleGfxMute(id, btn) {
                const v = document.getElementById(id);
                if (!v) return;
                v.muted = !v.muted;
                btn.innerHTML = v.muted
                    ? '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/></svg>'
                    : '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/></svg>';
            }
            function seekGfxVideo(id, e, bar) {
                const v = document.getElementById(id);
                if (!v || !v.duration) return;
                const r = bar.getBoundingClientRect();
                v.currentTime = ((e.clientX - r.left) / r.width) * v.duration;
            }
            function fullscreenGfxVideo(id) {
                const v = document.getElementById(id);
                if (v?.requestFullscreen) v.requestFullscreen();
                else if (v?.webkitRequestFullscreen) v.webkitRequestFullscreen();
            }
            document.addEventListener('DOMContentLoaded', () => {
                if ('IntersectionObserver' in window) {
                    const io = new IntersectionObserver(entries => {
                        entries.forEach(en => {
                            if (en.isIntersecting) {
                                if (en.target.preload === 'none') en.target.preload = 'metadata';
                                io.unobserve(en.target);
                            }
                        });
                    }, { rootMargin: '200px' });
                    document.querySelectorAll('.gfx-video-card video').forEach(v => io.observe(v));
                }
                document.querySelectorAll('.gfx-video-card video').forEach(v => {
                    const p = document.getElementById(v.id + '-progress');
                    v.addEventListener('timeupdate', () => {
                        if (v.duration && p) p.style.width = ((v.currentTime / v.duration) * 100) + '%';
                    });
                });
            });
        </script>

        <!-- FULLSCREEN LIGHTBOX MODAL WITH BACK BUTTON & PREV/NEXT -->
        <div id="gfx-lightbox" class="fixed inset-0 z-[1000] bg-black/95 backdrop-blur-xl hidden flex-col justify-between p-4 md:p-8">
            <div class="w-full max-w-7xl mx-auto flex items-center justify-between border-b border-zinc-800 pb-4">
                <button type="button" onclick="closeGfxLightbox()" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 hover:bg-[#ccf799] hover:text-black text-white text-xs font-semibold transition-all cursor-pointer">
                    <span>← Back to Gallery</span>
                </button>
                <div class="flex items-center gap-3">
                    <span id="gfx-lb-tag" class="text-[10px] font-mono uppercase tracking-wider bg-[#ccf799]/10 text-[#ccf799] border border-[#ccf799]/20 px-3 py-1 rounded-full"></span>
                    <span id="gfx-lb-counter" class="text-xs font-mono text-zinc-400"></span>
                </div>
            </div>

            <div class="relative w-full flex-grow flex items-center justify-center py-4 overflow-hidden">
                <button type="button" onclick="stepGfxLightbox(-1)" class="absolute left-2 md:left-6 z-20 w-11 h-11 rounded-full bg-white/10 hover:bg-[#ccf799] hover:text-black text-white flex items-center justify-center transition cursor-pointer">←</button>
                <img id="gfx-lb-img" src="" alt="Preview" class="max-w-full max-h-[76vh] object-contain rounded-2xl shadow-2xl border border-white/10">
                <button type="button" onclick="stepGfxLightbox(1)" class="absolute right-2 md:right-6 z-20 w-11 h-11 rounded-full bg-white/10 hover:bg-[#ccf799] hover:text-black text-white flex items-center justify-center transition cursor-pointer">→</button>
            </div>

            <div class="w-full max-w-7xl mx-auto flex items-center justify-between border-t border-zinc-800 pt-4 text-xs text-zinc-400">
                <span id="gfx-lb-title" class="text-sm font-medium text-white"></span>
                <span class="hidden sm:inline font-mono">ESC to close · ← → to navigate</span>
            </div>
        </div>

        <script>
            let gfxVisible = [];
            let gfxIdx = 0;

            function openGfxLightbox(card) {
                gfxVisible = Array.from(document.querySelectorAll('.gfx-card')).filter(c => c.style.display !== 'none');
                gfxIdx = Math.max(0, gfxVisible.indexOf(card));
                renderGfxLightbox();
                const lb = document.getElementById('gfx-lightbox');
                lb.classList.remove('hidden');
                lb.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }

            function renderGfxLightbox() {
                const card = gfxVisible[gfxIdx];
                if (!card) return;
                document.getElementById('gfx-lb-img').src = card.dataset.src;
                document.getElementById('gfx-lb-title').textContent = card.dataset.title;
                document.getElementById('gfx-lb-tag').textContent = card.dataset.tag;
                document.getElementById('gfx-lb-counter').textContent = `${gfxIdx + 1} / ${gfxVisible.length}`;
            }

            function stepGfxLightbox(dir) {
                if (!gfxVisible.length) return;
                gfxIdx = (gfxIdx + dir + gfxVisible.length) % gfxVisible.length;
                renderGfxLightbox();
            }

            function closeGfxLightbox() {
                const lb = document.getElementById('gfx-lightbox');
                lb.classList.add('hidden');
                lb.classList.remove('flex');
                document.body.style.overflow = '';
            }

            document.addEventListener('DOMContentLoaded', () => {
                document.querySelectorAll('.gfx-filter-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        document.querySelectorAll('.gfx-filter-btn').forEach(b => {
                            b.classList.remove('active', 'bg-[#ccf799]', 'text-black');
                            b.classList.add('bg-white/5', 'text-zinc-300');
                        });
                        btn.classList.add('active', 'bg-[#ccf799]', 'text-black');
                        btn.classList.remove('bg-white/5', 'text-zinc-300');
                        const cat = btn.dataset.cat;
                        document.querySelectorAll('.gfx-card').forEach(card => {
                            card.style.display = (cat === 'all' || card.dataset.cat === cat) ? 'block' : 'none';
                        });
                    });
                });
                document.addEventListener('keydown', (e) => {
                    const lb = document.getElementById('gfx-lightbox');
                    if (!lb.classList.contains('flex')) return;
                    if (e.key === 'Escape') closeGfxLightbox();
                    if (e.key === 'ArrowRight') stepGfxLightbox(1);
                    if (e.key === 'ArrowLeft') stepGfxLightbox(-1);
                });
            });
        </script>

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

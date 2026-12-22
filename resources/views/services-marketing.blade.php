<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketing & Paid Ads — Square One</title>
    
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
            <div class="max-w-7xl mx-auto relative z-10 space-y-6">
                <a href="{{ route('services') }}" class="inline-flex items-center gap-2 text-xs font-mono text-zinc-400 hover:text-[#ccf799] transition-colors">
                    <span>← Back to All Services</span>
                </a>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#ccf799]/10 border border-[#ccf799]/20 text-[#ccf799] text-xs font-mono block w-fit">
                    <span>06 // SCALING SYSTEMS</span>
                </div>
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-light tracking-tight text-white leading-tight max-w-4xl">
                    Marketing & <span class="italic font-serif text-[#ccf799]">Paid Ads</span>
                </h1>
                <p class="text-sm sm:text-base text-zinc-400 font-light max-w-2xl leading-relaxed">
                    Data-driven paid ads execution, Meta Ads Manager live recordings, and verified ROAS campaign performance.
                </p>
            </div>
        </section>
        <section class="py-16 px-6 md:px-12 bg-black">
            <div class="max-w-7xl mx-auto space-y-12">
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


<script>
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

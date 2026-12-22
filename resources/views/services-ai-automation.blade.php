<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Automation Services — Intelligent Systems & Autonomous Workflows | Square One</title>
    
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

    <main class="w-full flex-1">

        <!-- ==================== A. HERO SECTION ==================== -->
        <section class="relative pt-12 md:pt-20 pb-20 md:pb-28 px-6 md:px-12 overflow-hidden border-b border-zinc-900">
            <!-- Subtle Radial Grid Background -->
            <div class="absolute inset-0 z-0 bg-[radial-gradient(ellipse_80%_80%_at_50%_-20%,rgba(204,247,153,0.12),rgba(255,255,255,0))] pointer-events-none"></div>
            
            <div class="max-w-7xl mx-auto relative z-10">
                <!-- Breadcrumb -->
                <div class="flex items-center gap-2 text-xs font-mono text-zinc-400 mb-8 uppercase tracking-widest">
                    <a href="{{ route('services') }}" class="hover:text-white transition">Services</a>
                    <span>/</span>
                    <span class="text-[#ccf799]">AI Automation Service</span>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
                    <div class="lg:col-span-7 space-y-6">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/5 border border-white/10 text-xs text-white">
                            <span class="w-2 h-2 rounded-full bg-[#ccf799] animate-pulse"></span>
                            <span class="tracking-wide">Autonomous Operations & AI Engineering</span>
                        </div>

                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-light tracking-tight text-white leading-[1.1]">
                            Transform Your Business with <span class="font-serif italic font-normal text-white">Intelligent AI Automation.</span>
                        </h1>

                        <p class="text-base sm:text-lg text-zinc-300 font-light leading-relaxed max-w-2xl">
                            Empower your organization with autonomous voice agents, multi-agent conversational bots, and high-velocity backend workflow integrations that replace repetitive manual overhead with 24/7 self-executing intelligence.
                        </p>

                        <!-- CTA Row -->
                        <div class="pt-4 flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                            <button class="open-demo-trigger px-8 py-4 rounded-full bg-white text-black font-extrabold text-sm hover:bg-neutral-200 transition-all duration-300 shadow-xl hover:scale-[1.02] text-center">
                                Book a Consultation →
                            </button>
                            <a href="#featured-work" class="px-7 py-4 rounded-full bg-white/5 border border-white/15 text-white font-medium text-sm hover:bg-white/10 hover:border-white/30 transition-all duration-300 text-center">
                                Explore Our Work ↗
                            </a>
                        </div>

                        <!-- Highlights Ticker -->
                        <div class="pt-6 grid grid-cols-3 gap-6 border-t border-zinc-900/80">
                            <div>
                                <div class="text-2xl sm:text-3xl font-extrabold text-white">99.4%</div>
                                <div class="text-xs text-zinc-400 mt-0.5">Execution Accuracy</div>
                            </div>
                            <div>
                                <div class="text-2xl sm:text-3xl font-extrabold text-[#ccf799]">10x</div>
                                <div class="text-xs text-zinc-400 mt-0.5">Faster Resolution</div>
                            </div>
                            <div>
                                <div class="text-2xl sm:text-3xl font-extrabold text-white">24/7</div>
                                <div class="text-xs text-zinc-400 mt-0.5">Zero Downtime</div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Visual Composition -->
                    <div class="lg:col-span-5 relative">
                        <div class="video-glow-wrapper rounded-2xl overflow-hidden bg-zinc-950 border border-white/10 p-6 space-y-5 relative z-10">
                            <div class="flex items-center justify-between pb-3 border-b border-zinc-900">
                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full bg-red-500/80 inline-block"></span>
                                    <span class="w-3 h-3 rounded-full bg-yellow-500/80 inline-block"></span>
                                    <span class="w-3 h-3 rounded-full bg-green-500/80 inline-block"></span>
                                    <span class="text-xs font-mono text-zinc-400 ml-2">automation-pipeline.ts</span>
                                </div>
                                <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-[#ccf799]/10 text-[#ccf799] border border-[#ccf799]/20">ACTIVE NODE</span>
                            </div>

                            <!-- Architecture Workflow Visualizer -->
                            <div class="space-y-3 font-mono text-xs">
                                <div class="p-3.5 rounded-lg bg-zinc-900/80 border border-white/5 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-7 h-7 rounded bg-emerald-500/10 text-emerald-400 flex items-center justify-center text-xs font-bold">1</div>
                                        <div>
                                            <div class="text-white font-medium">Inbound Webhook / Voice Call</div>
                                            <div class="text-[11px] text-zinc-500">Twilio / WhatsApp Business API</div>
                                        </div>
                                    </div>
                                    <span class="text-emerald-400 text-[11px]">Synced</span>
                                </div>

                                <div class="p-3.5 rounded-lg bg-zinc-900/80 border border-[#ccf799]/30 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-7 h-7 rounded bg-[#ccf799]/15 text-[#ccf799] flex items-center justify-center text-xs font-bold">2</div>
                                        <div>
                                            <div class="text-white font-medium">Neural Intent & Agent Router</div>
                                            <div class="text-[11px] text-zinc-400">OpenAI LLM + Vector Memory</div>
                                        </div>
                                    </div>
                                    <span class="text-[#ccf799] text-[11px]">Processing</span>
                                </div>

                                <div class="p-3.5 rounded-lg bg-zinc-900/80 border border-white/5 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-7 h-7 rounded bg-blue-500/10 text-blue-400 flex items-center justify-center text-xs font-bold">3</div>
                                        <div>
                                            <div class="text-white font-medium">Autonomous Execution & CRM Sync</div>
                                            <div class="text-[11px] text-zinc-500">n8n / Make / Google Sheets / HubSpot</div>
                                        </div>
                                    </div>
                                    <span class="text-blue-400 text-[11px]">Auto-Committed</span>
                                </div>
                            </div>

                            <div class="pt-2 flex items-center justify-between text-xs text-zinc-400">
                                <span>End-to-end latency: <strong class="text-white">~480ms</strong></span>
                                <span class="text-[#ccf799]">Enterprise SOC2 Guardrails</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== B. AI AUTOMATION SERVICES ==================== -->
        <section class="py-24 px-6 md:px-12 bg-zinc-950/60 border-b border-zinc-900">
            <div class="max-w-7xl mx-auto space-y-16">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                    <div class="space-y-3 max-w-2xl">
                        <span class="text-xs font-mono uppercase tracking-widest text-[#ccf799]">01 // CORE CAPABILITIES</span>
                        <h2 class="text-3xl sm:text-4xl md:text-5xl font-light tracking-tight text-white">
                            Intelligent Services Engineered for <span class="font-serif italic text-zinc-300">Scale</span>
                        </h2>
                        <p class="text-sm sm:text-base text-zinc-400 font-light leading-relaxed">
                            Each automation module is custom-trained on your business rules, integrated directly into your existing software stack, and rigorously tested for flawless real-world execution.
                        </p>
                    </div>
                    <button class="open-demo-trigger text-xs uppercase tracking-widest font-semibold px-6 py-3 rounded-full bg-white/5 border border-white/10 hover:border-white/30 text-white transition self-start md:self-end">
                        Custom Architecture Scope →
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Service 1: AI Voice Agents -->
                    <div class="glass-card rounded-2xl p-8 flex flex-col justify-between space-y-8 group">
                        <div class="space-y-4">
                            <div class="w-12 h-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-xl text-[#ccf799] group-hover:scale-110 group-hover:bg-[#ccf799] group-hover:text-black transition-all duration-300">
                                🎙️
                            </div>
                            <h3 class="text-2xl font-light text-white tracking-tight group-hover:text-[#ccf799] transition-colors">AI Voice Agents</h3>
                            <p class="text-sm text-zinc-300 font-light leading-relaxed">
                                Natural conversational voice agents capable of handling inbound reception, appointment bookings, client triage, and outbound qualification calls with ultra-low latency and human-level nuance.
                            </p>
                        </div>
                        <div class="space-y-3 pt-4 border-t border-white/5 text-xs text-zinc-400">
                            <div class="flex items-center gap-2"><span class="text-[#ccf799]">✔</span> Ultra-low latency voice synthesis (ElevenLabs / Vapi)</div>
                            <div class="flex items-center gap-2"><span class="text-[#ccf799]">✔</span> Automated CRM call logging and sentiment analysis</div>
                            <div class="flex items-center gap-2"><span class="text-[#ccf799]">✔</span> Seamless live operator handoff protocols</div>
                        </div>
                    </div>

                    <!-- Service 2: AI Chatbots -->
                    <div class="glass-card rounded-2xl p-8 flex flex-col justify-between space-y-8 group">
                        <div class="space-y-4">
                            <div class="w-12 h-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-xl text-[#ccf799] group-hover:scale-110 group-hover:bg-[#ccf799] group-hover:text-black transition-all duration-300">
                                💬
                            </div>
                            <h3 class="text-2xl font-light text-white tracking-tight group-hover:text-[#ccf799] transition-colors">AI Chatbots & Conversational Agents</h3>
                            <p class="text-sm text-zinc-300 font-light leading-relaxed">
                                Omnichannel assistants deployed on WhatsApp, web applications, and customer portals. Grounded strictly in your private enterprise documentation to eliminate hallucinations.
                            </p>
                        </div>
                        <div class="space-y-3 pt-4 border-t border-white/5 text-xs text-zinc-400">
                            <div class="flex items-center gap-2"><span class="text-[#ccf799]">✔</span> RAG architecture over internal knowledge bases</div>
                            <div class="flex items-center gap-2"><span class="text-[#ccf799]">✔</span> Multi-language instant customer resolution</div>
                            <div class="flex items-center gap-2"><span class="text-[#ccf799]">✔</span> Real-time order lookup & account actions</div>
                        </div>
                    </div>

                    <!-- Service 3: AI Workflow Automation -->
                    <div class="highlight-glow-card rounded-2xl p-8 flex flex-col justify-between space-y-8 group">
                        <div class="space-y-4">
                            <div class="w-12 h-12 rounded-xl bg-[#ccf799]/15 border border-[#ccf799]/30 flex items-center justify-center text-xl text-[#ccf799] group-hover:scale-110 transition-all duration-300">
                                ⚡
                            </div>
                            <div class="flex items-center justify-between">
                                <h3 class="text-2xl font-light text-white tracking-tight">AI Workflow Automation</h3>
                                <span class="text-[10px] uppercase font-bold tracking-widest px-2.5 py-1 rounded-full bg-[#ccf799] text-black">Flagship</span>
                            </div>
                            <p class="text-sm text-zinc-300 font-light leading-relaxed">
                                High-throughput workflow orchestration built on n8n and Make. Automates complex, multi-system operational handoffs without human intervention.
                            </p>
                        </div>
                        <div class="space-y-3 pt-4 border-t border-white/10 text-xs text-zinc-300">
                            <div class="flex items-center gap-2"><span class="text-[#ccf799]">✔</span> End-to-end data pipeline synchronization</div>
                            <div class="flex items-center gap-2"><span class="text-[#ccf799]">✔</span> Automated document parsing and PDF processing</div>
                            <div class="flex items-center gap-2"><span class="text-[#ccf799]">✔</span> Custom webhook & REST API middleware</div>
                        </div>
                    </div>

                    <!-- Service 4: AI Sales & Lead Generation -->
                    <div class="glass-card rounded-2xl p-8 flex flex-col justify-between space-y-8 group">
                        <div class="space-y-4">
                            <div class="w-12 h-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-xl text-[#ccf799] group-hover:scale-110 group-hover:bg-[#ccf799] group-hover:text-black transition-all duration-300">
                                🎯
                            </div>
                            <h3 class="text-2xl font-light text-white tracking-tight group-hover:text-[#ccf799] transition-colors">AI Sales & Lead Generation</h3>
                            <p class="text-sm text-zinc-300 font-light leading-relaxed">
                                Automated lead enrichment, multi-channel personalized outreach sequences, inbound lead scoring, and instant appointment bookings that accelerate pipeline velocity.
                            </p>
                        </div>
                        <div class="space-y-3 pt-4 border-t border-white/5 text-xs text-zinc-400">
                            <div class="flex items-center gap-2"><span class="text-[#ccf799]">✔</span> Instant lead enrichment from LinkedIn & public web</div>
                            <div class="flex items-center gap-2"><span class="text-[#ccf799]">✔</span> Smart calendar routing (Calendly / Cal.com API)</div>
                            <div class="flex items-center gap-2"><span class="text-[#ccf799]">✔</span> Automated drip follow-ups with contextual memory</div>
                        </div>
                    </div>

                    <!-- Service 5: CRM & Business Automation -->
                    <div class="glass-card rounded-2xl p-8 flex flex-col justify-between space-y-8 group lg:col-span-2">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                            <div class="space-y-4">
                                <div class="w-12 h-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-xl text-[#ccf799] group-hover:scale-110 group-hover:bg-[#ccf799] group-hover:text-black transition-all duration-300">
                                    🔄
                                </div>
                                <h3 class="text-2xl font-light text-white tracking-tight group-hover:text-[#ccf799] transition-colors">CRM & Business Process Automation</h3>
                                <p class="text-sm text-zinc-300 font-light leading-relaxed">
                                    Eliminate double entry and siloed information across HubSpot, Salesforce, Google Sheets, WhatsApp, and proprietary ERPs. Keep team records synchronized in real time.
                                </p>
                            </div>
                            <div class="space-y-3 p-6 rounded-xl bg-black/40 border border-white/5 text-xs text-zinc-300">
                                <div class="font-mono text-zinc-400 uppercase tracking-widest text-[11px] mb-2">Automated Capabilities</div>
                                <div class="flex items-center gap-2"><span class="text-[#ccf799]">✔</span> Automatic deal stage updates & task creation</div>
                                <div class="flex items-center gap-2"><span class="text-[#ccf799]">✔</span> Two-way WhatsApp to CRM communication logs</div>
                                <div class="flex items-center gap-2"><span class="text-[#ccf799]">✔</span> Automatic invoice & receipt reconciliation</div>
                                <div class="flex items-center gap-2"><span class="text-[#ccf799]">✔</span> Cross-departmental Slack / Discord notification dispatchers</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== C. BUSINESS AUTOMATION USE CASES ==================== -->
        <section class="py-24 px-6 md:px-12 border-b border-zinc-900">
            <div class="max-w-7xl mx-auto space-y-16">
                <div class="text-center max-w-3xl mx-auto space-y-4">
                    <span class="text-xs font-mono uppercase tracking-widest text-[#ccf799]">02 // APPLIED WORKFLOWS</span>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-light tracking-tight text-white">
                        Every Repetitive Process, <span class="font-serif italic text-zinc-300">Solved.</span>
                    </h2>
                    <p class="text-sm sm:text-base text-zinc-400 font-light">
                        Discover how Square One deploys production-grade AI pipelines across core business departments.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                    <!-- Use Case 1 -->
                    <div class="p-6 rounded-xl bg-zinc-900/30 border border-white/5 hover:border-white/20 transition-all duration-300 space-y-3">
                        <div class="text-xs font-mono text-[#ccf799]">01 / SUPPORT</div>
                        <h4 class="text-lg font-medium text-white">Customer Support</h4>
                        <p class="text-xs text-zinc-400 font-light leading-relaxed">
                            Autonomously resolves tier-1 and tier-2 tickets, answers recurring FAQs, and escalates edge cases with summarized context to human reps.
                        </p>
                    </div>

                    <!-- Use Case 2 -->
                    <div class="p-6 rounded-xl bg-zinc-900/30 border border-white/5 hover:border-white/20 transition-all duration-300 space-y-3">
                        <div class="text-xs font-mono text-[#ccf799]">02 / PIPELINE</div>
                        <h4 class="text-lg font-medium text-white">Lead Generation</h4>
                        <p class="text-xs text-zinc-400 font-light leading-relaxed">
                            Scrapes, verifies, and scores inbound prospects, checking ICP criteria before routing directly to the right account executive.
                        </p>
                    </div>

                    <!-- Use Case 3 -->
                    <div class="p-6 rounded-xl bg-zinc-900/30 border border-white/5 hover:border-white/20 transition-all duration-300 space-y-3">
                        <div class="text-xs font-mono text-[#ccf799]">03 / TIME MANAGEMENT</div>
                        <h4 class="text-lg font-medium text-white">Appointment Scheduling</h4>
                        <p class="text-xs text-zinc-400 font-light leading-relaxed">
                            Conversational bot checks calendar availability, handles rescheduling, sends SMS reminders, and manages timezone differences.
                        </p>
                    </div>

                    <!-- Use Case 4 -->
                    <div class="p-6 rounded-xl bg-zinc-900/30 border border-white/5 hover:border-white/20 transition-all duration-300 space-y-3">
                        <div class="text-xs font-mono text-[#ccf799]">04 / REVENUE OPS</div>
                        <h4 class="text-lg font-medium text-white">Sales Follow-ups</h4>
                        <p class="text-xs text-zinc-400 font-light leading-relaxed">
                            Sends contextual email and WhatsApp follow-ups based on prospect actions, past proposals, or webinar attendance without human delay.
                        </p>
                    </div>

                    <!-- Use Case 5 -->
                    <div class="p-6 rounded-xl bg-zinc-900/30 border border-white/5 hover:border-white/20 transition-all duration-300 space-y-3">
                        <div class="text-xs font-mono text-[#ccf799]">05 / COMMS</div>
                        <h4 class="text-lg font-medium text-white">Email Communication</h4>
                        <p class="text-xs text-zinc-400 font-light leading-relaxed">
                            Drafts tailored replies, categorizes inbound email inboxes, auto-sorts attachments, and triggers downstream actions instantly.
                        </p>
                    </div>

                    <!-- Use Case 6 -->
                    <div class="p-6 rounded-xl bg-zinc-900/30 border border-white/5 hover:border-white/20 transition-all duration-300 space-y-3">
                        <div class="text-xs font-mono text-[#ccf799]">06 / DATA OPS</div>
                        <h4 class="text-lg font-medium text-white">Data Entry & Management</h4>
                        <p class="text-xs text-zinc-400 font-light leading-relaxed">
                            Extracts structured data from unstructured invoices, PDFs, receipts, and contracts directly into spreadsheets and databases.
                        </p>
                    </div>

                    <!-- Use Case 7 -->
                    <div class="p-6 rounded-xl bg-zinc-900/30 border border-white/5 hover:border-white/20 transition-all duration-300 space-y-3">
                        <div class="text-xs font-mono text-[#ccf799]">07 / SYNC</div>
                        <h4 class="text-lg font-medium text-white">CRM Updates</h4>
                        <p class="text-xs text-zinc-400 font-light leading-relaxed">
                            Captures every client interaction, WhatsApp message, or meeting transcript, updating deal lifecycle stages and metadata automatically.
                        </p>
                    </div>

                    <!-- Use Case 8 -->
                    <div class="p-6 rounded-xl bg-zinc-900/30 border border-white/5 hover:border-white/20 transition-all duration-300 space-y-3">
                        <div class="text-xs font-mono text-[#ccf799]">08 / OPERATIONS</div>
                        <h4 class="text-lg font-medium text-white">Business Workflows</h4>
                        <p class="text-xs text-zinc-400 font-light leading-relaxed">
                            Unifies disconnected SaaS tools through automated triggers, custom webhooks, and fault-tolerant retry mechanisms.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== D. TECHNOLOGIES & INTEGRATIONS ==================== -->
        <section class="py-20 px-6 md:px-12 bg-zinc-950/40 border-b border-zinc-900">
            <div class="max-w-7xl mx-auto space-y-12">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <span class="text-xs font-mono uppercase tracking-widest text-[#ccf799]">03 // INTEGRATION ECOSYSTEM</span>
                        <h3 class="text-2xl sm:text-3xl font-light text-white tracking-tight mt-1">
                            Enterprise-Grade Automation Stack
                        </h3>
                    </div>
                    <p class="text-xs sm:text-sm text-zinc-400 max-w-md font-light">
                        We seamlessly integrate with the world's most powerful AI models, automation engines, and enterprise APIs.
                    </p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-4">
                    <!-- Tech 1: n8n -->
                    <div class="p-5 rounded-xl bg-zinc-900/50 border border-white/5 hover:border-[#ccf799]/40 flex flex-col items-center justify-center text-center space-y-2 group transition-all duration-300">
                        <div class="w-10 h-10 rounded-lg bg-orange-500/10 text-orange-400 font-bold flex items-center justify-center text-sm">n8n</div>
                        <div class="text-xs font-medium text-white">n8n</div>
                        <div class="text-[10px] text-zinc-500">Self-Hosted / Cloud</div>
                    </div>

                    <!-- Tech 2: Make -->
                    <div class="p-5 rounded-xl bg-zinc-900/50 border border-white/5 hover:border-[#ccf799]/40 flex flex-col items-center justify-center text-center space-y-2 group transition-all duration-300">
                        <div class="w-10 h-10 rounded-lg bg-purple-500/10 text-purple-400 font-bold flex items-center justify-center text-sm">Make</div>
                        <div class="text-xs font-medium text-white">Make.com</div>
                        <div class="text-[10px] text-zinc-500">Complex Logic</div>
                    </div>

                    <!-- Tech 3: OpenAI -->
                    <div class="p-5 rounded-xl bg-zinc-900/50 border border-white/5 hover:border-[#ccf799]/40 flex flex-col items-center justify-center text-center space-y-2 group transition-all duration-300">
                        <div class="w-10 h-10 rounded-lg bg-emerald-500/10 text-emerald-400 font-bold flex items-center justify-center text-sm">GPT</div>
                        <div class="text-xs font-medium text-white">OpenAI</div>
                        <div class="text-[10px] text-zinc-500">GPT-4o & Embeddings</div>
                    </div>

                    <!-- Tech 4: Google Sheets -->
                    <div class="p-5 rounded-xl bg-zinc-900/50 border border-white/5 hover:border-[#ccf799]/40 flex flex-col items-center justify-center text-center space-y-2 group transition-all duration-300">
                        <div class="w-10 h-10 rounded-lg bg-green-500/10 text-green-400 font-bold flex items-center justify-center text-sm">Sheets</div>
                        <div class="text-xs font-medium text-white">Google Sheets</div>
                        <div class="text-[10px] text-zinc-500">Data Hub & APIs</div>
                    </div>

                    <!-- Tech 5: WhatsApp API -->
                    <div class="p-5 rounded-xl bg-zinc-900/50 border border-white/5 hover:border-[#ccf799]/40 flex flex-col items-center justify-center text-center space-y-2 group transition-all duration-300">
                        <div class="w-10 h-10 rounded-lg bg-green-600/10 text-green-400 font-bold flex items-center justify-center text-sm">WA</div>
                        <div class="text-xs font-medium text-white">WhatsApp API</div>
                        <div class="text-[10px] text-zinc-500">Cloud Business API</div>
                    </div>

                    <!-- Tech 6: CRM Integrations -->
                    <div class="p-5 rounded-xl bg-zinc-900/50 border border-white/5 hover:border-[#ccf799]/40 flex flex-col items-center justify-center text-center space-y-2 group transition-all duration-300">
                        <div class="w-10 h-10 rounded-lg bg-orange-600/10 text-orange-400 font-bold flex items-center justify-center text-sm">CRM</div>
                        <div class="text-xs font-medium text-white">HubSpot / SF</div>
                        <div class="text-[10px] text-zinc-500">Native 2-Way Sync</div>
                    </div>

                    <!-- Tech 7: Voice AI Platforms -->
                    <div class="p-5 rounded-xl bg-zinc-900/50 border border-white/5 hover:border-[#ccf799]/40 flex flex-col items-center justify-center text-center space-y-2 group transition-all duration-300">
                        <div class="w-10 h-10 rounded-lg bg-blue-500/10 text-blue-400 font-bold flex items-center justify-center text-sm">Voice</div>
                        <div class="text-xs font-medium text-white">Voice AI</div>
                        <div class="text-[10px] text-zinc-500">ElevenLabs & Vapi</div>
                    </div>

                    <!-- Tech 8: Custom REST APIs -->
                    <div class="p-5 rounded-xl bg-zinc-900/50 border border-white/5 hover:border-[#ccf799]/40 flex flex-col items-center justify-center text-center space-y-2 group transition-all duration-300">
                        <div class="w-10 h-10 rounded-lg bg-zinc-700/30 text-white font-bold flex items-center justify-center text-sm">REST</div>
                        <div class="text-xs font-medium text-white">Custom APIs</div>
                        <div class="text-[10px] text-zinc-500">Microservices</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== E. SQUARE ONE — FEATURED AI RECEPTIONIST SHOWCASE ==================== -->
        <section id="featured-work" class="py-24 px-6 md:px-12 bg-black border-b border-zinc-900">
            <div class="max-w-7xl mx-auto space-y-16">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                    <div class="space-y-3 max-w-3xl">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#ccf799]/10 text-[#ccf799] border border-[#ccf799]/20 text-xs font-mono">
                            <span>SQUARE ONE — VOICE AI DEPLOYMENT</span>
                        </div>
                        <h2 class="text-3xl sm:text-4xl md:text-5xl font-light tracking-tight text-white">
                            Autonomous Voice Agent: <span class="font-serif italic text-[#ccf799]">AI Receptionist</span>
                        </h2>
                        <p class="text-sm sm:text-base text-zinc-400 font-light leading-relaxed">
                            Watch our live conversational voice receptionist in action across two real-world demonstrations. Engineered with sub-second speech synthesis and continuous context tracking for natural caller triage, lead qualification, and automated calendar scheduling.
                        </p>
                    </div>

                    <a href="#ai-receptionist-videos" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white text-black font-extrabold text-xs uppercase tracking-wider hover:bg-neutral-200 transition-all self-start md:self-end">
                        <span>Watch Video Demonstrations</span>
                        <span>↓</span>
                    </a>
                </div>

                <!-- AI Receptionist Interface Hero Card -->
                <div class="rounded-3xl overflow-hidden bg-zinc-950 border border-white/10 p-4 md:p-8 shadow-2xl relative">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-6 rounded-2xl overflow-hidden border border-white/5 bg-zinc-900">
                            <img src="{{ asset('assets/img/AI AUTOMATION/ai-receptionist-preview.png') }}" 
                                 alt="AI Receptionist Interface" 
                                 class="w-full h-auto object-cover hover:scale-[1.02] transition-transform duration-500">
                        </div>
                        <div class="lg:col-span-6 space-y-6">
                            <div class="space-y-2">
                                <span class="text-xs font-mono text-[#ccf799] uppercase tracking-wider">Natural Conversational Intelligence</span>
                                <h3 class="text-2xl sm:text-3xl font-light text-white">Zero Latency Caller Handling</h3>
                                <p class="text-sm text-zinc-400 font-light leading-relaxed">
                                    Our AI Receptionist bridges inbound voice channels with business backend operations. It handles customer intake, answers complex business FAQs, schedules appointments in Google Calendar or Cal.com, and logs enriched records directly into your CRM.
                                </p>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-4 border-t border-zinc-900 text-xs">
                                <div class="p-3 rounded-xl bg-white/[0.02] border border-white/5">
                                    <div class="text-[10px] font-mono text-zinc-500 uppercase tracking-wider">RESPONSE TIME</div>
                                    <div class="text-base font-semibold text-[#ccf799] mt-1">&lt; 400ms</div>
                                    <div class="text-[10px] text-zinc-500 mt-0.5">Ultra-low latency</div>
                                </div>
                                <div class="p-3 rounded-xl bg-white/[0.02] border border-white/5">
                                    <div class="text-[10px] font-mono text-zinc-500 uppercase tracking-wider">AVAILABILITY</div>
                                    <div class="text-base font-semibold text-white mt-1">24/7/365</div>
                                    <div class="text-[10px] text-emerald-400 mt-0.5">Always operational</div>
                                </div>
                                <div class="p-3 rounded-xl bg-white/[0.02] border border-white/5 col-span-2 sm:col-span-1">
                                    <div class="text-[10px] font-mono text-zinc-500 uppercase tracking-wider">INTEGRATION</div>
                                    <div class="text-base font-semibold text-white mt-1">CRM + Sync</div>
                                    <div class="text-[10px] text-zinc-500 mt-0.5">HubSpot, Sheets, Cal</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Two Video Demonstrations Side-by-Side -->
                <div id="ai-receptionist-videos" class="space-y-8 pt-8">
                    <div class="text-center space-y-2 max-w-2xl mx-auto">
                        <span class="text-xs font-mono text-[#ccf799] uppercase tracking-widest">LIVE PRODUCTION DEMONSTRATIONS</span>
                        <h3 class="text-2xl sm:text-3xl font-light text-white">Experience Both Real-World Calls</h3>
                        <p class="text-xs sm:text-sm text-zinc-400 font-light">
                            Unedited audio-visual captures showcasing authentic human-to-AI conversation dynamics.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Video Demo 1 -->
                        <div class="video-glow-wrapper rounded-3xl overflow-hidden bg-zinc-950 border border-white/10 p-5 flex flex-col justify-between group">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#ccf799]/10 text-[#ccf799] text-xs font-mono">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#ccf799] animate-pulse"></span>
                                        <span>DEMO 01 — CALLER INTAKE & TRIAGE</span>
                                    </div>
                                    <span class="text-xs font-mono text-zinc-500">Live Recording</span>
                                </div>

                                <div class="relative rounded-2xl overflow-hidden bg-black aspect-video flex items-center justify-center shadow-2xl border border-white/5">
                                    <video id="ai-video-01" class="w-full h-full object-cover rounded-2xl" controls preload="metadata">
                                        <source src="{{ asset('assets/img/AI AUTOMATION/WhatsApp Video 2026-11-25 at 2.02.50 AM.mp4') }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>

                                <div>
                                    <h4 class="text-lg font-medium text-white group-hover:text-[#ccf799] transition-colors">
                                        Inbound Inquiry & Intent Qualification
                                    </h4>
                                    <p class="text-xs text-zinc-400 font-light mt-1.5 leading-relaxed">
                                        Demonstrates real-time conversational response, caller identity verification, query comprehension, and instant resolution of multi-faceted customer questions.
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-2 pt-4 mt-4 border-t border-zinc-900 text-center">
                                <div>
                                    <span class="text-[10px] font-mono text-zinc-500 uppercase block">Speech Latency</span>
                                    <span class="text-xs font-semibold text-[#ccf799]">&lt; 400ms</span>
                                </div>
                                <div>
                                    <span class="text-[10px] font-mono text-zinc-500 uppercase block">Focus</span>
                                    <span class="text-xs font-semibold text-white">Intake Triage</span>
                                </div>
                                <div>
                                    <span class="text-[10px] font-mono text-zinc-500 uppercase block">Engine</span>
                                    <span class="text-xs font-semibold text-emerald-400">Voice LLM</span>
                                </div>
                            </div>
                        </div>

                        <!-- Video Demo 2 -->
                        <div class="video-glow-wrapper rounded-3xl overflow-hidden bg-zinc-950 border border-white/10 p-5 flex flex-col justify-between group">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#ccf799]/10 text-[#ccf799] text-xs font-mono">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#ccf799] animate-pulse"></span>
                                        <span>DEMO 02 — APPOINTMENT SCHEDULING</span>
                                    </div>
                                    <span class="text-xs font-mono text-zinc-500">Live Recording</span>
                                </div>

                                <div class="relative rounded-2xl overflow-hidden bg-black aspect-video flex items-center justify-center shadow-2xl border border-white/5">
                                    <video id="ai-video-02" class="w-full h-full object-cover rounded-2xl" controls preload="metadata">
                                        <source src="{{ asset('assets/img/AI AUTOMATION/WhatsApp Video 2026-11-25 at 2.02.53 AM.mp4') }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>

                                <div>
                                    <h4 class="text-lg font-medium text-white group-hover:text-[#ccf799] transition-colors">
                                        Autonomous Appointment Booking & Calendar Sync
                                    </h4>
                                    <p class="text-xs text-zinc-400 font-light mt-1.5 leading-relaxed">
                                        Features natural back-and-forth dialogue to negotiate appointment times, handle rescheduling, confirm details, and trigger automated webhook calendar entries.
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-2 pt-4 mt-4 border-t border-zinc-900 text-center">
                                <div>
                                    <span class="text-[10px] font-mono text-zinc-500 uppercase block">Speech Latency</span>
                                    <span class="text-xs font-semibold text-[#ccf799]">&lt; 400ms</span>
                                </div>
                                <div>
                                    <span class="text-[10px] font-mono text-zinc-500 uppercase block">Focus</span>
                                    <span class="text-xs font-semibold text-white">Calendar Booking</span>
                                </div>
                                <div>
                                    <span class="text-[10px] font-mono text-zinc-500 uppercase block">Sync</span>
                                    <span class="text-xs font-semibold text-emerald-400">Automated CRM</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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

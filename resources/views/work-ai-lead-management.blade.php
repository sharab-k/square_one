<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI-Powered Lead Management System — Demo Project | Square One</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/index.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

    <style>
        .navbar_heading { font-family: "Montserrat", sans-serif !important; }
        * { font-family: "Inter Tight", sans-serif; }
        :root {
            --bg-black: #000000;
            --text-white: #ffffff;
            --brand-green: #ccf799;
        }
        body {
            background-color: var(--bg-black);
            color: var(--text-white);
        }
        ::-webkit-scrollbar { display: none; }
        .node-card {
            background: linear-gradient(180deg, rgba(24, 24, 27, 0.8) 0%, rgba(12, 12, 14, 0.9) 100%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        .node-card.active {
            border-color: #ccf799;
            box-shadow: 0 0 25px rgba(204, 247, 153, 0.25);
            transform: translateY(-2px);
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
        <!-- HEADER BLOCK -->
        <section class="pt-12 md:pt-16 pb-12 px-6 md:px-12 border-b border-zinc-900">
            <div class="max-w-6xl mx-auto space-y-6">
                <div class="flex items-center gap-2 text-xs font-mono text-zinc-400 uppercase tracking-widest">
                    <a href="{{ route('services.ai-automation') }}" class="hover:text-white transition">AI Automation</a>
                    <span>/</span>
                    <a href="{{ route('services.ai-automation') }}#ai-portfolio-showcase" class="hover:text-white transition">Workflows</a>
                    <span>/</span>
                    <span class="text-[#ccf799]">AI-Powered Lead Management System</span>
                </div>

                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                    <div class="space-y-3 max-w-3xl">
                        <div class="flex items-center gap-3">
                            <span class="text-[10px] font-bold tracking-widest uppercase bg-[#ccf799] text-black px-3 py-1 rounded-full">Square One — Demo Project</span>
                            <span class="text-[10px] font-mono tracking-widest uppercase text-zinc-400 bg-white/10 px-3 py-1 rounded-full">Interactive Workflow</span>
                        </div>
                        <h1 class="text-4xl sm:text-5xl md:text-6xl font-light tracking-tight text-white leading-tight">
                            AI-Powered Lead Management System
                        </h1>
                        <p class="text-base sm:text-lg text-zinc-300 font-light leading-relaxed">
                            An end-to-end simulated workflow automation connecting web lead capture, webhook triggers, neural intent evaluation, Google Sheets database synchronization, and instant CRM dispatch.
                        </p>
                    </div>

                    <button class="open-demo-trigger px-7 py-3.5 rounded-full bg-white text-black font-extrabold text-xs uppercase tracking-wider hover:bg-neutral-200 transition">
                        Deploy Similar Workflow →
                    </button>
                </div>

                <!-- Specs -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-6 border-t border-zinc-900 text-xs">
                    <div>
                        <div class="text-zinc-500 font-mono uppercase text-[10px]">CATEGORY</div>
                        <div class="text-white font-medium mt-1">Intelligent Workflows</div>
                    </div>
                    <div>
                        <div class="text-zinc-500 font-mono uppercase text-[10px]">ORCHESTRATION</div>
                        <div class="text-white font-medium mt-1">n8n / Webhooks / APIs</div>
                    </div>
                    <div>
                        <div class="text-zinc-500 font-mono uppercase text-[10px]">AI ENGINE</div>
                        <div class="text-white font-medium mt-1">OpenAI LLM Classifier</div>
                    </div>
                    <div>
                        <div class="text-zinc-500 font-mono uppercase text-[10px]">STATUS</div>
                        <div class="text-[#ccf799] font-medium mt-1">Interactive Demo Simulation</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- INTERACTIVE WORKFLOW DIAGRAM & SIMULATOR -->
        <section class="py-16 px-6 md:px-12 bg-zinc-950/70 border-b border-zinc-900">
            <div class="max-w-6xl mx-auto space-y-10">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="text-xs font-mono uppercase tracking-widest text-[#ccf799]">INTERACTIVE FLOW RUNNER</span>
                        <h2 class="text-2xl sm:text-3xl font-light text-white mt-1">Connected Automation Pipeline</h2>
                    </div>
                    <button id="run-simulation-btn" class="px-6 py-3 rounded-full bg-[#ccf799] text-black font-semibold text-xs tracking-wider uppercase hover:bg-white transition flex items-center gap-2 self-start sm:self-auto">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        <span>Simulate Lead Execution</span>
                    </button>
                </div>

                <!-- Visual Diagram Nodes -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5" id="workflow-nodes-container">
                    <!-- Node 1 -->
                    <div class="node-card rounded-2xl p-6 space-y-3" id="node-1">
                        <div class="flex items-center justify-between text-xs font-mono">
                            <span class="px-2 py-0.5 rounded bg-white/10 text-zinc-300">NODE 01</span>
                            <span class="status-badge text-zinc-500">Idle</span>
                        </div>
                        <h4 class="text-lg font-medium text-white">Website Form Submission</h4>
                        <p class="text-xs text-zinc-400 font-light">Lead enters contact information, budget, and project brief on Square One web landing page.</p>
                        <div class="text-[11px] font-mono text-zinc-500 pt-2 border-t border-white/5">Trigger: Inbound POST</div>
                    </div>

                    <!-- Node 2 -->
                    <div class="node-card rounded-2xl p-6 space-y-3" id="node-2">
                        <div class="flex items-center justify-between text-xs font-mono">
                            <span class="px-2 py-0.5 rounded bg-white/10 text-zinc-300">NODE 02</span>
                            <span class="status-badge text-zinc-500">Idle</span>
                        </div>
                        <h4 class="text-lg font-medium text-white">Webhook Ingestion & Validation</h4>
                        <p class="text-xs text-zinc-400 font-light">Secure n8n webhook listener parses JSON payload, validates domain MX records, and filters spam.</p>
                        <div class="text-[11px] font-mono text-zinc-500 pt-2 border-t border-white/5">Engine: n8n Webhook Node</div>
                    </div>

                    <!-- Node 3 -->
                    <div class="node-card rounded-2xl p-6 space-y-3" id="node-3">
                        <div class="flex items-center justify-between text-xs font-mono">
                            <span class="px-2 py-0.5 rounded bg-white/10 text-zinc-300">NODE 03</span>
                            <span class="status-badge text-zinc-500">Idle</span>
                        </div>
                        <h4 class="text-lg font-medium text-white">AI Lead Qualification & Intent</h4>
                        <p class="text-xs text-zinc-400 font-light">OpenAI prompt chain classifies intent, calculates project fit score (0-100), and flags urgency.</p>
                        <div class="text-[11px] font-mono text-zinc-500 pt-2 border-t border-white/5">Model: OpenAI GPT-4o</div>
                    </div>

                    <!-- Node 4 -->
                    <div class="node-card rounded-2xl p-6 space-y-3" id="node-4">
                        <div class="flex items-center justify-between text-xs font-mono">
                            <span class="px-2 py-0.5 rounded bg-white/10 text-zinc-300">NODE 04</span>
                            <span class="status-badge text-zinc-500">Idle</span>
                        </div>
                        <h4 class="text-lg font-medium text-white">Google Sheets Database Storage</h4>
                        <p class="text-xs text-zinc-400 font-light">Appends structured lead row with timestamp, contact meta, score, and automated tags.</p>
                        <div class="text-[11px] font-mono text-zinc-500 pt-2 border-t border-white/5">Integration: Google Sheets API</div>
                    </div>

                    <!-- Node 5 -->
                    <div class="node-card rounded-2xl p-6 space-y-3" id="node-5">
                        <div class="flex items-center justify-between text-xs font-mono">
                            <span class="px-2 py-0.5 rounded bg-white/10 text-zinc-300">NODE 05</span>
                            <span class="status-badge text-zinc-500">Idle</span>
                        </div>
                        <h4 class="text-lg font-medium text-white">Automated Personalized Follow-up</h4>
                        <p class="text-xs text-zinc-400 font-light">Dispatches dynamic consultation booking invite via Gmail/SendGrid tailored to the lead's category.</p>
                        <div class="text-[11px] font-mono text-zinc-500 pt-2 border-t border-white/5">Transport: SMTP / Gmail API</div>
                    </div>

                    <!-- Node 6 -->
                    <div class="node-card rounded-2xl p-6 space-y-3" id="node-6">
                        <div class="flex items-center justify-between text-xs font-mono">
                            <span class="px-2 py-0.5 rounded bg-white/10 text-zinc-300">NODE 06</span>
                            <span class="status-badge text-zinc-500">Idle</span>
                        </div>
                        <h4 class="text-lg font-medium text-white">CRM Update & Team Alert</h4>
                        <p class="text-xs text-zinc-400 font-light">Syncs deal to CRM (HubSpot/Slack) and notifies key account executives with full AI summary.</p>
                        <div class="text-[11px] font-mono text-zinc-500 pt-2 border-t border-white/5">Webhook: Slack / CRM Sync</div>
                    </div>
                </div>

                <!-- Simulation Output Box -->
                <div class="rounded-2xl bg-black border border-white/10 p-6 space-y-3 font-mono text-xs">
                    <div class="flex items-center justify-between pb-3 border-b border-zinc-900">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                            <span class="text-white">Live Execution Terminal</span>
                        </div>
                        <span id="exec-status" class="text-zinc-500">Ready to simulate</span>
                    </div>
                    <div id="terminal-logs" class="space-y-1.5 text-zinc-400 max-h-48 overflow-y-auto">
                        <div>[system] n8n automation runtime online. Click "Simulate Lead Execution" to run a sample payload.</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ARCHITECTURE & SPECS -->
        <section class="py-20 px-6 md:px-12 border-b border-zinc-900">
            <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12">
                <div class="lg:col-span-8 space-y-8">
                    <div class="space-y-3">
                        <span class="text-xs font-mono uppercase tracking-widest text-[#ccf799]">PROJECT OVERVIEW</span>
                        <h3 class="text-2xl sm:text-3xl font-light text-white">Eliminating Manual Intake Friction</h3>
                        <p class="text-sm text-zinc-300 font-light leading-relaxed">
                            Traditional inbound lead processing suffers from hours of delay between contact form submission and salesperson follow-up. This demonstration illustrates how modern cloud webhooks, AI models, and automation platforms handle validation, qualification, database storage, and customized notifications in under 2 seconds.
                        </p>
                    </div>

                    <div class="space-y-3 pt-4 border-t border-zinc-900">
                        <span class="text-xs font-mono uppercase tracking-widest text-[#ccf799]">CORE FEATURES</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs text-zinc-300">
                            <div class="p-4 rounded-xl bg-zinc-950 border border-white/5 space-y-1.5">
                                <div class="text-white font-medium">100% Autonomous Intake</div>
                                <p class="text-zinc-400">Captures, cleans, and standardizes lead metadata without human copying.</p>
                            </div>
                            <div class="p-4 rounded-xl bg-zinc-950 border border-white/5 space-y-1.5">
                                <div class="text-white font-medium">Contextual AI Fit Scoring</div>
                                <p class="text-zinc-400">Classifies prospects by project budget, timeline, and scope complexity.</p>
                            </div>
                            <div class="p-4 rounded-xl bg-zinc-950 border border-white/5 space-y-1.5">
                                <div class="text-white font-medium">Zero-Lag Storage</div>
                                <p class="text-zinc-400">Maintains an always-synchronized Google Sheets database and CRM pipeline.</p>
                            </div>
                            <div class="p-4 rounded-xl bg-zinc-950 border border-white/5 space-y-1.5">
                                <div class="text-white font-medium">Instant Dispatch Alerts</div>
                                <p class="text-zinc-400">Delivers actionable lead briefs straight to private Slack channels.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Scope Box -->
                <div class="lg:col-span-4 space-y-6">
                    <div class="p-6 rounded-2xl bg-zinc-950 border border-white/10 space-y-6">
                        <h4 class="text-lg font-light text-white">Demonstration Details</h4>
                        <div class="space-y-3 text-xs">
                            <div class="flex items-center justify-between pb-2 border-b border-zinc-900">
                                <span class="text-zinc-400">Label:</span>
                                <span class="text-[#ccf799] font-medium">Square One Demo</span>
                            </div>
                            <div class="flex items-center justify-between pb-2 border-b border-zinc-900">
                                <span class="text-zinc-400">Simulation Status:</span>
                                <span class="text-emerald-400 font-medium">Interactive Script</span>
                            </div>
                            <div class="flex items-center justify-between pb-2 border-b border-zinc-900">
                                <span class="text-zinc-400">Production Deploy:</span>
                                <span class="text-white font-medium">Available on Request</span>
                            </div>
                        </div>
                        <button class="open-demo-trigger w-full py-3.5 rounded-full bg-white text-black font-extrabold text-xs uppercase tracking-wider hover:bg-neutral-200 transition">
                            Book Architecture Scope →
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- FOOTER NAV -->
        <section class="py-14 px-6 md:px-12 bg-black border-b border-zinc-900">
            <div class="max-w-6xl mx-auto flex items-center justify-between">
                <a href="{{ route('services.ai-automation') }}#ai-portfolio-showcase" class="text-xs uppercase tracking-widest text-zinc-400 hover:text-white transition flex items-center gap-2">
                    <span>←</span> <span>Back to AI Automation</span>
                </a>
                <a href="{{ route('work.nexusflow-business-management') }}" class="text-xs uppercase tracking-widest text-[#ccf799] hover:underline transition flex items-center gap-2">
                    <span>Explore NexusFlow SaaS Demo</span> <span>→</span>
                </a>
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
            </div>
        </div>
    </footer>

    <!-- INTERACTIVE SIMULATOR SCRIPT -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const runBtn = document.getElementById("run-simulation-btn");
            const logsContainer = document.getElementById("terminal-logs");
            const execStatus = document.getElementById("exec-status");
            const nodes = [
                document.getElementById("node-1"),
                document.getElementById("node-2"),
                document.getElementById("node-3"),
                document.getElementById("node-4"),
                document.getElementById("node-5"),
                document.getElementById("node-6")
            ];

            let isRunning = false;

            function addLog(msg, colorClass = "text-zinc-300") {
                const div = document.createElement("div");
                div.className = colorClass;
                div.textContent = msg;
                logsContainer.appendChild(div);
                logsContainer.scrollTop = logsContainer.scrollHeight;
            }

            if (runBtn) {
                runBtn.addEventListener("click", () => {
                    if (isRunning) return;
                    isRunning = true;
                    runBtn.disabled = true;
                    runBtn.classList.add("opacity-50");
                    execStatus.textContent = "Executing pipeline...";
                    execStatus.className = "text-[#ccf799]";

                    // Clear previous node actives
                    nodes.forEach(n => {
                        n.classList.remove("active");
                        const badge = n.querySelector(".status-badge");
                        if (badge) { badge.textContent = "Queued"; badge.className = "status-badge text-zinc-500"; }
                    });

                    addLog(`\n[${new Date().toLocaleTimeString()}] === Starting Inbound Lead Simulation ===`, "text-[#ccf799]");

                    const steps = [
                        { idx: 0, text: "[webhook] POST received from /contact-form: { client: 'Apex Corp', email: 'director@apex.io', budget: '$15k+' }" },
                        { idx: 1, text: "[n8n] Validating schema... MX domain valid. SPF verified. Payload sanitized." },
                        { idx: 2, text: "[openai] Prompt evaluated: Intent='Enterprise AI Agents', FitScore=94/100, Urgency='Immediate'." },
                        { idx: 3, text: "[sheets] Appending row to Google Sheet 'Square_One_Leads_2026' [Row #148]." },
                        { idx: 4, text: "[gmail] Dispatching personalized intake email with Calendly VIP booking link." },
                        { idx: 5, text: "[slack] Deal stage updated in CRM. Sent notification to #enterprise-leads channel." }
                    ];

                    let stepIndex = 0;
                    function executeStep() {
                        if (stepIndex > 0) {
                            const prev = nodes[stepIndex - 1];
                            prev.classList.remove("active");
                            const prevBadge = prev.querySelector(".status-badge");
                            if (prevBadge) { prevBadge.textContent = "Completed ✔"; prevBadge.className = "status-badge text-emerald-400"; }
                        }

                        if (stepIndex < steps.length) {
                            const current = nodes[stepIndex];
                            current.classList.add("active");
                            const currentBadge = current.querySelector(".status-badge");
                            if (currentBadge) { currentBadge.textContent = "Processing..."; currentBadge.className = "status-badge text-[#ccf799] animate-pulse"; }

                            addLog(steps[stepIndex].text, "text-white");
                            stepIndex++;
                            setTimeout(executeStep, 700);
                        } else {
                            execStatus.textContent = "Execution Successful (2.4s total)";
                            execStatus.className = "text-emerald-400";
                            addLog(`[system] Pipeline finished with 0 errors. Lead state: READY.`, "text-emerald-400 font-bold");
                            isRunning = false;
                            runBtn.disabled = false;
                            runBtn.classList.remove("opacity-50");
                        }
                    }

                    executeStep();
                });
            }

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
                openBtn.addEventListener("click", () => { mobileMenu.classList.remove("hidden"); mobileMenu.classList.add("flex"); });
                closeBtn.addEventListener("click", () => { mobileMenu.classList.add("hidden"); mobileMenu.classList.remove("flex"); });
            }
        });
    </script>
</body>
</html>

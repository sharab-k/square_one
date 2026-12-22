<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Laravel Web Application — Core Engine Showcase | Square One</title>
    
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
        .engine-card {
            background: linear-gradient(180deg, rgba(24, 24, 27, 0.75) 0%, rgba(12, 12, 14, 0.9) 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
        }
        .engine-card:hover {
            border-color: rgba(204, 247, 153, 0.3);
            transform: translateY(-2px);
        }
        .nav-tab-btn.active {
            background-color: #ccf799;
            color: #000000;
            font-weight: 600;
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
        <!-- HERO SECTION WITH APPLICATION PREVIEW -->
        <section class="pt-12 md:pt-16 pb-16 px-6 md:px-12 border-b border-zinc-900 relative">
            <div class="max-w-7xl mx-auto space-y-10">
                <!-- Breadcrumb -->
                <div class="flex items-center gap-2 text-xs font-mono text-zinc-400 uppercase tracking-widest">
                    <a href="{{ route('ourwork') }}" class="hover:text-white transition">Our Work</a>
                    <span>/</span>
                    <a href="{{ route('services.ai-automation') }}#ai-portfolio-showcase" class="hover:text-white transition">Custom SaaS</a>
                    <span>/</span>
                    <span class="text-[#ccf799]">Custom Laravel Web Application</span>
                </div>

                <!-- Title & Meta Header -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                    <div class="lg:col-span-8 space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="text-[10px] font-bold tracking-widest uppercase bg-[#ccf799] text-black px-3 py-1 rounded-full">Square One — Demo Project</span>
                            <span class="text-[10px] font-mono tracking-widest uppercase text-zinc-400 bg-white/10 px-3 py-1 rounded-full border border-white/10">Full-Stack Laravel MVC</span>
                        </div>
                        <h1 class="text-4xl sm:text-5xl md:text-6xl font-light tracking-tight text-white leading-tight">
                            Custom Laravel Web Application
                        </h1>
                        <p class="text-base sm:text-lg text-zinc-300 font-light leading-relaxed max-w-2xl">
                            Engineered for high runtime speed, modular code separation, and database reliability. An interactive full-stack web application demonstrating Laravel's controller routing, Eloquent ORM, and reactive frontend components.
                        </p>
                    </div>

                    <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3 lg:items-end">
                        <button class="open-demo-trigger w-full sm:w-auto px-7 py-3.5 rounded-full bg-white text-black font-extrabold text-xs uppercase tracking-wider hover:bg-neutral-200 transition text-center shadow-lg">
                            Discuss Your Project →
                        </button>
                        <a href="#interactive-demo" class="w-full sm:w-auto px-6 py-3 rounded-full bg-white/5 border border-white/10 text-white font-medium text-xs uppercase tracking-wider hover:bg-white/10 transition text-center">
                            Launch Interactive Demo ↓
                        </a>
                    </div>
                </div>

                <!-- Large Application Hero Mockup Preview -->
                <div class="rounded-3xl border border-white/10 bg-zinc-950 p-4 md:p-6 shadow-2xl relative overflow-hidden">
                    <div class="rounded-2xl border border-white/10 bg-black overflow-hidden aspect-[16/8] flex flex-col justify-between p-6 relative">
                        <div class="flex items-center justify-between pb-4 border-b border-white/10">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-red-500"></span>
                                <span class="w-3 h-3 rounded-full bg-yellow-500"></span>
                                <span class="w-3 h-3 rounded-full bg-green-500"></span>
                                <span class="text-xs font-mono text-zinc-400 ml-2">https://app.squareone.demo/laravel-core/preview</span>
                            </div>
                            <span class="text-xs font-mono text-[#ccf799]">LARAVEL 11 RUNTIME</span>
                        </div>
                        <div class="grid grid-cols-12 gap-6 my-auto items-center">
                            <div class="col-span-7 space-y-3">
                                <div class="inline-block text-[11px] font-mono text-[#ccf799] bg-[#ccf799]/10 px-2 py-0.5 rounded">AUTHENTICATED USER SESSION</div>
                                <h3 class="text-2xl sm:text-3xl font-light text-white">Full-Stack Enterprise Application Platform</h3>
                                <p class="text-xs text-zinc-400 leading-relaxed font-light">Modular MVC service architecture connecting MySQL databases, Redis cache layers, and RESTful API endpoints with sub-30ms execution times.</p>
                            </div>
                            <div class="col-span-5 space-y-2">
                                <div class="p-3 rounded-xl bg-zinc-900 border border-white/5 text-xs font-mono flex justify-between">
                                    <span class="text-zinc-400">Routes Registered:</span>
                                    <span class="text-white">42 REST Endpoints</span>
                                </div>
                                <div class="p-3 rounded-xl bg-zinc-900 border border-white/5 text-xs font-mono flex justify-between">
                                    <span class="text-zinc-400">Database Schema:</span>
                                    <span class="text-[#ccf799]">16 Migrations OK</span>
                                </div>
                                <div class="p-3 rounded-xl bg-zinc-900 border border-white/5 text-xs font-mono flex justify-between">
                                    <span class="text-zinc-400">Security Guardrails:</span>
                                    <span class="text-emerald-400">CSRF & Sanctum Active</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-white/10 text-xs font-mono text-zinc-500">
                            <span>Eloquent ORM • Redis Cache • Blade Views</span>
                            <span class="text-emerald-400">System Healthy</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- PROJECT OVERVIEW, CHALLENGES & ARCHITECTURE -->
        <section class="py-20 px-6 md:px-12 border-b border-zinc-900">
            <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12">
                <div class="lg:col-span-8 space-y-10">
                    <div class="space-y-4">
                        <span class="text-xs font-mono uppercase tracking-widest text-[#ccf799]">01 // PROJECT OVERVIEW</span>
                        <h2 class="text-2xl sm:text-3xl font-light text-white tracking-tight">The Modern Software House Standard</h2>
                        <p class="text-sm sm:text-base text-zinc-300 font-light leading-relaxed">
                            Many digital products struggle when built on brittle low-code wrappers or outdated CMS stacks. The Core Engine project was created as Square One's reference implementation for how modern enterprise web applications should be architected: pure PHP 8.2+, Laravel MVC, relational databases, and clean component-driven frontends.
                        </p>
                    </div>

                    <div class="space-y-4 pt-4 border-t border-zinc-900">
                        <span class="text-xs font-mono uppercase tracking-widest text-[#ccf799]">02 // KEY OBJECTIVES & CHALLENGES</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs text-zinc-300">
                            <div class="p-5 rounded-xl bg-zinc-950 border border-white/5 space-y-2">
                                <div class="text-white font-medium">Sub-50ms Response Speeds</div>
                                <p class="text-zinc-400 font-light">Overcoming bloated bundle execution times through route caching and database query optimization.</p>
                            </div>
                            <div class="p-5 rounded-xl bg-zinc-950 border border-white/5 space-y-2">
                                <div class="text-white font-medium">Multi-Tenant Scalability</div>
                                <p class="text-zinc-400 font-light">Isolating organizational accounts while keeping database schema migrations maintainable.</p>
                            </div>
                            <div class="p-5 rounded-xl bg-zinc-950 border border-white/5 space-y-2">
                                <div class="text-white font-medium">Zero-Leak Authentication</div>
                                <p class="text-zinc-400 font-light">Enforcing secure session cookies, token rotation, and Role-Based Access Control (RBAC).</p>
                            </div>
                            <div class="p-5 rounded-xl bg-zinc-950 border border-white/5 space-y-2">
                                <div class="text-white font-medium">Clean Reactive Frontends</div>
                                <p class="text-zinc-400 font-light">Smooth single-page feel using Blade components and Tailwind without monolithic JavaScript frameworks.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Specs Sidebar -->
                <div class="lg:col-span-4 space-y-6">
                    <div class="p-6 rounded-2xl bg-zinc-950 border border-white/10 space-y-5 sticky top-28">
                        <h4 class="text-base font-light text-white">Full-Stack Specifications</h4>
                        <div class="space-y-3 text-xs">
                            <div class="flex justify-between pb-2 border-b border-zinc-900"><span class="text-zinc-400">Backend:</span><span class="text-white">PHP 8.2+ / Laravel 11</span></div>
                            <div class="flex justify-between pb-2 border-b border-zinc-900"><span class="text-zinc-400">Database:</span><span class="text-white">MySQL / PostgreSQL</span></div>
                            <div class="flex justify-between pb-2 border-b border-zinc-900"><span class="text-zinc-400">ORM:</span><span class="text-white">Eloquent with Eager Loading</span></div>
                            <div class="flex justify-between pb-2 border-b border-zinc-900"><span class="text-zinc-400">Caching:</span><span class="text-white">Redis Session & Cache</span></div>
                            <div class="flex justify-between pb-2 border-b border-zinc-900"><span class="text-zinc-400">Status:</span><span class="text-[#ccf799]">Interactive Demo</span></div>
                        </div>
                        <button class="open-demo-trigger w-full py-3.5 rounded-full bg-white text-black font-extrabold text-xs uppercase tracking-wider hover:bg-neutral-200 transition">
                            Book Architecture Consultation →
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- INTERACTIVE LIVE DEMO SECTION -->
        <section id="interactive-demo" class="py-20 px-4 sm:px-8 lg:px-12 bg-zinc-950/80 border-b border-zinc-900">
            <div class="max-w-7xl mx-auto space-y-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <span class="text-xs font-mono uppercase tracking-widest text-[#ccf799]">INTERACTIVE DEMO APPLICATION</span>
                        <h2 class="text-2xl sm:text-3xl font-light text-white mt-1">Live Application Shell Simulator</h2>
                    </div>
                    <span class="text-xs font-mono text-zinc-500">Click tabs to switch views</span>
                </div>

                <!-- Mock Browser Shell -->
                <div class="rounded-3xl border border-white/10 bg-black overflow-hidden shadow-2xl flex flex-col min-h-[680px]">
                    <!-- Shell Header -->
                    <div class="h-14 bg-zinc-900/90 border-b border-white/10 px-6 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center gap-1.5">
                                <span class="w-3 h-3 rounded-full bg-red-500/80"></span>
                                <span class="w-3 h-3 rounded-full bg-yellow-500/80"></span>
                                <span class="w-3 h-3 rounded-full bg-green-500/80"></span>
                            </div>
                            <span class="text-xs font-mono text-zinc-400 bg-black/60 px-3 py-1 rounded-full border border-white/5 ml-2">
                                https://app.squareone.demo/laravel-core
                            </span>
                        </div>
                        <span class="text-[10px] font-mono text-[#ccf799] bg-[#ccf799]/10 px-2.5 py-0.5 rounded-full">MVC ENGINE</span>
                    </div>

                    <!-- App Top Menu Bar -->
                    <div class="bg-zinc-950 px-6 py-3 border-b border-white/5 flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-extrabold text-white font-mono tracking-tight">LARAVEL·CORE</span>
                            <span class="text-[10px] font-mono bg-white/10 px-2 py-0.5 rounded text-zinc-300">DEMO</span>
                        </div>

                        <!-- Module Switchers -->
                        <div class="flex items-center gap-1.5 text-xs font-mono" id="engine-nav">
                            <button type="button" data-view="home" class="nav-tab-btn active px-3.5 py-1.5 rounded-lg text-zinc-400 hover:text-white transition">Home</button>
                            <button type="button" data-view="services" class="nav-tab-btn px-3.5 py-1.5 rounded-lg text-zinc-400 hover:text-white transition">Services & Catalog</button>
                            <button type="button" data-view="auth" class="nav-tab-btn px-3.5 py-1.5 rounded-lg text-zinc-400 hover:text-white transition">Auth / Login</button>
                            <button type="button" data-view="profile" class="nav-tab-btn px-3.5 py-1.5 rounded-lg text-zinc-400 hover:text-white transition">User Account</button>
                            <button type="button" data-view="contact" class="nav-tab-btn px-3.5 py-1.5 rounded-lg text-zinc-400 hover:text-white transition">Contact Form</button>
                        </div>

                        <div class="flex items-center gap-2 text-xs">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <span class="text-zinc-400 font-mono text-[11px]">DB: Connected</span>
                        </div>
                    </div>

                    <!-- Dynamic App Content Container -->
                    <div class="p-6 md:p-10 flex-1 bg-black text-white">
                        <!-- VIEW 1: HOME -->
                        <div id="view-home" class="engine-view space-y-8">
                            <div class="max-w-3xl space-y-4">
                                <span class="text-xs font-mono text-[#ccf799] uppercase tracking-widest">HOMEPAGE CONTROLLER — Route::get('/')</span>
                                <h3 class="text-3xl sm:text-4xl font-light text-white leading-tight">
                                    High-Performance Web Architecture Engineered on Laravel.
                                </h3>
                                <p class="text-sm text-zinc-300 leading-relaxed font-light">
                                    Demonstrating clean routes, service layers, request validation, Eloquent query optimization, and dynamic Blade templating.
                                </p>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-4">
                                <div class="engine-card rounded-2xl p-6 space-y-3">
                                    <div class="text-2xl">⚡</div>
                                    <h4 class="text-lg font-medium text-white">Fast Response Times</h4>
                                    <p class="text-xs text-zinc-400 font-light leading-relaxed">Configured with route caching, Redis session stores, and optimized asset pipelines for instant page transitions.</p>
                                </div>
                                <div class="engine-card rounded-2xl p-6 space-y-3">
                                    <div class="text-2xl">🔒</div>
                                    <h4 class="text-lg font-medium text-white">Enterprise Security</h4>
                                    <p class="text-xs text-zinc-400 font-light leading-relaxed">Built-in CSRF token protection, SQL injection prevention, rate limiting middleware, and encrypted user data.</p>
                                </div>
                                <div class="engine-card rounded-2xl p-6 space-y-3">
                                    <div class="text-2xl">🧩</div>
                                    <h4 class="text-lg font-medium text-white">Modular Scalability</h4>
                                    <p class="text-xs text-zinc-400 font-light leading-relaxed">Separation of concerns using Controller-Service-Repository patterns, queuing jobs, and event listeners.</p>
                                </div>
                            </div>
                        </div>

                        <!-- VIEW 2: SERVICES & CATALOG -->
                        <div id="view-services" class="engine-view space-y-6 hidden">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-xs font-mono text-[#ccf799]">PRODUCT & SERVICE CATALOG — Eloquent Model::paginate(6)</span>
                                    <h3 class="text-2xl font-light text-white mt-1">Dynamic Database-Driven Offerings</h3>
                                </div>
                                <span class="text-xs font-mono text-zinc-500">6 Items Loaded</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                                <div class="engine-card rounded-xl p-5 space-y-2">
                                    <div class="text-xs font-mono text-zinc-500">SKU-101 • ACTIVE</div>
                                    <h5 class="text-base font-medium text-white">Enterprise AI Node Setup</h5>
                                    <p class="text-xs text-zinc-400">Autonomous workflow orchestration deployment on dedicated cloud cluster.</p>
                                    <div class="pt-2 flex justify-between text-xs font-mono"><span class="text-[#ccf799]">$4,800/project</span><span class="text-zinc-500">Tier 1</span></div>
                                </div>
                                <div class="engine-card rounded-xl p-5 space-y-2">
                                    <div class="text-xs font-mono text-zinc-500">SKU-102 • ACTIVE</div>
                                    <h5 class="text-base font-medium text-white">Voice Agent Latency Tuning</h5>
                                    <p class="text-xs text-zinc-400">Custom speech synthesis integration with sub-500ms turnaround.</p>
                                    <div class="pt-2 flex justify-between text-xs font-mono"><span class="text-[#ccf799]">$2,900/mo</span><span class="text-zinc-500">Retainer</span></div>
                                </div>
                                <div class="engine-card rounded-xl p-5 space-y-2">
                                    <div class="text-xs font-mono text-zinc-500">SKU-103 • ACTIVE</div>
                                    <h5 class="text-base font-medium text-white">Full-Stack Laravel Web Build</h5>
                                    <p class="text-xs text-zinc-400">Custom bespoke software engineering with database migration scripts.</p>
                                    <div class="pt-2 flex justify-between text-xs font-mono"><span class="text-[#ccf799]">$6,500/project</span><span class="text-zinc-500">Turnkey</span></div>
                                </div>
                            </div>
                        </div>

                        <!-- VIEW 3: AUTH / LOGIN -->
                        <div id="view-auth" class="engine-view space-y-6 hidden">
                            <div class="max-w-md mx-auto engine-card rounded-2xl p-8 space-y-6">
                                <div class="text-center space-y-1">
                                    <span class="text-xs font-mono text-[#ccf799]">LARAVEL BREEZE / SANCTUM AUTH</span>
                                    <h4 class="text-2xl font-light text-white">Sign In to Account</h4>
                                    <p class="text-xs text-zinc-400">Simulated session authentication interface</p>
                                </div>
                                <form onsubmit="event.preventDefault(); alert('Demo sign-in simulated! Session authenticated with mock token.');" class="space-y-4 text-xs">
                                    <div class="space-y-1">
                                        <label class="text-zinc-400 font-mono">Email Address</label>
                                        <input type="email" value="alex.turner@enterprise.io" class="w-full bg-zinc-900 border border-white/10 rounded-lg p-3 text-white focus:outline-none focus:border-[#ccf799]">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="text-zinc-400 font-mono">Password</label>
                                        <input type="password" value="••••••••••••" class="w-full bg-zinc-900 border border-white/10 rounded-lg p-3 text-white focus:outline-none focus:border-[#ccf799]">
                                    </div>
                                    <div class="flex items-center justify-between text-[11px] text-zinc-400">
                                        <label class="flex items-center gap-1.5"><input type="checkbox" checked class="accent-[#ccf799]"> Remember me</label>
                                        <span class="hover:text-white cursor-pointer">Forgot password?</span>
                                    </div>
                                    <button type="submit" class="w-full py-3.5 rounded-lg bg-[#ccf799] text-black font-extrabold uppercase tracking-wider text-xs hover:bg-white transition">
                                        Sign In to Dashboard →
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- VIEW 4: USER ACCOUNT & SETTINGS -->
                        <div id="view-profile" class="engine-view space-y-6 hidden">
                            <div class="max-w-3xl space-y-6">
                                <div class="flex items-center justify-between pb-3 border-b border-white/10">
                                    <div>
                                        <span class="text-xs font-mono text-[#ccf799]">USER PROFILE CONTROLLER — auth()->user()</span>
                                        <h3 class="text-2xl font-light text-white mt-1">Account & Preferences</h3>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-xs font-mono">Verified Session</span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                    <div class="engine-card rounded-xl p-5 space-y-2">
                                        <span class="text-zinc-400 font-mono">User Details</span>
                                        <div class="text-white text-sm font-medium">Alex Turner</div>
                                        <div class="text-zinc-400">alex.turner@enterprise.io</div>
                                        <div class="text-zinc-500 font-mono text-[11px]">Role: System Administrator</div>
                                    </div>
                                    <div class="engine-card rounded-xl p-5 space-y-2">
                                        <span class="text-zinc-400 font-mono">API Key (Sanctum)</span>
                                        <div class="font-mono text-zinc-300 text-[11px] bg-zinc-950 p-2.5 rounded border border-white/5 truncate">
                                            sq1_live_9f81a7b8e234c89104fa
                                        </div>
                                        <div class="text-emerald-400 text-[11px]">Active • Last used 2m ago</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- VIEW 5: CONTACT FORM -->
                        <div id="view-contact" class="engine-view space-y-6 hidden">
                            <div class="max-w-xl mx-auto engine-card rounded-2xl p-8 space-y-5">
                                <div class="space-y-1">
                                    <span class="text-xs font-mono text-[#ccf799]">CONTACT FORM — Request::validate()</span>
                                    <h4 class="text-2xl font-light text-white">Send Inbound Message</h4>
                                    <p class="text-xs text-zinc-400">Simulates real-time CSRF-protected form validation</p>
                                </div>
                                <form onsubmit="event.preventDefault(); alert('Demo message validated! Inbound event dispatched to mock queue.');" class="space-y-4 text-xs">
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="space-y-1">
                                            <label class="text-zinc-400 font-mono">Full Name</label>
                                            <input type="text" placeholder="Sarah Connor" required class="w-full bg-zinc-900 border border-white/10 rounded-lg p-3 text-white focus:outline-none focus:border-[#ccf799]">
                                        </div>
                                        <div class="space-y-1">
                                            <label class="text-zinc-400 font-mono">Company</label>
                                            <input type="text" placeholder="Cyberdyne Systems" class="w-full bg-zinc-900 border border-white/10 rounded-lg p-3 text-white focus:outline-none focus:border-[#ccf799]">
                                        </div>
                                    </div>
                                    <div class="space-y-1">
                                        <label class="text-zinc-400 font-mono">Message Scope</label>
                                        <textarea rows="3" placeholder="Describe your web application or automation needs..." class="w-full bg-zinc-900 border border-white/10 rounded-lg p-3 text-white focus:outline-none focus:border-[#ccf799]"></textarea>
                                    </div>
                                    <button type="submit" class="w-full py-3.5 rounded-lg bg-[#ccf799] text-black font-extrabold uppercase tracking-wider text-xs hover:bg-white transition">
                                        Submit Request (Simulated) →
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- RELATED PROJECTS SHOWCASE -->
        <section class="py-20 px-6 md:px-12 bg-zinc-950/60 border-b border-zinc-900">
            <div class="max-w-6xl mx-auto space-y-10">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-mono uppercase tracking-widest text-[#ccf799]">PORTFOLIO COMPANIONS</span>
                        <h3 class="text-2xl font-light text-white mt-1">Related Software Projects</h3>
                    </div>
                    <a href="{{ route('services.ai-automation') }}#ai-portfolio-showcase" class="text-xs uppercase tracking-widest font-mono text-zinc-400 hover:text-white transition">
                        View All Projects →
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <a href="{{ route('work.management-portal') }}" class="engine-card rounded-2xl p-6 group flex flex-col justify-between space-y-4 block">
                        <div class="space-y-2">
                            <span class="text-[10px] font-mono text-[#ccf799] bg-[#ccf799]/10 px-2 py-0.5 rounded">Management Portal</span>
                            <h4 class="text-xl font-light text-white group-hover:text-[#ccf799] transition-colors">Custom Admin Dashboard & Analytics</h4>
                            <p class="text-xs text-zinc-400 font-light leading-relaxed">AdminLTE-inspired operations console with KPI analytics, user management, and RBAC.</p>
                        </div>
                        <span class="text-xs text-[#ccf799] font-medium">Explore Dashboard Demo →</span>
                    </a>
                    <a href="{{ route('work.nexusflow-business-management') }}" class="engine-card rounded-2xl p-6 group flex flex-col justify-between space-y-4 block">
                        <div class="space-y-2">
                            <span class="text-[10px] font-mono text-cyan-400 bg-cyan-500/10 px-2 py-0.5 rounded">Custom SaaS</span>
                            <h4 class="text-xl font-light text-white group-hover:text-[#ccf799] transition-colors">NexusFlow — Business Management SaaS</h4>
                            <p class="text-xs text-zinc-400 font-light leading-relaxed">Comprehensive ERPNext-inspired SaaS platform with lead funnels and project tracking.</p>
                        </div>
                        <span class="text-xs text-[#ccf799] font-medium">Explore NexusFlow Demo →</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- FINAL CTA SECTION -->
        <section class="py-24 px-6 md:px-12 bg-black text-center relative overflow-hidden">
            <div class="max-w-3xl mx-auto space-y-6 relative z-10">
                <span class="text-xs font-mono uppercase tracking-widest text-[#ccf799]">START YOUR PROJECT</span>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-light text-white tracking-tight">Need a Custom Web Application Engineered?</h2>
                <p class="text-sm text-zinc-400 font-light max-w-xl mx-auto leading-relaxed">
                    Let's discuss your requirements, database architecture, and frontend specifications. Book a direct scoping session with our lead full-stack engineers.
                </p>
                <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                    <button class="open-demo-trigger px-8 py-4 rounded-full bg-white text-black font-extrabold text-xs uppercase tracking-wider hover:bg-neutral-200 transition">
                        Discuss Your Project →
                    </button>
                    <a href="{{ route('ourwork') }}" class="px-7 py-4 rounded-full bg-white/5 border border-white/10 text-white font-medium text-xs uppercase tracking-wider hover:bg-white/10 transition">
                        Explore Our Work ↗
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER (Exact same shared footer) -->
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

    <!-- INTERACTIVE APP JS -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const tabs = document.querySelectorAll("#engine-nav .nav-tab-btn");
            const views = document.querySelectorAll(".engine-view");

            tabs.forEach(tab => {
                tab.addEventListener("click", () => {
                    const viewName = tab.getAttribute("data-view");
                    tabs.forEach(t => t.classList.remove("active"));
                    tab.classList.add("active");

                    views.forEach(v => v.classList.add("hidden"));
                    const target = document.getElementById(`view-${viewName}`);
                    if (target) target.classList.remove("hidden");
                });
            });

            // Demo modal triggers
            const openDemoTriggers = document.querySelectorAll(".open-demo-trigger");
            openDemoTriggers.forEach(trigger => {
                trigger.addEventListener("click", () => {
                    if (typeof window.openDemoModal === "function") window.openDemoModal();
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

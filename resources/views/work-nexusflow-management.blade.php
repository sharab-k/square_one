<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexusFlow — Business Management SaaS Demo | Square One</title>
    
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
        .saas-card {
            background: linear-gradient(180deg, rgba(24, 24, 27, 0.7) 0%, rgba(12, 12, 14, 0.9) 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .sidebar-item.active {
            background-color: rgba(204, 247, 153, 0.12);
            color: #ccf799;
            border-left: 2px solid #ccf799;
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
            <div class="max-w-7xl mx-auto space-y-6">
                <div class="flex items-center gap-2 text-xs font-mono text-zinc-400 uppercase tracking-widest">
                    <a href="{{ route('services.ai-automation') }}" class="hover:text-white transition">AI Automation</a>
                    <span>/</span>
                    <a href="{{ route('services.ai-automation') }}#ai-portfolio-showcase" class="hover:text-white transition">Custom SaaS</a>
                    <span>/</span>
                    <span class="text-[#ccf799]">NexusFlow</span>
                </div>

                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                    <div class="space-y-3 max-w-3xl">
                        <div class="flex items-center gap-3">
                            <span class="text-[10px] font-bold tracking-widest uppercase bg-[#ccf799] text-black px-3 py-1 rounded-full">Square One — Demo Project</span>
                            <span class="text-[10px] font-mono tracking-widest uppercase text-zinc-400 bg-white/10 px-3 py-1 rounded-full">Enterprise Dashboard Demo</span>
                        </div>
                        <h1 class="text-4xl sm:text-5xl md:text-6xl font-light tracking-tight text-white leading-tight">
                            NexusFlow — Business Management SaaS
                        </h1>
                        <p class="text-base sm:text-lg text-zinc-300 font-light leading-relaxed">
                            An interactive demonstration of our custom-engineered operational software. Features customer management, real-time KPI metrics, lead pipelines, project trackers, and role-based access.
                        </p>
                    </div>

                    <button class="open-demo-trigger px-7 py-3.5 rounded-full bg-white text-black font-extrabold text-xs uppercase tracking-wider hover:bg-neutral-200 transition">
                        Request Custom SaaS Scope →
                    </button>
                </div>
            </div>
        </section>

        <!-- INTERACTIVE SAAS DASHBOARD DEMO APP -->
        <section class="py-14 px-4 sm:px-8 lg:px-12 bg-zinc-950/80 border-b border-zinc-900">
            <div class="max-w-7xl mx-auto">
                <div class="rounded-3xl border border-white/10 bg-black overflow-hidden shadow-2xl flex flex-col lg:flex-row min-h-[750px]">
                    
                    <!-- SaaS Sidebar -->
                    <aside class="w-full lg:w-64 bg-zinc-950/90 border-b lg:border-b-0 lg:border-r border-white/10 p-5 flex flex-col justify-between shrink-0">
                        <div class="space-y-6">
                            <!-- Workspace Badge -->
                            <div class="flex items-center gap-3 px-2">
                                <div class="w-8 h-8 rounded-lg bg-[#ccf799] text-black font-extrabold flex items-center justify-center text-sm">
                                    N
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-white">NexusFlow Ops</div>
                                    <div class="text-[10px] text-zinc-400 font-mono">v2.4 Enterprise</div>
                                </div>
                            </div>

                            <!-- Nav Items -->
                            <nav class="space-y-1 text-xs" id="saas-nav">
                                <button type="button" data-tab="overview" class="sidebar-item active w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-left transition">
                                    <span>📊</span> <span class="font-medium">Dashboard Overview</span>
                                </button>
                                <button type="button" data-tab="customers" class="sidebar-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-white hover:bg-white/5 text-left transition">
                                    <span>👥</span> <span class="font-medium">Customer Management</span>
                                </button>
                                <button type="button" data-tab="leads" class="sidebar-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-white hover:bg-white/5 text-left transition">
                                    <span>🎯</span> <span class="font-medium">Lead Pipeline</span>
                                </button>
                                <button type="button" data-tab="projects" class="sidebar-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-white hover:bg-white/5 text-left transition">
                                    <span>📁</span> <span class="font-medium">Project Management</span>
                                </button>
                                <button type="button" data-tab="tasks" class="sidebar-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-white hover:bg-white/5 text-left transition">
                                    <span>✅</span> <span class="font-medium">Task Tracker</span>
                                </button>
                                <button type="button" data-tab="analytics" class="sidebar-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-white hover:bg-white/5 text-left transition">
                                    <span>📈</span> <span class="font-medium">Reports & Analytics</span>
                                </button>
                                <button type="button" data-tab="users" class="sidebar-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-white hover:bg-white/5 text-left transition">
                                    <span>🛡️</span> <span class="font-medium">User Roles & Access</span>
                                </button>
                                <button type="button" data-tab="settings" class="sidebar-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-white hover:bg-white/5 text-left transition">
                                    <span>⚙️</span> <span class="font-medium">System Settings</span>
                                </button>
                            </nav>
                        </div>

                        <div class="pt-6 border-t border-white/5 text-[11px] text-zinc-400 space-y-2">
                            <div class="flex items-center justify-between">
                                <span>Engine:</span>
                                <span class="text-white font-mono">Laravel + MySQL</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>State:</span>
                                <span class="text-[#ccf799] font-mono">Interactive Demo</span>
                            </div>
                        </div>
                    </aside>

                    <!-- SaaS Main Content Panel -->
                    <div class="flex-1 flex flex-col bg-black">
                        <!-- Top Navbar -->
                        <div class="h-16 border-b border-white/10 px-6 flex items-center justify-between bg-zinc-950/40">
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-mono text-zinc-400 uppercase tracking-wider" id="active-tab-title">Overview</span>
                                <span class="text-[10px] px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-mono">Live Session</span>
                            </div>
                            <div class="flex items-center gap-4 text-xs">
                                <div class="relative hidden sm:block">
                                    <input type="text" placeholder="Search records..." class="bg-zinc-900 border border-white/10 rounded-full px-3.5 py-1.5 text-xs text-white placeholder-zinc-500 focus:outline-none focus:border-[#ccf799] w-48">
                                </div>
                                <div class="flex items-center gap-2 text-white font-mono text-[11px]">
                                    <div class="w-6 h-6 rounded-full bg-neutral-800 border border-white/20 flex items-center justify-center text-xs">A</div>
                                    <span>Admin User</span>
                                </div>
                            </div>
                        </div>

                        <!-- Tab Content Views -->
                        <div class="p-6 md:p-8 flex-1 space-y-6 overflow-y-auto">

                            <!-- TAB 1: OVERVIEW -->
                            <div id="tab-overview" class="saas-tab-view space-y-6">
                                <!-- 4 KPI Cards -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                    <div class="saas-card rounded-xl p-5 space-y-1">
                                        <div class="text-[11px] font-mono text-zinc-400 uppercase">Total Revenue</div>
                                        <div class="text-2xl font-bold text-white">$148,920</div>
                                        <div class="text-[11px] text-[#ccf799] font-mono">+18.4% vs last mo</div>
                                    </div>
                                    <div class="saas-card rounded-xl p-5 space-y-1">
                                        <div class="text-[11px] font-mono text-zinc-400 uppercase">Total Customers</div>
                                        <div class="text-2xl font-bold text-white">1,248</div>
                                        <div class="text-[11px] text-[#ccf799] font-mono">+64 new accounts</div>
                                    </div>
                                    <div class="saas-card rounded-xl p-5 space-y-1">
                                        <div class="text-[11px] font-mono text-zinc-400 uppercase">Active Projects</div>
                                        <div class="text-2xl font-bold text-white">42</div>
                                        <div class="text-[11px] text-zinc-400 font-mono">8 completing today</div>
                                    </div>
                                    <div class="saas-card rounded-xl p-5 space-y-1">
                                        <div class="text-[11px] font-mono text-zinc-400 uppercase">Pending Tasks</div>
                                        <div class="text-2xl font-bold text-white">19</div>
                                        <div class="text-[11px] text-amber-400 font-mono">3 critical priority</div>
                                    </div>
                                </div>

                                <!-- Recent Activity & Pipeline Preview -->
                                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                                    <div class="lg:col-span-8 saas-card rounded-xl p-6 space-y-4">
                                        <div class="flex items-center justify-between pb-3 border-b border-white/5">
                                            <h4 class="text-sm font-semibold text-white">Recent Customer Activity</h4>
                                            <span class="text-xs text-[#ccf799] font-mono">Real-time Stream</span>
                                        </div>
                                        <div class="space-y-3 text-xs">
                                            <div class="flex items-center justify-between p-3 rounded-lg bg-zinc-900/50">
                                                <div>
                                                    <div class="font-medium text-white">Apex Global Logistics</div>
                                                    <div class="text-[11px] text-zinc-400">Upgraded to Enterprise tier ($2,400/mo)</div>
                                                </div>
                                                <span class="text-[10px] font-mono text-emerald-400">12m ago</span>
                                            </div>
                                            <div class="flex items-center justify-between p-3 rounded-lg bg-zinc-900/50">
                                                <div>
                                                    <div class="font-medium text-white">Horizon Medical Care</div>
                                                    <div class="text-[11px] text-zinc-400">Signed 12-month automation retainer</div>
                                                </div>
                                                <span class="text-[10px] font-mono text-emerald-400">45m ago</span>
                                            </div>
                                            <div class="flex items-center justify-between p-3 rounded-lg bg-zinc-900/50">
                                                <div>
                                                    <div class="font-medium text-white">Vanguard Capital</div>
                                                    <div class="text-[11px] text-zinc-400">Scheduled AI Agent onboarding call</div>
                                                </div>
                                                <span class="text-[10px] font-mono text-zinc-400">2h ago</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="lg:col-span-4 saas-card rounded-xl p-6 space-y-4">
                                        <div class="flex items-center justify-between pb-3 border-b border-white/5">
                                            <h4 class="text-sm font-semibold text-white">System Health</h4>
                                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                        </div>
                                        <div class="space-y-3 text-xs text-zinc-300">
                                            <div class="flex justify-between"><span>API Gateway:</span><span class="text-emerald-400 font-mono">99.98%</span></div>
                                            <div class="flex justify-between"><span>Database IOPS:</span><span class="text-white font-mono">Normal (32ms)</span></div>
                                            <div class="flex justify-between"><span>Webhook Queue:</span><span class="text-[#ccf799] font-mono">0 Backlog</span></div>
                                            <div class="flex justify-between"><span>Auth Service:</span><span class="text-emerald-400 font-mono">Active (JWT)</span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 2: CUSTOMERS -->
                            <div id="tab-customers" class="saas-tab-view space-y-4 hidden">
                                <div class="flex items-center justify-between">
                                    <h4 class="text-sm font-semibold text-white">Customer Records (1,248)</h4>
                                    <button class="px-3.5 py-1.5 rounded-full bg-[#ccf799] text-black font-semibold text-xs">+ Add Customer</button>
                                </div>
                                <div class="saas-card rounded-xl overflow-hidden">
                                    <table class="w-full text-left text-xs">
                                        <thead class="bg-zinc-900/80 text-zinc-400 border-b border-white/5">
                                            <tr>
                                                <th class="p-3.5">Company</th>
                                                <th class="p-3.5">Tier</th>
                                                <th class="p-3.5">Monthly Value</th>
                                                <th class="p-3.5">Status</th>
                                                <th class="p-3.5">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-white/5 text-zinc-300">
                                            <tr>
                                                <td class="p-3.5 font-medium text-white">Apex Global Logistics</td>
                                                <td class="p-3.5">Enterprise</td>
                                                <td class="p-3.5 text-[#ccf799] font-mono">$2,400/mo</td>
                                                <td class="p-3.5"><span class="px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-400">Active</span></td>
                                                <td class="p-3.5 text-zinc-400 hover:text-white cursor-pointer">View →</td>
                                            </tr>
                                            <tr>
                                                <td class="p-3.5 font-medium text-white">Horizon Medical Care</td>
                                                <td class="p-3.5">Scale</td>
                                                <td class="p-3.5 text-[#ccf799] font-mono">$1,850/mo</td>
                                                <td class="p-3.5"><span class="px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-400">Active</span></td>
                                                <td class="p-3.5 text-zinc-400 hover:text-white cursor-pointer">View →</td>
                                            </tr>
                                            <tr>
                                                <td class="p-3.5 font-medium text-white">Vanguard Capital</td>
                                                <td class="p-3.5">Starter</td>
                                                <td class="p-3.5 text-[#ccf799] font-mono">$950/mo</td>
                                                <td class="p-3.5"><span class="px-2 py-0.5 rounded bg-blue-500/10 text-blue-400">Onboarding</span></td>
                                                <td class="p-3.5 text-zinc-400 hover:text-white cursor-pointer">View →</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- TAB 3: LEADS -->
                            <div id="tab-leads" class="saas-tab-view space-y-4 hidden">
                                <h4 class="text-sm font-semibold text-white">Inbound Lead Pipeline (Active Funnel)</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                                    <div class="saas-card rounded-xl p-4 space-y-3">
                                        <div class="font-mono text-zinc-400 uppercase text-[11px] flex justify-between">
                                            <span>New Inquiries (4)</span>
                                            <span class="text-[#ccf799]">Stage 1</span>
                                        </div>
                                        <div class="p-3 rounded bg-zinc-900/60 border border-white/5 space-y-1">
                                            <div class="text-white font-medium">Lumina AI Labs</div>
                                            <div class="text-[11px] text-zinc-400">Budget: $25,000 • Inbound Form</div>
                                        </div>
                                    </div>
                                    <div class="saas-card rounded-xl p-4 space-y-3">
                                        <div class="font-mono text-zinc-400 uppercase text-[11px] flex justify-between">
                                            <span>AI Qualified (6)</span>
                                            <span class="text-blue-400">Stage 2</span>
                                        </div>
                                        <div class="p-3 rounded bg-zinc-900/60 border border-white/5 space-y-1">
                                            <div class="text-white font-medium">Skyline Real Estate</div>
                                            <div class="text-[11px] text-zinc-400">Voice AI Receptionist • Fit 96%</div>
                                        </div>
                                    </div>
                                    <div class="saas-card rounded-xl p-4 space-y-3">
                                        <div class="font-mono text-zinc-400 uppercase text-[11px] flex justify-between">
                                            <span>Contract Sent (2)</span>
                                            <span class="text-emerald-400">Stage 3</span>
                                        </div>
                                        <div class="p-3 rounded bg-zinc-900/60 border border-white/5 space-y-1">
                                            <div class="text-white font-medium">Zenith Retail Group</div>
                                            <div class="text-[11px] text-zinc-400">WhatsApp Automation Hub</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- OTHER TABS PLACEHOLDER (Interactive Switch) -->
                            <div id="tab-generic" class="saas-tab-view space-y-4 hidden">
                                <div class="saas-card rounded-2xl p-8 text-center space-y-3">
                                    <div class="text-3xl">⚙️</div>
                                    <h4 class="text-lg font-medium text-white" id="generic-title">Section Loaded</h4>
                                    <p class="text-xs text-zinc-400 max-w-md mx-auto">This section demonstrates reactive UI state changes without full-page reloads, built using clean component modularity.</p>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- SPECS SECTION -->
        <section class="py-20 px-6 md:px-12 border-b border-zinc-900">
            <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12">
                <div class="lg:col-span-8 space-y-6">
                    <span class="text-xs font-mono uppercase tracking-widest text-[#ccf799]">ARCHITECTURE OVERVIEW</span>
                    <h3 class="text-2xl sm:text-3xl font-light text-white">Full-Stack Business Architecture</h3>
                    <p class="text-sm text-zinc-300 font-light leading-relaxed">
                        NexusFlow represents Square One's capability to deliver custom software platforms tailored to unique client requirements. The architecture supports multi-tenant isolation, real-time KPI data streaming, robust relational database migrations, and responsive control panels.
                    </p>
                </div>
                <div class="lg:col-span-4 space-y-6">
                    <div class="p-6 rounded-2xl bg-zinc-950 border border-white/10 space-y-4 text-xs">
                        <div class="font-mono text-zinc-400 uppercase text-[11px]">Proposed Production Stack:</div>
                        <div class="flex justify-between pb-2 border-b border-zinc-900"><span>Backend:</span><span class="text-white">PHP 8.2+ / Laravel 11</span></div>
                        <div class="flex justify-between pb-2 border-b border-zinc-900"><span>Database:</span><span class="text-white">MySQL / PostgreSQL</span></div>
                        <div class="flex justify-between pb-2 border-b border-zinc-900"><span>Frontend:</span><span class="text-white">Tailwind CSS & Blade / React</span></div>
                        <div class="flex justify-between pb-2 border-b border-zinc-900"><span>Demonstration:</span><span class="text-[#ccf799]">Client-Side Simulated UI</span></div>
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
                <a href="{{ route('work.ai-lead-management-system') }}" class="text-xs uppercase tracking-widest text-[#ccf799] hover:underline transition flex items-center gap-2">
                    <span>Explore AI Lead Management Demo</span> <span>→</span>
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

    <!-- INTERACTIVE SAAS TABS JS -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const navButtons = document.querySelectorAll("#saas-nav .sidebar-item");
            const tabViews = document.querySelectorAll(".saas-tab-view");
            const activeTitle = document.getElementById("active-tab-title");
            const genericTab = document.getElementById("tab-generic");
            const genericTitle = document.getElementById("generic-title");

            navButtons.forEach(btn => {
                btn.addEventListener("click", () => {
                    const tabKey = btn.getAttribute("data-tab");

                    // Active state on sidebar
                    navButtons.forEach(b => {
                        b.classList.remove("active");
                        b.classList.remove("text-[#ccf799]");
                        b.classList.add("text-zinc-400");
                    });
                    btn.classList.add("active");
                    btn.classList.add("text-[#ccf799]");
                    btn.classList.remove("text-zinc-400");

                    // Hide all tabs
                    tabViews.forEach(v => v.classList.add("hidden"));

                    // Update header title
                    activeTitle.textContent = btn.innerText.replace(/[^\w\s&]/gi, '').trim();

                    // Show selected or generic fallback
                    const targetView = document.getElementById(`tab-${tabKey}`);
                    if (targetView) {
                        targetView.classList.remove("hidden");
                    } else if (genericTab) {
                        genericTitle.textContent = `${activeTitle.textContent} Console`;
                        genericTab.classList.remove("hidden");
                    }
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

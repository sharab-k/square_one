<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Admin Dashboard & Analytics — Management Portal Demo | Square One</title>
    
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
        .admin-card {
            background: linear-gradient(180deg, rgba(24, 24, 27, 0.75) 0%, rgba(12, 12, 14, 0.9) 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
        }
        .admin-sidebar-item.active {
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
                    <span class="text-[#ccf799]">Custom Admin Dashboard & Analytics</span>
                </div>

                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                    <div class="space-y-3 max-w-3xl">
                        <div class="flex items-center gap-3">
                            <span class="text-[10px] font-bold tracking-widest uppercase bg-[#ccf799] text-black px-3 py-1 rounded-full">Square One — Demo Project</span>
                            <span class="text-[10px] font-mono tracking-widest uppercase text-zinc-400 bg-white/10 px-3 py-1 rounded-full">Operations Management Portal</span>
                        </div>
                        <h1 class="text-4xl sm:text-5xl md:text-6xl font-light tracking-tight text-white leading-tight">
                            Custom Admin Dashboard & Analytics
                        </h1>
                        <p class="text-base sm:text-lg text-zinc-300 font-light leading-relaxed">
                            Inspired by modern enterprise admin templates, this operations console provides real-time KPI metrics, revenue charts, user role management, searchable records, and system settings.
                        </p>
                    </div>

                    <button class="open-demo-trigger px-7 py-3.5 rounded-full bg-white text-black font-extrabold text-xs uppercase tracking-wider hover:bg-neutral-200 transition">
                        Deploy Custom Dashboard →
                    </button>
                </div>

                <!-- Specs -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-6 border-t border-zinc-900 text-xs">
                    <div>
                        <div class="text-zinc-500 font-mono uppercase text-[10px]">CATEGORY</div>
                        <div class="text-white font-medium mt-1">Management Portal / Admin Console</div>
                    </div>
                    <div>
                        <div class="text-zinc-500 font-mono uppercase text-[10px]">INSPIRATION</div>
                        <div class="text-white font-medium mt-1">AdminLTE 3 / Enterprise Dashboards</div>
                    </div>
                    <div>
                        <div class="text-zinc-500 font-mono uppercase text-[10px]">DATA STRUCTURE</div>
                        <div class="text-white font-medium mt-1">Role-Based Access Control (RBAC)</div>
                    </div>
                    <div>
                        <div class="text-zinc-500 font-mono uppercase text-[10px]">STATUS</div>
                        <div class="text-[#ccf799] font-medium mt-1">Interactive Frontend Demo</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- INTERACTIVE ADMIN DASHBOARD RUNNER -->
        <section class="py-14 px-4 sm:px-8 lg:px-12 bg-zinc-950/80 border-b border-zinc-900">
            <div class="max-w-7xl mx-auto">
                <div class="rounded-3xl border border-white/10 bg-black overflow-hidden shadow-2xl flex flex-col lg:flex-row min-h-[750px]">
                    
                    <!-- Admin Sidebar -->
                    <aside class="w-full lg:w-64 bg-zinc-950 border-b lg:border-b-0 lg:border-r border-white/10 p-5 flex flex-col justify-between shrink-0">
                        <div class="space-y-6">
                            <!-- Workspace Title -->
                            <div class="flex items-center gap-3 px-2">
                                <div class="w-8 h-8 rounded-lg bg-neutral-800 border border-white/20 text-[#ccf799] font-mono font-bold flex items-center justify-center text-xs">
                                    LTE
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-white">Square One Admin</div>
                                    <div class="text-[10px] text-zinc-400 font-mono">Operations Console</div>
                                </div>
                            </div>

                            <!-- Nav Menu -->
                            <nav class="space-y-1 text-xs" id="admin-nav">
                                <button type="button" data-pane="overview" class="admin-sidebar-item active w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-left transition">
                                    <span>📊</span> <span class="font-medium">Overview & KPIs</span>
                                </button>
                                <button type="button" data-pane="users" class="admin-sidebar-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-white hover:bg-white/5 text-left transition">
                                    <span>👥</span> <span class="font-medium">User Management</span>
                                </button>
                                <button type="button" data-pane="analytics" class="admin-sidebar-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-white hover:bg-white/5 text-left transition">
                                    <span>📈</span> <span class="font-medium">Revenue Analytics</span>
                                </button>
                                <button type="button" data-pane="activity" class="admin-sidebar-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-white hover:bg-white/5 text-left transition">
                                    <span>🔔</span> <span class="font-medium">Recent Activity</span>
                                </button>
                                <button type="button" data-pane="reports" class="admin-sidebar-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-white hover:bg-white/5 text-left transition">
                                    <span>📑</span> <span class="font-medium">System Reports</span>
                                </button>
                                <button type="button" data-pane="settings" class="admin-sidebar-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-white hover:bg-white/5 text-left transition">
                                    <span>⚙️</span> <span class="font-medium">Settings & Profile</span>
                                </button>
                            </nav>
                        </div>

                        <div class="pt-6 border-t border-white/5 text-[11px] text-zinc-400 space-y-2">
                            <div class="flex items-center justify-between">
                                <span>Security:</span>
                                <span class="text-emerald-400 font-mono">RBAC Active</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Cluster:</span>
                                <span class="text-white font-mono">Production Node</span>
                            </div>
                        </div>
                    </aside>

                    <!-- Admin Main Body -->
                    <div class="flex-1 flex flex-col bg-black">
                        <!-- Top Navbar -->
                        <div class="h-16 border-b border-white/10 px-6 flex items-center justify-between bg-zinc-950/40">
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-mono text-zinc-400 uppercase tracking-wider" id="active-pane-title">Overview & KPIs</span>
                                <span class="text-[10px] px-2 py-0.5 rounded bg-[#ccf799]/10 text-[#ccf799] border border-[#ccf799]/20 font-mono">Authenticated</span>
                            </div>
                            <div class="flex items-center gap-4 text-xs">
                                <input type="text" id="admin-search-input" placeholder="Quick filter..." class="bg-zinc-900 border border-white/10 rounded-full px-3.5 py-1.5 text-xs text-white placeholder-zinc-500 focus:outline-none focus:border-[#ccf799] w-40 sm:w-52">
                                <div class="flex items-center gap-2 text-white font-mono text-[11px]">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                    <span>Root Administrator</span>
                                </div>
                            </div>
                        </div>

                        <!-- Content Panes -->
                        <div class="p-6 md:p-8 flex-1 space-y-6 overflow-y-auto">

                            <!-- PANE 1: OVERVIEW & KPIS -->
                            <div id="pane-overview" class="admin-pane space-y-6">
                                <!-- 4 Metrics Cards -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                    <div class="admin-card rounded-xl p-5 space-y-1">
                                        <div class="text-[11px] font-mono text-zinc-400 uppercase">Gross Monthly Volume</div>
                                        <div class="text-2xl font-bold text-white">$214,500</div>
                                        <div class="text-[11px] text-[#ccf799] font-mono">+14.2% vs target</div>
                                    </div>
                                    <div class="admin-card rounded-xl p-5 space-y-1">
                                        <div class="text-[11px] font-mono text-zinc-400 uppercase">Active Subscribers</div>
                                        <div class="text-2xl font-bold text-white">3,892</div>
                                        <div class="text-[11px] text-[#ccf799] font-mono">98.2% retention</div>
                                    </div>
                                    <div class="admin-card rounded-xl p-5 space-y-1">
                                        <div class="text-[11px] font-mono text-zinc-400 uppercase">API Invocations</div>
                                        <div class="text-2xl font-bold text-white">4.2M</div>
                                        <div class="text-[11px] text-zinc-400 font-mono">Avg 48ms latency</div>
                                    </div>
                                    <div class="admin-card rounded-xl p-5 space-y-1">
                                        <div class="text-[11px] font-mono text-zinc-400 uppercase">Server Uptime</div>
                                        <div class="text-2xl font-bold text-white">99.99%</div>
                                        <div class="text-[11px] text-emerald-400 font-mono">Zero outages</div>
                                    </div>
                                </div>

                                <!-- Performance Charts / Summary -->
                                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                                    <div class="lg:col-span-8 admin-card rounded-xl p-6 space-y-4">
                                        <div class="flex items-center justify-between pb-3 border-b border-white/5">
                                            <h4 class="text-sm font-semibold text-white">Revenue & Velocity Trend (2026)</h4>
                                            <span class="text-xs text-[#ccf799] font-mono">Monthly Trajectory</span>
                                        </div>
                                        <div class="space-y-3 pt-2">
                                            <div class="flex items-center justify-between text-xs">
                                                <span class="w-20 text-zinc-400 font-mono">Jan - Mar</span>
                                                <div class="flex-1 mx-4 bg-zinc-900 rounded-full h-2.5 overflow-hidden">
                                                    <div class="bg-zinc-600 h-full rounded-full" style="width: 58%"></div>
                                                </div>
                                                <span class="font-mono text-white">$142,000</span>
                                            </div>
                                            <div class="flex items-center justify-between text-xs">
                                                <span class="w-20 text-zinc-400 font-mono">Apr - Jun</span>
                                                <div class="flex-1 mx-4 bg-zinc-900 rounded-full h-2.5 overflow-hidden">
                                                    <div class="bg-zinc-500 h-full rounded-full" style="width: 74%"></div>
                                                </div>
                                                <span class="font-mono text-white">$178,500</span>
                                            </div>
                                            <div class="flex items-center justify-between text-xs">
                                                <span class="w-20 text-zinc-400 font-mono">Jul - Sep</span>
                                                <div class="flex-1 mx-4 bg-zinc-900 rounded-full h-2.5 overflow-hidden">
                                                    <div class="bg-[#ccf799] h-full rounded-full" style="width: 88%"></div>
                                                </div>
                                                <span class="font-mono text-[#ccf799] font-bold">$214,500</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="lg:col-span-4 admin-card rounded-xl p-6 space-y-4">
                                        <div class="flex items-center justify-between pb-3 border-b border-white/5">
                                            <h4 class="text-sm font-semibold text-white">Distribution</h4>
                                            <span class="text-xs font-mono text-zinc-500">By Tier</span>
                                        </div>
                                        <div class="space-y-3 text-xs">
                                            <div class="flex justify-between"><span>Enterprise Contracts:</span><span class="text-white font-mono">62%</span></div>
                                            <div class="flex justify-between"><span>Scale Subscriptions:</span><span class="text-white font-mono">26%</span></div>
                                            <div class="flex justify-between"><span>Growth Teams:</span><span class="text-white font-mono">12%</span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- PANE 2: USER MANAGEMENT -->
                            <div id="pane-users" class="admin-pane space-y-4 hidden">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div>
                                        <h4 class="text-sm font-semibold text-white">System User Directory</h4>
                                        <p class="text-xs text-zinc-400">Search, filter, and manage administrative privileges</p>
                                    </div>
                                    <button class="px-4 py-2 rounded-full bg-[#ccf799] text-black font-semibold text-xs">+ Provision User</button>
                                </div>

                                <div class="admin-card rounded-xl overflow-hidden">
                                    <table class="w-full text-left text-xs" id="users-table">
                                        <thead class="bg-zinc-900/80 text-zinc-400 border-b border-white/5">
                                            <tr>
                                                <th class="p-3.5">Name / Email</th>
                                                <th class="p-3.5">Role</th>
                                                <th class="p-3.5">Assigned Org</th>
                                                <th class="p-3.5">MFA Status</th>
                                                <th class="p-3.5">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-white/5 text-zinc-300">
                                            <tr class="table-row">
                                                <td class="p-3.5">
                                                    <div class="font-medium text-white">Elena Vance</div>
                                                    <div class="text-[11px] text-zinc-500">elena@quantum-tech.io</div>
                                                </td>
                                                <td class="p-3.5"><span class="px-2 py-0.5 rounded bg-purple-500/10 text-purple-400 font-mono">SuperAdmin</span></td>
                                                <td class="p-3.5">HQ Core</td>
                                                <td class="p-3.5 text-emerald-400">Enforced ✔</td>
                                                <td class="p-3.5 text-zinc-400 hover:text-white cursor-pointer">Edit • Permissions</td>
                                            </tr>
                                            <tr class="table-row">
                                                <td class="p-3.5">
                                                    <div class="font-medium text-white">Marcus Thorne</div>
                                                    <div class="text-[11px] text-zinc-500">m.thorne@apexholdings.com</div>
                                                </td>
                                                <td class="p-3.5"><span class="px-2 py-0.5 rounded bg-blue-500/10 text-blue-400 font-mono">Billing Admin</span></td>
                                                <td class="p-3.5">Apex Operations</td>
                                                <td class="p-3.5 text-emerald-400">Enforced ✔</td>
                                                <td class="p-3.5 text-zinc-400 hover:text-white cursor-pointer">Edit • Permissions</td>
                                            </tr>
                                            <tr class="table-row">
                                                <td class="p-3.5">
                                                    <div class="font-medium text-white">David Zhao</div>
                                                    <div class="text-[11px] text-zinc-500">zhao@vectorflow.net</div>
                                                </td>
                                                <td class="p-3.5"><span class="px-2 py-0.5 rounded bg-zinc-800 text-zinc-300 font-mono">Viewer</span></td>
                                                <td class="p-3.5">Vector Labs</td>
                                                <td class="p-3.5 text-zinc-500">Optional</td>
                                                <td class="p-3.5 text-zinc-400 hover:text-white cursor-pointer">Edit • Permissions</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- PANE 3: REVENUE ANALYTICS -->
                            <div id="pane-analytics" class="admin-pane space-y-4 hidden">
                                <h4 class="text-sm font-semibold text-white">Comprehensive Financial Analytics</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                                    <div class="admin-card rounded-xl p-5 space-y-2">
                                        <span class="text-zinc-400 font-mono">ARR (Annual Recurring)</span>
                                        <div class="text-2xl font-bold text-white">$2,574,000</div>
                                        <div class="text-emerald-400 font-mono">+24% YoY Growth</div>
                                    </div>
                                    <div class="admin-card rounded-xl p-5 space-y-2">
                                        <span class="text-zinc-400 font-mono">ARPU (Per Account)</span>
                                        <div class="text-2xl font-bold text-white">$1,720</div>
                                        <div class="text-[#ccf799] font-mono">Expanded cross-sell</div>
                                    </div>
                                    <div class="admin-card rounded-xl p-5 space-y-2">
                                        <span class="text-zinc-400 font-mono">Gross Churn Rate</span>
                                        <div class="text-2xl font-bold text-white">0.82%</div>
                                        <div class="text-emerald-400 font-mono">Top tier industry standard</div>
                                    </div>
                                </div>
                            </div>

                            <!-- PANE 4: RECENT ACTIVITY -->
                            <div id="pane-activity" class="admin-pane space-y-4 hidden">
                                <h4 class="text-sm font-semibold text-white">Security & Audit Event Stream</h4>
                                <div class="space-y-2.5 text-xs">
                                    <div class="admin-card rounded-xl p-4 flex justify-between items-center">
                                        <div><span class="text-white font-medium">[AUTH]</span> SuperAdmin session initiated from US-East gateway (IP: 198.51.100.24)</div>
                                        <span class="text-zinc-500 font-mono text-[11px]">3m ago</span>
                                    </div>
                                    <div class="admin-card rounded-xl p-4 flex justify-between items-center">
                                        <div><span class="text-[#ccf799] font-medium">[CRON]</span> Automated nightly backup database sync completed in 4.2 seconds</div>
                                        <span class="text-zinc-500 font-mono text-[11px]">28m ago</span>
                                    </div>
                                    <div class="admin-card rounded-xl p-4 flex justify-between items-center">
                                        <div><span class="text-blue-400 font-medium">[KEY]</span> New OAuth 2.0 client credentials provisioned for Horizon Integration</div>
                                        <span class="text-zinc-500 font-mono text-[11px]">1h ago</span>
                                    </div>
                                </div>
                            </div>

                            <!-- PANE 5 & 6 GENERIC FALLBACK -->
                            <div id="pane-generic" class="admin-pane space-y-4 hidden">
                                <div class="admin-card rounded-2xl p-10 text-center space-y-3">
                                    <div class="text-3xl">⚙️</div>
                                    <h4 class="text-xl font-medium text-white" id="generic-pane-heading">Settings Console</h4>
                                    <p class="text-xs text-zinc-400 max-w-md mx-auto">This section demonstrates reactive single-page dashboard architecture built cleanly without external overhead.</p>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- FRAMEWORK HIGHLIGHTS -->
        <section class="py-20 px-6 md:px-12 border-b border-zinc-900">
            <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12">
                <div class="lg:col-span-8 space-y-6">
                    <span class="text-xs font-mono uppercase tracking-widest text-[#ccf799]">DASHBOARD ARCHITECTURE</span>
                    <h3 class="text-2xl sm:text-3xl font-light text-white">Enterprise Administration Standards</h3>
                    <p class="text-sm text-zinc-300 font-light leading-relaxed">
                        Square One delivers custom admin consoles designed to eliminate messy third-party wrappers. With unified analytics, precise user privilege controls, and audit trails, internal teams get maximum visibility without bloated dependencies.
                    </p>
                </div>
                <div class="lg:col-span-4 space-y-4 text-xs">
                    <div class="admin-card rounded-2xl p-6 space-y-3">
                        <div class="font-mono text-zinc-400 uppercase text-[11px]">Architecture Specs:</div>
                        <div class="flex justify-between pb-2 border-b border-white/5"><span>Template:</span><span class="text-white">AdminLTE 3 Inspired</span></div>
                        <div class="flex justify-between pb-2 border-b border-white/5"><span>Access:</span><span class="text-white">Role-Based (RBAC)</span></div>
                        <div class="flex justify-between pb-2 border-b border-white/5"><span>Interactions:</span><span class="text-[#ccf799]">Live Client State Switching</span></div>
                        <div class="flex justify-between pb-2 border-b border-white/5"><span>Label:</span><span class="text-[#ccf799]">Square One Demo Project</span></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FOOTER NAV -->
        <section class="py-14 px-6 md:px-12 bg-black border-b border-zinc-900">
            <div class="max-w-6xl mx-auto flex items-center justify-between">
                <a href="{{ route('work.core-engine') }}" class="text-xs uppercase tracking-widest text-zinc-400 hover:text-white transition flex items-center gap-2">
                    <span>←</span> <span>Custom Laravel Web App</span>
                </a>
                <a href="{{ route('work.nexusflow-business-management') }}" class="text-xs uppercase tracking-widest text-[#ccf799] hover:underline transition flex items-center gap-2">
                    <span>NexusFlow Business SaaS</span> <span>→</span>
                </a>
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

    <!-- INTERACTIVE ADMIN JS -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const navBtns = document.querySelectorAll("#admin-nav .admin-sidebar-item");
            const panes = document.querySelectorAll(".admin-pane");
            const activeTitle = document.getElementById("active-pane-title");
            const genericPane = document.getElementById("pane-generic");
            const genericHeading = document.getElementById("generic-pane-heading");

            navBtns.forEach(btn => {
                btn.addEventListener("click", () => {
                    const paneKey = btn.getAttribute("data-pane");

                    navBtns.forEach(b => {
                        b.classList.remove("active");
                        b.classList.remove("text-[#ccf799]");
                        b.classList.add("text-zinc-400");
                    });
                    btn.classList.add("active");
                    btn.classList.add("text-[#ccf799]");
                    btn.classList.remove("text-zinc-400");

                    panes.forEach(p => p.classList.add("hidden"));

                    activeTitle.textContent = btn.innerText.replace(/[^\w\s&]/gi, '').trim();

                    const target = document.getElementById(`pane-${paneKey}`);
                    if (target) {
                        target.classList.remove("hidden");
                    } else if (genericPane) {
                        genericHeading.textContent = `${activeTitle.textContent} Panel`;
                        genericPane.classList.remove("hidden");
                    }
                });
            });

            // Quick search filter in user table
            const searchInput = document.getElementById("admin-search-input");
            if (searchInput) {
                searchInput.addEventListener("input", (e) => {
                    const term = e.target.value.toLowerCase();
                    const rows = document.querySelectorAll("#users-table .table-row");
                    rows.forEach(row => {
                        row.style.display = row.innerText.toLowerCase().includes(term) ? "" : "none";
                    });
                });
            }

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

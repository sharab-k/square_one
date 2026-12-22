<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us — Square One</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/index.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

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
    </style>
</head>
<body class="min-h-screen overflow-x-hidden flex flex-col justify-between relative bg-black text-white">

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
            <a href="{{ route('contact') }}" class="mobile-nav-link text-white transition duration-300 flex items-center justify-between group py-2 border-b border-neutral-900">
                <span>Contact</span> <span class="text-2xl text-white transition">→</span>
            </a>
        </nav>

        <div class="mobile-nav-footer w-full flex flex-col space-y-4 pt-6 border-t border-neutral-900">
            <button class="open-demo-trigger w-full bg-white text-black font-extrabold py-4 rounded-full text-center hover:bg-neutral-200 transition duration-300">
                Book a demo
            </button>
        </div>
    </div>

    <!-- MAIN NAVBAR (Exact same structure & styles as Services/Pricing/Home) -->
    <header class="w-full sticky top-0 z-50 px-6 md:px-12 py-6" style="background-color: var(--bg-black);">
        <div class="max-w-7xl mx-auto flex justify-between items-center w-full gap-4 relative">
            
            <div class="text-2xl font-extrabold tracking-tight text-white cursor-pointer shrink-0">
                <a href="{{ route('home') }}" class="navbar_heading">S Q U A R E  O N E</a> 
            </div>
            
            <nav class="hidden lg:flex items-center space-x-6 xl:space-x-8 text-sm font-medium text-neutral-400 whitespace-nowrap overflow-hidden">
                <a href="{{ route('services') }}" class="hover:text-white transition duration-200 flex items-center gap-1">Services </a>
                <a href="{{ route('ourwork') }}" class="hover:text-white transition duration-200">Our work</a>
                <a href="{{ route('whyus') }}" class="hover:text-white transition duration-200 flex items-center gap-1">Why us </a>
                <a href="{{ route('pricing') }}" class="hover:text-white transition duration-200">Pricing</a>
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

    <!-- CONTACT HERO & PREMIUM FORM SECTION -->
    <main class="w-full flex-grow relative z-10 py-12 md:py-16 px-6 md:px-12">
        <div class="max-w-6xl mx-auto">
            
            <!-- Header Title -->
            <div class="text-center max-w-3xl mx-auto mb-16 md:mb-20 space-y-4">
                <span class="text-[11px] md:text-xs font-bold tracking-[0.25em] uppercase text-neutral-400 block">
                    GET IN TOUCH
                </span>
                <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-normal tracking-tight text-white leading-[1.05]">
                    Let’s build something <span class="font-serif italic text-zinc-400">extraordinary</span> together.
                </h1>
                <p class="text-neutral-400 text-sm md:text-base max-w-xl mx-auto font-light leading-relaxed pt-2">
                    Have a project in mind, need creative subscription bandwidth, or want a custom design pipeline? Send us a message and our team will get back to you within 24 hours.
                </p>
            </div>

            <!-- Two-Column Contact Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                
                <!-- Left Details Rail -->
                <div class="lg:col-span-5 space-y-8 w-full min-w-0">
                    <div class="p-6 sm:p-8 md:p-10 rounded-3xl bg-[#0d0d0d] border border-white/10 space-y-8 shadow-2xl backdrop-blur-sm overflow-hidden">
                        <div>
                            <h3 class="text-xl font-semibold tracking-tight text-white mb-2">Direct Channels</h3>
                            <p class="text-xs md:text-sm text-neutral-400 font-light leading-relaxed">
                                Connect directly with our studio leads for enterprise inquiries or partnership discussions.
                            </p>
                        </div>

                        <div class="space-y-4 pt-2 border-t border-white/10">
                            <div class="flex items-start gap-3.5 sm:gap-4 min-w-0">
                                <div class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center shrink-0 text-white mt-0.5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <span class="text-[10px] uppercase font-bold tracking-widest text-neutral-400 block mb-0.5">General Inquiries</span>
                                    <a href="mailto:Squareone474@gmail.com" class="text-xs sm:text-sm font-medium text-white hover:underline transition break-all block">Squareone474@gmail.com</a>
                                </div>
                            </div>

                            <div class="flex items-start gap-3.5 sm:gap-4 min-w-0">
                                <div class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center shrink-0 text-white mt-0.5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <span class="text-[10px] uppercase font-bold tracking-widest text-neutral-400 block mb-0.5">Fast-Track Studio</span>
                                    <a href="mailto:Squareonewww.hot@gmail.com" class="text-xs sm:text-sm font-medium text-white hover:underline transition break-all block">Squareonewww.hot@gmail.com</a>
                                </div>
                            </div>
                        </div>

                        <div class="pt-6 border-t border-white/10 space-y-3">
                            <span class="text-[10px] uppercase font-bold tracking-widest text-neutral-400 block">Global Presence</span>
                            <p class="text-xs text-neutral-300 font-light leading-relaxed">
                                Operating across timezone hubs in North America, Europe, and Asia for 24/5 synchronous delivery.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Form Container -->
                <div class="lg:col-span-7">
                    <div class="p-8 md:p-12 rounded-3xl bg-[#FCFDFA] text-black shadow-2xl relative border border-zinc-200">
                        <div class="mb-8">
                            <h2 class="text-2xl md:text-3xl font-semibold tracking-tight text-neutral-900">
                                Send us a message
                            </h2>
                            <p class="text-xs md:text-sm text-neutral-500 font-light mt-1">
                                Fill out the form below and we will contact you shortly.
                            </p>
                        </div>

                        <!-- Success Alert -->
                        <div id="contact-success" class="hidden bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl mb-6 text-sm text-center font-medium">
                            ✓ Thank you! Your message has been sent successfully. We will get in touch with you soon.
                        </div>

                        <!-- Error Alert -->
                        <div id="contact-error" class="hidden bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 rounded-2xl mb-6 text-sm text-center font-medium">
                            ✕ Something went wrong. Please check your fields and try again.
                        </div>

                        <form id="contact-page-form" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="flex flex-col space-y-1.5">
                                    <label class="text-[11px] font-bold tracking-wider text-neutral-500 uppercase pl-1">Full Name *</label>
                                    <input type="text" id="contact-name" placeholder="John Doe" class="w-full bg-white border border-neutral-300 rounded-2xl px-5 py-3.5 text-sm text-neutral-900 placeholder-neutral-400 focus:outline-none focus:border-black transition" required>
                                </div>

                                <div class="flex flex-col space-y-1.5">
                                    <label class="text-[11px] font-bold tracking-wider text-neutral-500 uppercase pl-1">Email Address *</label>
                                    <input type="email" id="contact-email" placeholder="john@company.com" class="w-full bg-white border border-neutral-300 rounded-2xl px-5 py-3.5 text-sm text-neutral-900 placeholder-neutral-400 focus:outline-none focus:border-black transition" required>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="flex flex-col space-y-1.5">
                                    <label class="text-[11px] font-bold tracking-wider text-neutral-500 uppercase pl-1">Company / Organization</label>
                                    <input type="text" id="contact-company" placeholder="Acme Inc." class="w-full bg-white border border-neutral-300 rounded-2xl px-5 py-3.5 text-sm text-neutral-900 placeholder-neutral-400 focus:outline-none focus:border-black transition">
                                </div>

                                <div class="flex flex-col space-y-1.5">
                                    <label class="text-[11px] font-bold tracking-wider text-neutral-500 uppercase pl-1">Primary Interest</label>
                                    <div class="relative">
                                        <select id="contact-interest" class="w-full bg-white border border-neutral-300 rounded-2xl px-5 py-3.5 text-sm text-neutral-700 appearance-none focus:outline-none focus:border-black transition cursor-pointer">
                                            <option value="Creative Subscription">Creative Subscription</option>
                                            <option value="Full-Stack Web Development">Full-Stack Web Development</option>
                                            <option value="Branding & Visual Identity">Branding & Visual Identity</option>
                                            <option value="Custom Project Sprint">Custom Project Sprint</option>
                                            <option value="General Consultation">General Consultation</option>
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-neutral-500">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-col space-y-1.5">
                                <label class="text-[11px] font-bold tracking-wider text-neutral-500 uppercase pl-1">Project Details / Message *</label>
                                <textarea id="contact-message" rows="4" placeholder="Tell us about your brand, goals, timeline, and expectations..." class="w-full bg-white border border-neutral-300 rounded-2xl px-5 py-3.5 text-sm text-neutral-900 placeholder-neutral-400 focus:outline-none focus:border-black transition resize-none" required></textarea>
                            </div>

                            <button type="submit" id="contact-submit-btn" class="w-full bg-black text-white font-bold py-4 rounded-full text-center hover:bg-neutral-800 transition duration-300 shadow-lg">
                                Send Message →
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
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

                <div class="col-span-1 md:col-span-2 lg:col-span-2 space-y-4">
                    <h4 class="text-xs font-semibold tracking-wider text-zinc-500 uppercase">Platform</h4>
                    <ul class="space-y-2.5 text-xs md:text-sm text-zinc-400">
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Capabilities</a></li>
                        <li><a href="{{ route('ourwork') }}" class="hover:text-white transition">How it Works</a></li>
                        <li><a href="{{ route('pricing') }}" class="hover:text-white transition">Pricing Models</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Integrations</a></li>
                    </ul>
                </div>

                <div class="col-span-1 md:col-span-2 lg:col-span-2 space-y-4">
                    <h4 class="text-xs font-semibold tracking-wider text-zinc-500 uppercase">Solutions</h4>
                    <ul class="space-y-2.5 text-xs md:text-sm text-zinc-400">
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Enterprise Scale</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Growth Marketing</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Product Design</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">For Agencies</a></li>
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

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Book Demo Modal Triggers
            const openDemoTriggers = document.querySelectorAll(".open-demo-trigger");
            openDemoTriggers.forEach(trigger => {
                trigger.addEventListener("click", () => {
                    if (typeof window.openDemoModal === "function") {
                        window.openDemoModal();
                    }
                });
            });

            // Mobile Menu Toggle
            const openBtn = document.getElementById("menu-open-btn");
            const closeBtn = document.getElementById("menu-close-btn");
            const mobileMenu = document.getElementById("mobile-menu");

            if (openBtn && mobileMenu && closeBtn) {
                openBtn.addEventListener("click", () => {
                    mobileMenu.classList.remove("hidden");
                    mobileMenu.classList.add("flex");
                });
                closeBtn.addEventListener("click", () => {
                    mobileMenu.classList.add("hidden");
                    mobileMenu.classList.remove("flex");
                });
            }

            // Contact Form Submit Handler
            const contactForm = document.getElementById("contact-page-form");
            const successMsg = document.getElementById("contact-success");
            const errorMsg = document.getElementById("contact-error");
            const submitBtn = document.getElementById("contact-submit-btn");

            if (contactForm) {
                contactForm.addEventListener("submit", (e) => {
                    e.preventDefault();
                    submitBtn.disabled = true;
                    submitBtn.innerText = "Sending Message...";

                    setTimeout(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerText = "Send Message →";
                        if (successMsg) {
                            successMsg.classList.remove("hidden");
                            contactForm.reset();
                            setTimeout(() => {
                                successMsg.classList.add("hidden");
                            }, 5000);
                        }
                    }, 800);
                });
            }
        });
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>StudyPowerHub | Empower Your Learning</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|outfit:500,700,800,900&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-heading { font-family: 'Outfit', sans-serif; }
        
        .blob {
            position: absolute;
            filter: blur(80px);
            z-index: -1;
            opacity: 0.6;
            animation: move 10s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(0, 0) scale(1); }
            to { transform: translate(20px, -20px) scale(1.1); }
        }
    </style>
</head>
<body class="antialiased bg-slate-50 text-slate-800 selection:bg-indigo-500 selection:text-white overflow-x-hidden">
    
    <!-- Background Elements -->
    <div class="blob bg-indigo-300 w-[500px] h-[500px] rounded-full top-[-100px] right-[-100px]"></div>
    <div class="blob bg-purple-300 w-[400px] h-[400px] rounded-full bottom-[-100px] left-[-100px]" style="animation-delay: -5s"></div>

    <div class="min-h-screen flex flex-col relative z-0">
        
        <!-- Sticky Navbar with AlpineJS for Mobile Menu -->
        <nav x-data="{ mobileMenuOpen: false, scrolled: false }" 
             @scroll.window="scrolled = (window.pageYOffset > 20)"
             :class="{ 'bg-white/80 backdrop-blur-md shadow-sm border-b border-slate-200/50 py-4': scrolled, 'bg-transparent py-6': !scrolled }"
             class="fixed w-full top-0 z-50 transition-all duration-300">
            <div class="container mx-auto px-6 flex justify-between items-center">
                
                <!-- Logo -->
                <a href="#" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-indigo-200 group-hover:scale-105 transition-transform">
                        S
                    </div>
                    <span class="font-heading font-extrabold text-2xl tracking-tight text-slate-900 group-hover:text-indigo-600 transition-colors">StudyPowerHub</span>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="#features" class="font-semibold text-slate-600 hover:text-indigo-600 transition-colors">Features</a>
                    <a href="#how-it-works" class="font-semibold text-slate-600 hover:text-indigo-600 transition-colors">How it works</a>
                    
                    <div class="h-6 w-px bg-slate-200"></div>

                    @if (Route::has('login'))
                        <div class="flex items-center gap-4">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="font-semibold text-indigo-600 hover:text-indigo-800 transition-colors">Go to Dashboard &rarr;</a>
                            @else
                                <a href="{{ route('login') }}" class="font-semibold text-slate-600 hover:text-indigo-600 transition-colors">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-6 py-2.5 rounded-full bg-slate-900 text-white font-semibold hover:bg-indigo-600 transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                        Get Started Free
                                    </a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>

                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-slate-600 focus:outline-none">
                    <svg x-show="!mobileMenuOpen" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    <svg x-show="mobileMenuOpen" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Mobile Menu Dropdown -->
            <div x-show="mobileMenuOpen" 
                 x-transition.opacity
                 class="md:hidden absolute top-full left-0 w-full bg-white shadow-xl border-b border-slate-100 py-4 px-6 flex flex-col gap-4" style="display: none;">
                <a href="#features" class="font-semibold text-slate-700 py-2 border-b border-slate-50">Features</a>
                <a href="#how-it-works" class="font-semibold text-slate-700 py-2 border-b border-slate-50">How it works</a>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="font-semibold text-indigo-600 py-2">Go to Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-slate-700 py-2">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-center px-6 py-3 rounded-xl bg-indigo-600 text-white font-bold mt-2">Get Started Free</a>
                        @endif
                    @endauth
                @endif
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="flex-1 flex items-center justify-center container mx-auto px-6 pt-32 pb-20 mt-10">
            <div class="max-w-5xl text-center flex flex-col items-center">
                <div class="inline-flex items-center gap-2 mb-8 px-4 py-2 rounded-full border border-indigo-200 bg-white/50 backdrop-blur-sm text-indigo-700 font-semibold text-sm shadow-sm animate-bounce-slow">
                    <span class="relative flex h-3 w-3">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-3 w-3 bg-indigo-500"></span>
                    </span>
                    Now powered by Gemini 2.5 AI
                </div>
                
                <h1 class="font-heading text-6xl md:text-8xl font-black text-slate-900 tracking-tight leading-[1.1] mb-8">
                    Supercharge your <br class="hidden md:block"/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-500">learning journey</span>
                </h1>
                
                <p class="text-xl md:text-2xl text-slate-600 mb-12 max-w-3xl leading-relaxed font-medium">
                    StudyPowerHub gives you all the tools you need to organize your schedule, track attendance, solve queries with AI, and collaborate with peers in one beautiful, unified platform.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 w-full sm:w-auto">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="w-full sm:w-auto px-10 py-4 rounded-full bg-slate-900 text-white font-bold text-lg hover:bg-indigo-600 transition-all shadow-xl hover:shadow-indigo-500/30 transform hover:-translate-y-1 flex items-center justify-center gap-2">
                            Start for free
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    @endif
                    <a href="#features" class="w-full sm:w-auto px-10 py-4 rounded-full bg-white text-slate-800 font-bold text-lg border border-slate-200 hover:border-slate-300 hover:bg-slate-50 transition-all shadow-sm flex items-center justify-center">
                        Explore Features
                    </a>
                </div>
            </div>
        </main>

        <!-- How It Works Section -->
        <div id="how-it-works" class="py-24 bg-slate-50 relative z-10">
            <div class="container mx-auto px-6">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="font-heading text-4xl md:text-5xl font-black text-slate-900 mb-6">How StudyPowerHub Works</h2>
                    <p class="text-xl text-slate-600 font-medium">Three simple steps to supercharge your academic performance.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12 max-w-5xl mx-auto">
                    <!-- Step 1 -->
                    <div class="flex flex-col items-center text-center relative">
                        <div class="w-16 h-16 bg-indigo-600 text-white rounded-2xl flex items-center justify-center font-black text-2xl mb-6 shadow-xl shadow-indigo-200 z-10">1</div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-3">Create an Account</h3>
                        <p class="text-slate-600 font-medium">Sign up for free and get instant access to your personalized student dashboard.</p>
                        <div class="hidden md:block absolute top-8 left-1/2 w-full border-t-2 border-dashed border-indigo-200 -z-0"></div>
                    </div>
                    <!-- Step 2 -->
                    <div class="flex flex-col items-center text-center relative">
                        <div class="w-16 h-16 bg-purple-600 text-white rounded-2xl flex items-center justify-center font-black text-2xl mb-6 shadow-xl shadow-purple-200 z-10">2</div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-3">Organize Your Data</h3>
                        <p class="text-slate-600 font-medium">Upload your notes, create study groups, and track your daily attendance dynamically.</p>
                        <div class="hidden md:block absolute top-8 left-1/2 w-full border-t-2 border-dashed border-purple-200 -z-0"></div>
                    </div>
                    <!-- Step 3 -->
                    <div class="flex flex-col items-center text-center relative">
                        <div class="w-16 h-16 bg-emerald-500 text-white rounded-2xl flex items-center justify-center font-black text-2xl mb-6 shadow-xl shadow-emerald-200 z-10">3</div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-3">Learn with AI</h3>
                        <p class="text-slate-600 font-medium">Ask Gemini API for help, chat with peers, and see your grades soar!</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div id="features" class="py-24 bg-white/50 backdrop-blur-3xl border-t border-slate-200/50">
            <div class="container mx-auto px-6">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="font-heading text-4xl md:text-5xl font-black text-slate-900 mb-6">Powerful Modules for Every Student</h2>
                    <p class="text-xl text-slate-600 font-medium">Everything you need to excel in your studies, beautifully organized in one place.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" class="group bg-white rounded-3xl p-8 border border-slate-200 shadow-sm hover:shadow-2xl hover:-translate-y-2 hover:border-indigo-300 transition-all duration-300 flex flex-col items-start relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-6 opacity-5 group-hover:opacity-10 transition-opacity">
                            <svg class="w-32 h-32 text-indigo-900" fill="currentColor" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </div>
                        <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </div>
                        <h3 class="text-2xl font-black text-slate-900 mb-3 font-heading">Dashboard</h3>
                        <p class="text-slate-600 leading-relaxed font-medium">Get a high-level overview of your notes, attendance, and latest messages in real-time.</p>
                    </a>

                    <!-- Notes -->
                    <a href="{{ route('notes.index') }}" class="group bg-white rounded-3xl p-8 border border-slate-200 shadow-sm hover:shadow-2xl hover:-translate-y-2 hover:border-blue-300 transition-all duration-300 flex flex-col items-start relative overflow-hidden">
                        <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h3 class="text-2xl font-black text-slate-900 mb-3 font-heading">Notes Hub</h3>
                        <p class="text-slate-600 leading-relaxed font-medium">Upload, share, and download PDF and DOCX study materials securely across your devices.</p>
                    </a>

                    <!-- AI Assistant -->
                    <a href="{{ route('ai.assistant.index') }}" class="group bg-white rounded-3xl p-8 border border-slate-200 shadow-sm hover:shadow-2xl hover:-translate-y-2 hover:border-purple-300 transition-all duration-300 flex flex-col items-start relative overflow-hidden">
                        <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <h3 class="text-2xl font-black text-slate-900 mb-3 font-heading">AI Assistant</h3>
                        <p class="text-slate-600 leading-relaxed font-medium">Ask the powerful Gemini AI anything! Get instant study help, problem solving, and answers.</p>
                    </a>

                    <!-- Premium Plans -->
                    <a href="{{ route('subscription.index') }}" class="group bg-white rounded-3xl p-8 border border-slate-200 shadow-sm hover:shadow-2xl hover:-translate-y-2 hover:border-emerald-300 transition-all duration-300 flex flex-col items-start relative overflow-hidden">
                        <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                            <span class="text-3xl">💎</span>
                        </div>
                        <h3 class="text-2xl font-black text-slate-900 mb-3 font-heading">Premium Plans</h3>
                        <p class="text-slate-600 leading-relaxed font-medium">Upgrade to Premium for unlimited notes and access to AI-powered features for just ₹9.</p>
                    </a>

                    <!-- Group Chat -->
                    <a href="{{ route('groups.index') }}" class="group bg-white rounded-3xl p-8 border border-slate-200 shadow-sm hover:shadow-2xl hover:-translate-y-2 hover:border-rose-300 transition-all duration-300 flex flex-col items-start relative overflow-hidden">
                        <div class="w-14 h-14 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-rose-600 group-hover:text-white transition-colors">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path></svg>
                        </div>
                        <h3 class="text-2xl font-black text-slate-900 mb-3 font-heading">Group Chat</h3>
                        <p class="text-slate-600 leading-relaxed font-medium">Create or join study groups to collaborate in real-time with an AJAX-powered chat.</p>
                    </a>

                    <!-- Admin Panel -->
                    <a href="{{ route('admin.dashboard') }}" class="group bg-white rounded-3xl p-8 border border-slate-200 shadow-sm hover:shadow-2xl hover:-translate-y-2 hover:border-amber-400 transition-all duration-300 flex flex-col items-start relative overflow-hidden">
                        <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-amber-500 group-hover:text-white transition-colors">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <h3 class="text-2xl font-black text-slate-900 mb-3 font-heading">Admin Panel</h3>
                        <p class="text-slate-600 leading-relaxed font-medium">Secured role-based access control with live statistics for managing the entire platform.</p>
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-white border-t border-slate-200/60 pt-16 pb-8 mt-auto relative overflow-hidden">
            <!-- Decorative background elements -->
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full max-w-7xl pointer-events-none opacity-30">
                <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[60%] rounded-full bg-gradient-to-br from-indigo-100 to-transparent blur-3xl"></div>
                <div class="absolute bottom-[-10%] right-[-5%] w-[30%] h-[50%] rounded-full bg-gradient-to-tl from-purple-100 to-transparent blur-3xl"></div>
            </div>

            <div class="container mx-auto px-6 relative z-10">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                    
                    <!-- Brand Section -->
                    <div class="col-span-1 md:col-span-2">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center text-white font-bold text-xl shadow-md shadow-indigo-200">
                                S
                            </div>
                            <span class="font-heading font-black text-2xl text-slate-900 tracking-tight">StudyPowerHub</span>
                        </div>
                        <p class="text-slate-500 font-medium leading-relaxed max-w-sm mb-8">
                            Your ultimate platform for organizing studies, sharing notes, and learning smarter. Join thousands of students boosting their productivity every day.
                        </p>
                        <!-- Social Icons -->
                        <div class="flex items-center gap-4">
                            <a href="#" class="w-10 h-10 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all shadow-sm">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all shadow-sm">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all shadow-sm">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Quick Links -->
                    <div class="col-span-1">
                        <h4 class="font-bold text-slate-900 mb-6 uppercase tracking-wider text-sm">Product</h4>
                        <ul class="space-y-4">
                            <li><a href="#features" class="text-slate-500 hover:text-indigo-600 font-medium transition-colors">Features</a></li>
                            <li><a href="{{ route('subscription.index') }}" class="text-slate-500 hover:text-indigo-600 font-medium transition-colors">Pricing</a></li>
                            <li><a href="{{ route('groups.index') }}" class="text-slate-500 hover:text-indigo-600 font-medium transition-colors">Study Groups</a></li>
                            <li><a href="{{ route('ai.assistant.index') }}" class="text-slate-500 hover:text-indigo-600 font-medium transition-colors">AI Assistant</a></li>
                        </ul>
                    </div>

                    <!-- Legal Links -->
                    <div class="col-span-1">
                        <h4 class="font-bold text-slate-900 mb-6 uppercase tracking-wider text-sm">Company</h4>
                        <ul class="space-y-4">
                            <li><a href="{{ route('contact') }}" class="text-slate-500 hover:text-indigo-600 font-medium transition-colors">Contact Us</a></li>
                            <li><a href="{{ route('privacy') }}" class="text-slate-500 hover:text-indigo-600 font-medium transition-colors">Privacy Policy</a></li>
                            <li><a href="{{ route('terms') }}" class="text-slate-500 hover:text-indigo-600 font-medium transition-colors">Terms of Service</a></li>
                            <li><a href="#" class="text-slate-500 hover:text-indigo-600 font-medium transition-colors">Help Center</a></li>
                        </ul>
                    </div>

                </div>
                
                <div class="pt-8 border-t border-slate-200/80 flex flex-col md:flex-row items-center justify-between gap-4">
                    <p class="text-slate-500 font-medium text-sm">
                        &copy; {{ date('Y') }} StudyPowerHub. All rights reserved.
                    </p>
                    <div class="flex items-center gap-2 text-sm font-medium text-slate-400">
                        Made with <svg class="w-4 h-4 text-rose-500 mx-1" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg> for students everywhere.
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>

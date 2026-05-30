<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'StudyPowerHub') }} - @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|outfit:500,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-heading { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-800">
    <div class="min-h-screen flex flex-col md:flex-row" x-data="notificationApp()">
        <!-- Sidebar Navigation -->
        <aside class="w-full md:w-64 bg-indigo-900 text-white flex flex-col shadow-xl z-10 hidden md:flex">
            <div class="p-6 flex items-center justify-between border-b border-indigo-800">
                <a href="{{ url('/') }}" class="font-heading font-bold text-2xl tracking-tight text-white hover:text-indigo-200 transition-colors">StudyPowerHub</a>
            </div>
            
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="{{ url('/') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-indigo-200 hover:bg-indigo-800 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span class="font-medium">Home Website</span>
                </a>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white' }} transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="{{ route('ai.assistant.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-indigo-200 hover:bg-indigo-800 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    <span class="font-medium">AI Assistant</span>
                </a>
                <a href="{{ route('notes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-indigo-200 hover:bg-indigo-800 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span class="font-medium">Notes</span>
                </a>
                <a href="{{ route('groups.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-indigo-200 hover:bg-indigo-800 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span class="font-medium">Study Groups</span>
                </a>
                <a href="{{ route('subscription.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('subscription.*') ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white' }} transition-colors">
                    <span class="text-xl">💎</span>
                    <span class="font-medium">Premium Plans</span>
                </a>

                <!-- Notifications Toggle -->
                <button @click="showNotifications = true" class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-indigo-200 hover:bg-indigo-800 hover:text-white transition-colors relative">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <span class="font-medium">Notifications</span>
                    </div>
                    <span x-show="unreadCount > 0" x-text="unreadCount" class="bg-rose-500 text-white text-xs font-bold px-2 py-0.5 rounded-full" style="display: none;"></span>
                </button>

                @if(auth()->check() && auth()->user()->role === 'admin')
                <div class="pt-4 mt-4 border-t border-indigo-800/50">
                    <p class="px-4 text-xs font-semibold text-indigo-300 uppercase tracking-wider mb-2">Admin Tools</p>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white' }} transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span class="font-medium">Admin Panel</span>
                    </a>
                    <a href="{{ route('admin.notes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.notes.*') ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white' }} transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span class="font-medium">Manage Notes</span>
                    </a>
                    <a href="{{ route('admin.groups.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.groups.*') ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white' }} transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span class="font-medium">Manage Groups</span>
                    </a>
                </div>
                @endif
            </nav>
            
            <div class="p-4 border-t border-indigo-800">
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 px-4 py-3 w-full rounded-xl text-indigo-200 hover:bg-red-500 hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <span class="font-medium">Log Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col h-screen overflow-y-auto">
            <header class="md:hidden bg-indigo-900 text-white p-4 flex justify-between items-center shadow-md">
                <a href="{{ url('/') }}" class="font-heading font-bold text-xl">StudyPowerHub</a>
                <div class="flex items-center gap-4">
                    <button @click="showNotifications = true" class="relative text-indigo-200 hover:text-white focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <span x-show="unreadCount > 0" class="absolute -top-1 -right-1 flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-rose-500"></span>
                        </span>
                    </button>
                    <button id="mobile-menu-btn" class="text-indigo-200 hover:text-white focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                </div>
            </header>

            <div class="p-6 md:p-10 flex-1">
                @hasSection('content')
                    @yield('content')
                @else
                    {{ $slot ?? '' }}
                @endif
            </div>
        </main>

        <!-- Slide-over Notification Panel -->
        <div x-show="showNotifications" class="relative z-50" aria-labelledby="slide-over-title" role="dialog" aria-modal="true" style="display: none;">
            <!-- Background backdrop -->
            <div x-show="showNotifications" 
                 x-transition:enter="ease-in-out duration-500" 
                 x-transition:enter-start="opacity-0" 
                 x-transition:enter-end="opacity-100" 
                 x-transition:leave="ease-in-out duration-500" 
                 x-transition:leave-start="opacity-100" 
                 x-transition:leave-end="opacity-0" 
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" 
                 @click="showNotifications = false"></div>

            <div class="fixed inset-0 overflow-hidden pointer-events-none">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <!-- Slide-over panel -->
                        <div x-show="showNotifications" 
                             @click.away="showNotifications = false"
                             x-transition:enter="transform transition ease-in-out duration-500 sm:duration-700" 
                             x-transition:enter-start="translate-x-full" 
                             x-transition:enter-end="translate-x-0" 
                             x-transition:leave="transform transition ease-in-out duration-500 sm:duration-700" 
                             x-transition:leave-start="translate-x-0" 
                             x-transition:leave-end="translate-x-full" 
                             class="pointer-events-auto w-screen max-w-md">
                            
                            <div class="flex h-full flex-col overflow-y-scroll bg-slate-50 shadow-2xl">
                                <!-- Panel Header -->
                                <div class="px-6 py-6 bg-white border-b border-slate-100 shadow-sm flex items-center justify-between sticky top-0 z-10">
                                    <div>
                                        <h2 class="text-2xl font-black text-slate-900 flex items-center gap-2 font-heading" id="slide-over-title">
                                            Notifications
                                        </h2>
                                        <p class="text-sm text-slate-500 mt-1">Stay updated with your study groups.</p>
                                    </div>
                                    <button @click="showNotifications = false" type="button" class="relative p-2 rounded-xl bg-slate-50 text-slate-400 hover:text-slate-600 hover:bg-slate-100 focus:outline-none transition-colors">
                                        <span class="sr-only">Close panel</span>
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                                
                                <!-- Panel Actions -->
                                <div class="px-6 py-3 flex justify-between items-center bg-white border-b border-slate-100">
                                    <span class="text-sm font-semibold text-slate-600">
                                        <span x-text="unreadCount"></span> unread
                                    </span>
                                    <button @click="markAllAsRead" x-show="unreadCount > 0" class="text-sm font-bold text-indigo-600 hover:text-indigo-800 transition-colors flex items-center gap-1 bg-indigo-50 px-3 py-1.5 rounded-lg hover:bg-indigo-100">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Mark all read
                                    </button>
                                </div>
                                
                                <!-- Panel Content -->
                                <div class="relative flex-1 p-4 sm:p-6">
                                    <div class="space-y-4">
                                        @if(auth()->check() && auth()->user()->notifications->isEmpty())
                                            <div class="flex flex-col items-center justify-center h-64 text-center">
                                                <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mb-5 shadow-sm border border-slate-100 text-slate-300">
                                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                                </div>
                                                <h3 class="text-lg font-bold text-slate-700 mb-1">All Caught Up!</h3>
                                                <p class="text-slate-500 text-sm">You don't have any new notifications.</p>
                                            </div>
                                        @elseif(auth()->check())
                                            @foreach(auth()->user()->notifications as $notification)
                                                <div class="notification-item relative p-5 bg-white rounded-2xl shadow-sm border {{ $notification->unread() ? 'border-indigo-200 ring-1 ring-indigo-50 shadow-indigo-100/50' : 'border-slate-100 opacity-75' }} transition-all duration-300 hover:shadow-md hover:-translate-y-0.5 group">
                                                    @if($notification->unread())
                                                        <span class="unread-dot absolute top-5 right-5 w-2.5 h-2.5 bg-indigo-600 rounded-full shadow-sm shadow-indigo-200"></span>
                                                    @endif
                                                    <div class="flex gap-4">
                                                        <div class="icon-container w-12 h-12 rounded-xl {{ $notification->unread() ? 'bg-indigo-50 text-indigo-600' : 'bg-slate-50 text-slate-400' }} flex items-center justify-center shrink-0">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                        </div>
                                                        <div class="flex-1 pr-6">
                                                            <p class="msg-text text-sm font-medium {{ $notification->unread() ? 'text-slate-900' : 'text-slate-600' }} leading-relaxed">
                                                                {{ $notification->data['message'] ?? 'You have a new notification.' }}
                                                            </p>
                                                            <p class="text-xs font-semibold text-slate-400 mt-2 flex items-center gap-1">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                                {{ $notification->created_at->diffForHumans() }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('notificationApp', () => ({
                showNotifications: false,
                unreadCount: {{ auth()->check() ? auth()->user()->unreadNotifications->count() : 0 }},
                isMarking: false,

                markAllAsRead() {
                    if (this.isMarking || this.unreadCount === 0) return;
                    this.isMarking = true;
                    
                    fetch('{{ route('notifications.markAllRead') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    }).then(() => {
                        this.unreadCount = 0;
                        this.isMarking = false;
                        
                        // Visually update all items
                        document.querySelectorAll('.notification-item').forEach(el => {
                            el.classList.remove('border-indigo-200', 'ring-1', 'ring-indigo-50', 'shadow-indigo-100/50');
                            el.classList.add('border-slate-100', 'opacity-75');
                            
                            const dot = el.querySelector('.unread-dot');
                            if(dot) dot.remove();
                            
                            const iconContainer = el.querySelector('.icon-container');
                            if(iconContainer) {
                                iconContainer.classList.remove('bg-indigo-50', 'text-indigo-600');
                                iconContainer.classList.add('bg-slate-50', 'text-slate-400');
                            }
                            
                            const text = el.querySelector('.msg-text');
                            if(text) {
                                text.classList.remove('text-slate-900');
                                text.classList.add('text-slate-600');
                            }
                        });
                    }).catch(err => {
                        console.error('Failed to mark as read', err);
                        this.isMarking = false;
                    });
                }
            }));
        });

        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('mobile-menu-btn');
            const sidebar = document.querySelector('aside');
            if(btn && sidebar) {
                btn.addEventListener('click', () => {
                    sidebar.classList.toggle('hidden');
                    sidebar.classList.toggle('absolute');
                    sidebar.classList.toggle('inset-0');
                    sidebar.classList.toggle('z-40');
                });
            }
        });
    </script>
</body>
</html>

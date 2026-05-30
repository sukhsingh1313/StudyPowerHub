@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="mb-10">
            <h1 class="font-heading text-4xl font-extrabold text-slate-900 flex items-center gap-4">
                Admin Control Panel
                <span class="px-3 py-1 bg-red-100 text-red-700 text-sm font-bold rounded-full border border-red-200">Restricted Access</span>
            </h1>
            <p class="text-slate-500 mt-2 text-lg">Platform statistics and management overview.</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Users Stat Card -->
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                <div class="flex items-center gap-5">
                    <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Total Users</p>
                        <h3 class="text-3xl font-black text-slate-900 mt-1">{{ number_format($stats['total_users']) }}</h3>
                    </div>
                </div>
                <div class="mt-6">
                    <a href="{{ route('admin.users.index') }}" class="w-full inline-block text-center py-2.5 bg-indigo-50 text-indigo-700 font-medium rounded-xl hover:bg-indigo-100 transition-colors">
                        Manage Users
                    </a>
                </div>
            </div>

            <!-- Notes Stat Card -->
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm relative overflow-hidden group hover:shadow-md transition-shadow">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:scale-110 transition-transform duration-500 text-emerald-600">
                    <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <div class="relative z-10 flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-700">Notes Uploaded</h3>
                </div>
                <div class="relative z-10">
                    <span class="font-heading text-5xl font-extrabold text-slate-900">{{ number_format($stats['total_notes']) }}</span>
                </div>
            </div>

            <!-- Study Groups Stat Card -->
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm relative overflow-hidden group hover:shadow-md transition-shadow">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:scale-110 transition-transform duration-500 text-purple-600">
                    <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div class="relative z-10 flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-700">Active Study Groups</h3>
                </div>
                <div class="relative z-10">
                    <span class="font-heading text-5xl font-extrabold text-slate-900">{{ number_format($stats['total_groups']) }}</span>
                </div>
            </div>

        </div>

        <!-- Recent Activity Section -->
        <div class="mt-10 grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Recent Users -->
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex flex-col h-full">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        Recently Joined Users
                    </h3>
                    <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-indigo-600 hover:underline">View All</a>
                </div>
                
                <div class="flex-1 space-y-4">
                    @forelse($recentUsers as $user)
                        <div class="flex items-center gap-4 p-3 bg-slate-50 rounded-xl">
                            <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold shrink-0">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-slate-900 truncate">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $user->email }}</p>
                            </div>
                            <div class="text-xs font-semibold text-slate-400 whitespace-nowrap">
                                {{ $user->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 italic">No users found.</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent Notes -->
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex flex-col h-full">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Recently Uploaded Notes
                    </h3>
                    <a href="{{ route('admin.notes.index') ?? '#' }}" class="text-sm font-semibold text-emerald-600 hover:underline">Manage All</a>
                </div>
                
                <div class="flex-1 space-y-4">
                    @forelse($recentNotes as $note)
                        <div class="flex items-center gap-4 p-3 bg-slate-50 rounded-xl">
                            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-slate-900 truncate" title="{{ $note->title }}">{{ $note->title }}</p>
                                <p class="text-xs text-slate-500 truncate">by {{ $note->user->name ?? 'Unknown' }}</p>
                            </div>
                            <div class="text-xs font-semibold text-slate-400 whitespace-nowrap">
                                {{ $note->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 italic">No notes found.</p>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Broadcast Notification Section -->
        <div class="mt-10 bg-white rounded-2xl p-8 border border-slate-100 shadow-sm relative overflow-hidden">
            <!-- Decorative Background -->
            <div class="absolute top-0 right-0 -mr-16 -mt-16 text-rose-50 opacity-50 pointer-events-none">
                <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 24 24"><path d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
            </div>

            <div class="relative z-10 flex items-center gap-4 mb-6">
                <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-slate-900">Broadcast Notification</h3>
                    <p class="text-sm text-slate-500">Send an alert or message to all active users on the platform.</p>
                </div>
            </div>

            <form action="{{ route('admin.broadcast') }}" method="POST" class="relative z-10">
                @csrf
                <div class="mb-4">
                    <label for="message" class="block text-sm font-semibold text-slate-700 mb-2">Message Content</label>
                    <textarea name="message" id="message" rows="3" required class="w-full border-slate-200 rounded-xl focus:ring-rose-500 focus:border-rose-500 bg-slate-50/50 py-3 px-4" placeholder="Type your announcement here..."></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-rose-600 text-white font-medium rounded-xl hover:bg-rose-700 transition-colors shadow-md shadow-rose-200 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        Send Broadcast
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection

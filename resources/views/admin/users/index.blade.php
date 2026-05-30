@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 text-emerald-700 p-4 rounded-xl border border-emerald-200">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 bg-rose-50 text-rose-700 p-4 rounded-xl border border-rose-200">
                {{ session('error') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-black text-slate-900 font-heading">User Management</h1>
                <p class="text-slate-500 mt-1">Manage platform users, their roles, and access statuses.</p>
            </div>
            
            <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 bg-white text-slate-700 font-medium rounded-xl border border-slate-300 hover:bg-slate-50 transition-colors shadow-sm flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Dashboard
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-medium text-sm">
                            <th class="p-4">User</th>
                            <th class="p-4">Email</th>
                            <th class="p-4">Role</th>
                            <th class="p-4">Joined</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Subscription</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($users as $user)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <span class="font-bold text-slate-900">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="p-4 text-slate-600">{{ $user->email }}</td>
                            <td class="p-4">
                                @if($user->role === 'admin')
                                    <span class="bg-purple-100 text-purple-700 text-xs font-bold px-2.5 py-1 rounded-md">Admin</span>
                                @else
                                    <span class="bg-slate-100 text-slate-600 text-xs font-bold px-2.5 py-1 rounded-md">Student</span>
                                @endif
                            </td>
                            <td class="p-4 text-slate-500 text-sm">{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="p-4">
                                @if($user->is_banned)
                                    <span class="bg-rose-100 text-rose-700 text-xs font-bold px-2.5 py-1 rounded-md flex items-center inline-flex gap-1 w-max">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                        Banned
                                    </span>
                                @else
                                    <span class="bg-emerald-100 text-emerald-700 text-xs font-bold px-2.5 py-1 rounded-md flex items-center inline-flex gap-1 w-max">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        Active
                                    </span>
                                @endif
                            </td>
                            <td class="p-4">
                                @if($user->is_premium)
                                    <span class="bg-amber-100 text-amber-700 text-xs font-bold px-2.5 py-1 rounded-md flex items-center inline-flex gap-1 w-max">
                                        Premium
                                    </span>
                                @else
                                    <span class="bg-slate-100 text-slate-600 text-xs font-bold px-2.5 py-1 rounded-md flex items-center inline-flex gap-1 w-max">
                                        Free
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-right">
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.toggle_premium', $user->id) }}" method="POST" class="inline-block mr-2">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors {{ $user->is_premium ? 'bg-amber-50 text-amber-600 hover:bg-amber-100' : 'bg-indigo-50 text-indigo-600 hover:bg-indigo-100' }}">
                                            {{ $user->is_premium ? 'Revoke Premium' : 'Grant Premium' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.users.toggle_ban', $user->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors {{ $user->is_banned ? 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100' : 'bg-rose-50 text-rose-600 hover:bg-rose-100' }}">
                                            {{ $user->is_banned ? 'Unban' : 'Ban' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400 italic">It's you!</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

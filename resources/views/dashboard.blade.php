@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="font-heading text-4xl font-extrabold text-slate-900 tracking-tight">
                Welcome back, {{ auth()->user()->name }}! 👋
            </h1>
            <p class="mt-2 text-slate-500 text-lg">Here's what's happening with your studies today.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('notes.create') }}" class="px-5 py-2.5 bg-indigo-600 text-white font-medium rounded-xl hover:bg-indigo-700 transition-colors shadow-md shadow-indigo-200">
                + Upload Note
            </a>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <!-- Notes Stat -->
        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-1">Your Notes</p>
                <div class="flex items-baseline gap-2">
                    <span id="stat-notes" class="text-3xl font-extrabold text-slate-900">{{ $stats['total_notes'] ?? 0 }}</span>
                </div>
            </div>
        </div>

        <!-- Attendance Stat -->
        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-1">Attendance Status</p>
                <div class="flex items-baseline gap-2">
                    @php
                        $attendance = auth()->user()->attendances()->first();
                        $percentage = $attendance && $attendance->total_classes > 0 
                            ? round(($attendance->attended / $attendance->total_classes) * 100) 
                            : 0;
                    @endphp
                    <span id="stat-attendance" class="text-3xl font-extrabold text-slate-900">{{ $percentage }}%</span>
                    <span class="text-sm font-medium text-slate-400">Average</span>
                </div>
            </div>
        </div>

        <!-- Messages Stat -->
        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-1">Total Messages</p>
                <div class="flex items-baseline gap-2">
                    <span id="stat-messages" class="text-3xl font-extrabold text-slate-900">{{ $stats['unread_messages'] ?? 0 }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Followed Users Feed -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-indigo-50/50">
                <div class="flex items-center gap-2">
                    <span class="text-indigo-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </span>
                    <h3 class="font-bold text-lg text-slate-800">Your Feed</h3>
                </div>
                <a href="{{ route('notes.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">Browse Notes</a>
            </div>
            <div class="p-0">
                @if(isset($feedNotes) && $feedNotes->isEmpty())
                    <div class="p-8 text-center text-slate-500">
                        <p>No notes from people you follow.</p>
                        <a href="{{ route('dashboard') }}" class="text-indigo-600 font-medium text-sm hover:underline mt-2 inline-block">Find top contributors</a>
                    </div>
                @elseif(isset($feedNotes))
                    <ul class="divide-y divide-slate-100">
                        @foreach($feedNotes as $note)
                        <li class="p-4 hover:bg-slate-50 transition-colors">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-slate-600 shrink-0">
                                    {{ substr($note->user->name, 0, 1) }}
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <a href="{{ route('profile.show', $note->user) }}" class="font-bold text-slate-800 hover:text-indigo-600">{{ $note->user->name }}</a>
                                            <span class="text-xs text-slate-500 ml-1">uploaded a note</span>
                                        </div>
                                        <span class="text-[10px] font-medium text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">{{ $note->subject }}</span>
                                    </div>
                                    <h4 class="font-bold text-slate-900 mt-1 line-clamp-1" title="{{ $note->title }}">
                                        <a href="{{ route('notes.show', $note) }}" class="hover:text-indigo-600 hover:underline">{{ $note->title }}</a>
                                    </h4>
                                    <div class="flex items-center gap-4 mt-2">
                                        <span class="text-xs text-slate-500 flex items-center gap-1"><span class="text-rose-500">❤️</span> {{ $note->likes_count ?? $note->likes->count() }}</span>
                                        <span class="text-xs text-slate-400">{{ $note->created_at->diffForHumans() }}</span>
                                        <a href="{{ route('notes.download', $note) }}" class="text-indigo-600 text-xs font-semibold hover:underline ml-auto">Download</a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <!-- Attendance Overview -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                <h3 class="font-bold text-lg text-slate-800">Attendance Overview</h3>
            </div>
            <div class="p-6">
                @if(isset($attendances) && $attendances->isEmpty())
                    <div class="py-4 text-center text-slate-500">No subjects added for attendance tracking.</div>
                @elseif(isset($attendances))
                    <div class="space-y-6">
                        @foreach($attendances as $att)
                            @php
                                $pct = $att->total_classes > 0 ? round(($att->attended / $att->total_classes) * 100) : 0;
                                $color = $pct >= $att->target_percentage ? 'bg-emerald-500' : 'bg-red-500';
                            @endphp
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="font-bold text-slate-700">{{ $att->subject }}</span>
                                    <span class="font-medium text-slate-500">{{ $pct }}%</span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                    <div class="{{ $color }} h-2.5 rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Scripts for Real-Time Updating -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function updateStats() {
                axios.get('/api/dashboard/stats')
                    .then(response => {
                        const data = response.data;
                        document.getElementById('stat-notes').innerText = data.notes_count;
                        document.getElementById('stat-attendance').innerText = data.attendance_percentage + '%';
                        document.getElementById('stat-messages').innerText = data.messages_count;
                    })
                    .catch(err => console.error("Could not fetch real-time stats", err));
            }

            // Poll every 5 seconds for real-time feel
            setInterval(updateStats, 5000);
        });
    </script>
@endsection

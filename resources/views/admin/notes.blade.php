@extends('layouts.app')

@section('title', 'Manage Notes')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 text-emerald-700 p-4 rounded-xl border border-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-black text-slate-900 font-heading">Notes Moderation</h1>
                <p class="text-slate-500 mt-1">Review and manage all uploaded notes on the platform.</p>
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
                            <th class="p-4">Title</th>
                            <th class="p-4">Subject</th>
                            <th class="p-4">Uploader</th>
                            <th class="p-4">Stats</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($notes as $note)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-4 font-bold text-slate-900">
                                <a href="{{ route('notes.show', $note) }}" target="_blank" class="hover:text-indigo-600 hover:underline">
                                    {{ $note->title }}
                                </a>
                                <div class="text-xs text-slate-500 font-normal mt-1">{{ $note->created_at->format('M d, Y') }}</div>
                            </td>
                            <td class="p-4">
                                <span class="bg-indigo-50 text-indigo-700 text-xs font-bold px-2.5 py-1 rounded-md">{{ $note->subject }}</span>
                            </td>
                            <td class="p-4 text-slate-600">{{ $note->user->name ?? 'Unknown' }}</td>
                            <td class="p-4">
                                <div class="flex items-center gap-3 text-sm text-slate-500">
                                    <span class="flex items-center gap-1" title="Likes"><svg class="w-4 h-4 text-rose-500" fill="currentColor" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg> {{ $note->likes->count() }}</span>
                                    <span class="flex items-center gap-1" title="Comments"><svg class="w-4 h-4 text-slate-400" fill="currentColor" viewBox="0 0 24 24"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg> {{ $note->comments->count() }}</span>
                                </div>
                            </td>
                            <td class="p-4 text-right">
                                <form action="{{ route('admin.notes.destroy', $note) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this note?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg text-sm font-medium transition-colors">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-500">No notes found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-slate-200">
                {{ $notes->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

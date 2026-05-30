@extends('layouts.app')

@section('title', 'Bounties - StudyPowerHub')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-heading text-3xl font-extrabold text-slate-900">Note Bounties 🎯</h1>
            <p class="text-slate-500 mt-1">Request specific notes and get help from the community.</p>
        </div>
        <a href="{{ route('bounties.create') }}" class="px-5 py-2.5 bg-indigo-600 text-white font-bold rounded-xl shadow-sm hover:bg-indigo-700 transition-colors">
            Post a Bounty
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 text-emerald-700 rounded-xl border border-emerald-100 font-medium">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 text-rose-700 rounded-xl border border-rose-100 font-medium">
            {{ session('error') }}
        </div>
    @endif

    <div class="space-y-4">
        @forelse($bounties as $bounty)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col md:flex-row gap-6 relative overflow-hidden">
                @if($bounty->status === 'fulfilled')
                    <div class="absolute top-0 right-0 bg-emerald-500 text-white text-[10px] font-bold px-3 py-1 rounded-bl-xl uppercase tracking-wider">Fulfilled</div>
                @endif
                
                <div class="flex-1">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-bold text-xl text-slate-900">{{ $bounty->title }}</h3>

                    </div>
                    <p class="text-slate-600 text-sm mb-4">{{ $bounty->description }}</p>
                    <div class="flex items-center gap-3 text-xs font-medium text-slate-500">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            <a href="{{ route('profile.show', $bounty->user) }}" class="hover:text-indigo-600 hover:underline">{{ $bounty->user->name }}</a>
                        </span>
                        <span>&bull;</span>
                        <span>{{ $bounty->created_at->diffForHumans() }}</span>
                    </div>
                </div>

                <div class="flex flex-col justify-center gap-2 md:w-48 shrink-0 border-t md:border-t-0 md:border-l border-slate-100 pt-4 md:pt-0 md:pl-6">
                    @if($bounty->status === 'open')
                        @if(auth()->id() === $bounty->user_id)
                            <button x-data @click="$dispatch('open-resolve-modal', { bountyId: {{ $bounty->id }} })" class="w-full py-2 bg-emerald-50 text-emerald-700 font-bold rounded-xl border border-emerald-100 hover:bg-emerald-100 transition-colors">
                                Resolve Bounty
                            </button>
                        @else
                            <a href="{{ route('notes.create') }}" class="w-full text-center py-2 bg-slate-50 text-slate-700 font-bold rounded-xl border border-slate-200 hover:bg-slate-100 transition-colors">
                                Upload Note
                            </a>
                        @endif
                    @elseif($bounty->status === 'fulfilled')
                        <div class="text-center">
                            <p class="text-xs text-slate-500 mb-1">Fulfilled with:</p>
                            <a href="{{ route('notes.show', $bounty->fulfilled_by_note_id) }}" class="font-bold text-indigo-600 hover:underline line-clamp-1 text-sm" title="{{ $bounty->fulfilledByNote->title ?? 'Note' }}">
                                {{ $bounty->fulfilledByNote->title ?? 'View Note' }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center p-12 bg-white rounded-3xl border border-slate-100 border-dashed">
                <span class="text-4xl">🌵</span>
                <h3 class="font-bold text-lg text-slate-700 mt-4">No open bounties right now</h3>
                <p class="text-slate-500 mt-1 mb-4">Need specific notes? Be the first to place a bounty!</p>
                <a href="{{ route('bounties.create') }}" class="px-5 py-2 bg-indigo-50 text-indigo-700 font-bold rounded-xl hover:bg-indigo-100">Post a Bounty</a>
            </div>
        @endforelse
    </div>

    <!-- Resolve Modal -->
    <div x-data="{ open: false, bountyId: null }" 
         @open-resolve-modal.window="open = true; bountyId = $event.detail.bountyId"
         x-show="open" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm"
         style="display: none;">
        <div @click.away="open = false" class="bg-white rounded-3xl shadow-xl max-w-md w-full p-6" x-transition>
            <h3 class="font-bold text-xl text-slate-900 mb-4">Resolve Bounty</h3>
            <p class="text-sm text-slate-500 mb-4">Enter the Note ID that successfully fulfilled your request. This will mark the bounty as resolved.</p>
            
            <form :action="'/bounties/' + bountyId + '/resolve'" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Note ID</label>
                    <input type="number" name="note_id" required class="w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500" placeholder="e.g. 12">
                    <p class="text-xs text-slate-400 mt-1">You can find the Note ID in the URL of the uploaded note.</p>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" @click="open = false" class="px-4 py-2 text-slate-600 font-semibold hover:bg-slate-50 rounded-lg">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-emerald-600 text-white font-bold rounded-lg hover:bg-emerald-700 shadow-sm shadow-emerald-200">Resolve Bounty</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

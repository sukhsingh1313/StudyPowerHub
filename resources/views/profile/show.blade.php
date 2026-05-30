@extends('layouts.app')

@section('title', $user->name . ' - Profile')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    
    <!-- Profile Header -->
    <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-16 -mt-16 text-indigo-50 opacity-50 pointer-events-none">
            <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5z"></path><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg>
        </div>

        <div class="relative z-10 flex flex-col md:flex-row items-center md:items-start gap-8">
            <div class="w-32 h-32 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 shadow-inner">
                <span class="text-5xl font-black font-heading">{{ substr($user->name, 0, 1) }}</span>
            </div>
            
            <div class="flex-1 text-center md:text-left">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h1 class="font-heading text-4xl font-extrabold text-slate-900">{{ $user->name }}</h1>
                        <p class="text-slate-500 text-lg mt-1">Joined {{ $user->created_at->format('M Y') }}</p>
                    </div>
                    @if(auth()->check() && auth()->id() !== $user->id)
                        @php
                            $isFollowing = auth()->user()->following()->where('user_id', $user->id)->exists();
                        @endphp
                        <form action="{{ route('profile.follow', $user) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-6 py-2.5 rounded-xl font-bold transition-all shadow-sm {{ $isFollowing ? 'bg-slate-100 text-slate-700 hover:bg-slate-200' : 'bg-indigo-600 text-white hover:bg-indigo-700 shadow-indigo-200' }}">
                                {{ $isFollowing ? 'Unfollow' : 'Follow' }}
                            </button>
                        </form>
                    @endif
                </div>
                
                <div class="flex flex-wrap justify-center md:justify-start gap-4 mt-6">
                    <div class="bg-indigo-50 px-5 py-3 rounded-2xl border border-indigo-100">
                        <p class="text-xs font-bold text-indigo-600 uppercase tracking-wider mb-1">Public Notes</p>
                        <p class="text-2xl font-black text-slate-900">{{ $user->notes_count }}</p>
                    </div>
                    <div class="bg-rose-50 px-5 py-3 rounded-2xl border border-rose-100">
                        <p class="text-xs font-bold text-rose-600 uppercase tracking-wider mb-1">Likes Received</p>
                        <p class="text-2xl font-black text-slate-900">{{ $totalLikes }}</p>
                    </div>
                    <div class="bg-amber-50 px-5 py-3 rounded-2xl border border-amber-100">
                        <p class="text-xs font-bold text-amber-600 uppercase tracking-wider mb-1">Study Coins</p>
                        <p class="text-2xl font-black text-slate-900 flex items-center gap-1">🪙 {{ $user->study_coins }}</p>
                    </div>
                    <div class="bg-purple-50 px-5 py-3 rounded-2xl border border-purple-100">
                        <p class="text-xs font-bold text-purple-600 uppercase tracking-wider mb-1">Study Time</p>
                        <p class="text-2xl font-black text-slate-900">{{ floor($user->total_study_minutes / 60) }}h {{ $user->total_study_minutes % 60 }}m</p>
                    </div>
                    <div class="bg-slate-50 px-5 py-3 rounded-2xl border border-slate-100">
                        <p class="text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Followers</p>
                        <p class="text-2xl font-black text-slate-900">{{ $user->followers()->count() }}</p>
                    </div>
                    @if($totalLikes > 10 || $user->study_coins >= 100)
                        <div class="bg-emerald-50 px-5 py-3 rounded-2xl border border-emerald-100 flex items-center gap-3">
                            <span class="text-3xl">🏆</span>
                            <div>
                                <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider mb-1">Badge</p>
                                <p class="font-black text-slate-900">Top Contributor</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- User's Public Notes -->
    <div>
        <h2 class="font-heading text-2xl font-bold text-slate-900 mb-6">Shared by {{ explode(' ', trim($user->name))[0] }}</h2>
        
        @if($publicNotes->isEmpty())
            <div class="bg-white rounded-2xl p-10 border border-slate-100 shadow-sm text-center">
                <p class="text-slate-500 text-lg">This user hasn't shared any public notes yet.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($publicNotes as $note)
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm flex flex-col h-full" x-data="{ showComments: false }">
                        <div class="p-6 flex-1 hover:-translate-y-1 transition-all duration-300">
                            <div class="flex items-start justify-between mb-4">
                                <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                                    {{ $note->subject }}
                                </span>
                            </div>
                            
                            <div class="mb-4">
                                <h3 class="font-bold text-lg text-slate-900 mb-1 line-clamp-2" title="{{ $note->title }}">{{ $note->title }}</h3>
                                <p class="text-xs text-slate-400 mt-1">{{ $note->created_at->diffForHumans() }}</p>
                            </div>
                            
                            <div class="flex gap-2">
                                <a href="{{ route('notes.download', $note) }}" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2 bg-indigo-50 text-indigo-700 font-semibold rounded-xl hover:bg-indigo-100 transition-colors" title="Download">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                </a>
                                
                                @php
                                    $hasLiked = auth()->check() ? $note->likes->where('user_id', auth()->id())->isNotEmpty() : false;
                                @endphp
                                <form action="{{ route('notes.like', $note) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-2 {{ $hasLiked ? 'bg-rose-50 text-rose-600' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }} rounded-xl font-semibold flex items-center gap-1 transition-colors" title="Like">
                                        <svg class="w-5 h-5 {{ $hasLiked ? 'fill-current' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                        {{ $note->likes_count ?? $note->likes->count() }}
                                    </button>
                                </form>

                                @php
                                    $hasBookmarked = auth()->check() ? $note->bookmarks->where('user_id', auth()->id())->isNotEmpty() : false;
                                @endphp
                                <form action="{{ route('notes.bookmark', $note) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-2 {{ $hasBookmarked ? 'bg-amber-50 text-amber-600' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }} rounded-xl font-semibold flex items-center justify-center transition-colors" title="{{ $hasBookmarked ? 'Remove Bookmark' : 'Bookmark' }}">
                                        <svg class="w-5 h-5 {{ $hasBookmarked ? 'fill-current' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                                    </button>
                                </form>

                                <button @click="showComments = !showComments" class="px-3 py-2 bg-slate-50 text-slate-600 rounded-xl hover:bg-slate-100 font-semibold flex items-center gap-1 transition-colors" title="Comments">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                    {{ $note->comments->count() }}
                                </button>
                            </div>
                        </div>

                        <!-- Comments Section -->
                        <div x-show="showComments" x-collapse class="border-t border-slate-100 bg-slate-50/50 rounded-b-2xl">
                            <div class="p-4 max-h-48 overflow-y-auto">
                                @if($note->comments->isEmpty())
                                    <p class="text-xs text-slate-400 text-center py-2">No comments yet.</p>
                                @else
                                    <div class="space-y-3">
                                        @foreach($note->comments as $comment)
                                            <div class="bg-white p-3 rounded-xl shadow-sm border border-slate-100">
                                                <div class="flex justify-between items-center mb-1">
                                                    <a href="{{ route('profile.show', $comment->user) }}" class="text-xs font-bold text-slate-700 hover:text-indigo-600 hover:underline">{{ explode(' ', trim($comment->user->name))[0] }}</a>
                                                    <span class="text-[10px] text-slate-400">{{ $comment->created_at->shortAbsoluteDiffForHumans() }} ago</span>
                                                </div>
                                                <p class="text-sm text-slate-600">{{ $comment->body }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="p-4 border-t border-slate-100">
                                <form action="{{ route('comments.store', $note->id) }}" method="POST" class="flex gap-2">
                                    @csrf
                                    <input type="text" name="body" placeholder="Add a comment..." required class="flex-1 text-sm border-slate-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                                    <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection

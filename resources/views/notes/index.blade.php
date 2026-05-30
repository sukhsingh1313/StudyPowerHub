@extends('layouts.app')

@section('title', 'Study Notes')

@section('content')
<div x-data="{ activeTab: 'public' }">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="font-heading text-3xl font-extrabold text-slate-900">Study Notes 📚</h1>
            <p class="text-slate-500 mt-1">Browse public community notes or manage your private library.</p>
        </div>
        <a href="{{ route('notes.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-indigo-600 text-white font-medium rounded-xl hover:bg-indigo-700 transition-all shadow-md shadow-indigo-200 focus:ring-4 focus:ring-indigo-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Upload Note
        </a>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-xl border border-emerald-100 flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabs -->
    <div class="flex border-b border-slate-200 mb-8 space-x-8 overflow-x-auto">
        <button @click="activeTab = 'public'" 
                :class="activeTab === 'public' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'"
                class="pb-4 font-semibold text-lg border-b-2 transition-colors flex items-center gap-2 whitespace-nowrap">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Public Community
        </button>
        <button @click="activeTab = 'saved'" 
                :class="activeTab === 'saved' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'"
                class="pb-4 font-semibold text-lg border-b-2 transition-colors flex items-center gap-2 whitespace-nowrap">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
            Saved Notes
        </button>
        <button @click="activeTab = 'private'" 
                :class="activeTab === 'private' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'"
                class="pb-4 font-semibold text-lg border-b-2 transition-colors flex items-center gap-2 whitespace-nowrap">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            My Private Library
        </button>
    </div>

    <!-- Public Notes -->
    <div x-show="activeTab === 'public'" x-transition>
        <!-- Search Bar -->
        <div class="mb-6">
            <form action="{{ route('notes.index') }}" method="GET" class="flex gap-2 max-w-lg">
                <input type="hidden" name="tab" value="public">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm shadow-sm" placeholder="Search notes by title or subject...">
                </div>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white font-medium rounded-xl hover:bg-indigo-700 transition-colors shadow-sm text-sm">Search</button>
            </form>
        </div>

        @if($publicNotes->isEmpty())
            <div class="flex flex-col items-center justify-center py-16 bg-white rounded-2xl border border-slate-100 shadow-sm text-center">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4 text-slate-300">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-700 mb-1">No Public Notes</h3>
                <p class="text-slate-500 mb-6">Be the first to share a helpful study note with everyone!</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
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
                                <h3 class="font-bold text-lg text-slate-900 mb-1 line-clamp-2" title="{{ $note->title }}">
                                    <a href="{{ route('notes.show', $note) }}" class="hover:text-indigo-600 hover:underline">{{ $note->title }}</a>
                                </h3>
                                <p class="text-sm text-slate-500">By <span class="font-medium text-slate-700">{{ explode(' ', trim($note->user->name))[0] }}</span></p>
                                <p class="text-xs text-slate-400 mt-1">{{ $note->created_at->diffForHumans() }}</p>
                            </div>
                            
                            <div class="flex gap-2">
                                <a href="{{ route('notes.download', $note) }}" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2 bg-indigo-50 text-indigo-700 font-semibold rounded-xl hover:bg-indigo-100 transition-colors" title="Download">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                </a>
                                
                                <!-- Like Button -->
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

                                <!-- Bookmark Button -->
                                @php
                                    $hasBookmarked = auth()->check() ? $note->bookmarks->where('user_id', auth()->id())->isNotEmpty() : false;
                                @endphp
                                <form action="{{ route('notes.bookmark', $note) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-2 {{ $hasBookmarked ? 'bg-amber-50 text-amber-600' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }} rounded-xl font-semibold flex items-center justify-center transition-colors" title="{{ $hasBookmarked ? 'Remove Bookmark' : 'Bookmark' }}">
                                        <svg class="w-5 h-5 {{ $hasBookmarked ? 'fill-current' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                                    </button>
                                </form>

                                <!-- Comments Toggle -->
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
                                    <p class="text-xs text-slate-400 text-center py-2">No comments yet. Be the first!</p>
                                @else
                                    <div class="space-y-3">
                                        @foreach($note->comments as $comment)
                                            <div class="bg-white p-3 rounded-xl shadow-sm border border-slate-100">
                                                <div class="flex justify-between items-center mb-1">
                                                    <span class="text-xs font-bold text-slate-700">{{ explode(' ', trim($comment->user->name))[0] }}</span>
                                                    <span class="text-[10px] text-slate-400">{{ $comment->created_at->shortAbsoluteDiffForHumans() }} ago</span>
                                                </div>
                                                <p class="text-sm text-slate-600">{{ $comment->body }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="p-4 border-t border-slate-100">
                                <form action="{{ route('notes.comments.store', $note->id) }}" method="POST" class="flex gap-2">
                                    @csrf
                                    <input type="text" name="body" placeholder="Add a suggestion..." required class="flex-1 text-sm border-slate-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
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

    <!-- Saved Notes -->
    <div x-show="activeTab === 'saved'" style="display: none;" x-transition>
        @if($savedNotes->isEmpty())
            <div class="flex flex-col items-center justify-center py-16 bg-white rounded-2xl border border-slate-100 shadow-sm text-center">
                <div class="w-20 h-20 bg-amber-50 rounded-full flex items-center justify-center mb-4 text-amber-300">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-700 mb-1">No Saved Notes</h3>
                <p class="text-slate-500 mb-6">Bookmark your favorite public notes to find them easily later.</p>
                <button @click="activeTab = 'public'" class="text-indigo-600 font-medium hover:underline">Explore Public Notes &rarr;</button>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($savedNotes as $note)
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 p-6 flex flex-col h-full">
                        <div class="flex items-start justify-between mb-4">
                            <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                                {{ $note->subject }}
                            </span>
                        </div>
                        
                        <div class="flex-1 mb-6">
                            <h3 class="font-bold text-lg text-slate-900 mb-1 line-clamp-2" title="{{ $note->title }}">
                                <a href="{{ route('notes.show', $note) }}" class="hover:text-indigo-600 hover:underline">{{ $note->title }}</a>
                            </h3>
                            <p class="text-sm text-slate-500">By <span class="font-medium text-slate-700">{{ explode(' ', trim($note->user->name))[0] }}</span></p>
                        </div>
                        
                        <div class="flex gap-2">
                            <a href="{{ route('notes.download', $note) }}" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2 bg-indigo-50 text-indigo-700 font-semibold rounded-xl hover:bg-indigo-100 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Download
                            </a>
                            <form action="{{ route('notes.bookmark', $note) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-2 bg-amber-50 text-amber-600 rounded-xl hover:bg-amber-100 font-semibold flex items-center transition-colors" title="Remove Bookmark">
                                    <svg class="w-5 h-5 fill-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Private Notes -->
    <div x-show="activeTab === 'private'" style="display: none;" x-transition>
        @if($myNotes->isEmpty())
            <div class="flex flex-col items-center justify-center py-16 bg-white rounded-2xl border border-slate-100 shadow-sm text-center">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4 text-slate-300">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-700 mb-1">Your Library is Empty</h3>
                <p class="text-slate-500 mb-6">Upload some private notes to keep them organized.</p>
                <a href="{{ route('notes.create') }}" class="text-indigo-600 font-medium hover:underline">Upload a note now &rarr;</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($myNotes as $note)
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-1 p-6 flex flex-col h-full group">
                        
                        <div class="flex items-start justify-between mb-4">
                            <div class="w-12 h-12 rounded-xl bg-slate-50 flex items-center justify-center text-slate-600 group-hover:bg-slate-900 group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                                {{ $note->subject }}
                            </span>
                        </div>
                        
                        <div class="flex-1 mb-6">
                            <h3 class="font-bold text-lg text-slate-900 mb-1 line-clamp-2" title="{{ $note->title }}">
                                <a href="{{ route('notes.show', $note) }}" class="hover:text-indigo-600 hover:underline">{{ $note->title }}</a>
                            </h3>
                            <p class="text-xs text-slate-400 mt-1">Uploaded {{ $note->created_at->diffForHumans() }}</p>
                        </div>
                        
                        <a href="{{ route('notes.download', $note) }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-slate-50 text-slate-700 font-semibold rounded-xl hover:bg-slate-100 transition-colors border border-slate-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Download Private Note
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

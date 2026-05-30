@extends('layouts.app')

@section('title', $note->title . ' - StudyPowerHub')

@section('content')
<div class="max-w-7xl mx-auto" x-data="studyTimer()">
    
    <div class="flex flex-col lg:flex-row gap-8">
        
        <!-- Left: Note Viewer -->
        <div class="flex-1 bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden flex flex-col min-h-[80vh]">
            <!-- Header -->
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <div class="flex items-center gap-4">
                    <a href="{{ route('notes.index') }}" class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 transition-colors shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    </a>
                    <div>
                        <h1 class="font-bold text-xl text-slate-900 line-clamp-1" title="{{ $note->title }}">{{ $note->title }}</h1>
                        <p class="text-sm text-slate-500 mt-1">Uploaded by <a href="{{ route('profile.show', $note->user) }}" class="font-semibold text-indigo-600 hover:underline">{{ $note->user->name }}</a> &bull; {{ $note->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('notes.download', $note) }}" class="px-4 py-2 bg-slate-800 text-white font-semibold rounded-xl hover:bg-slate-700 transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Download
                    </a>
                </div>
            </div>

            <!-- PDF Viewer / Content Area -->
            <div class="flex-1 bg-slate-200 relative overflow-y-auto" style="min-height: 700px; max-height: 800px;" oncontextmenu="return false;">
                @php
                    $extension = pathinfo($note->file_path, PATHINFO_EXTENSION);
                    $fileUrl = Storage::url($note->file_path);
                @endphp
                
                @if(in_array(strtolower($extension), ['pdf']))
                    <div id="pdf-viewer" class="w-full flex flex-col items-center py-4 space-y-4">
                        <div class="text-slate-500 font-bold animate-pulse" id="pdf-loading">Loading secure document...</div>
                    </div>
                    
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
                    <script>
                        // Prevent Right Click
                        document.addEventListener('contextmenu', event => event.preventDefault());
                        
                        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js';
                        
                        var loadingTask = pdfjsLib.getDocument('{{ $fileUrl }}');
                        loadingTask.promise.then(function(pdf) {
                            document.getElementById('pdf-loading').style.display = 'none';
                            var viewer = document.getElementById('pdf-viewer');
                            
                            // Render all pages
                            for(let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
                                pdf.getPage(pageNum).then(function(page) {
                                    var scale = 1.5;
                                    var viewport = page.getViewport({scale: scale});
                                    
                                    var canvas = document.createElement('canvas');
                                    var context = canvas.getContext('2d');
                                    canvas.height = viewport.height;
                                    canvas.width = viewport.width;
                                    canvas.className = "max-w-full shadow-lg rounded-sm";
                                    
                                    // Disable right click on canvas just in case
                                    canvas.oncontextmenu = function() { return false; };
                                    
                                    var renderContext = {
                                        canvasContext: context,
                                        viewport: viewport
                                    };
                                    
                                    viewer.appendChild(canvas);
                                    page.render(renderContext);
                                });
                            }
                        }).catch(function(reason) {
                            console.error(reason);
                            document.getElementById('pdf-loading').innerText = "Failed to load secure document.";
                        });
                    </script>
                @else
                    <div class="w-full h-full min-h-[400px] flex flex-col items-center justify-center text-slate-500 bg-white rounded-xl shadow-inner">
                        <svg class="w-20 h-20 text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <p class="font-semibold text-lg">Preview not available for .{{ $extension }} files</p>
                        <p class="text-sm mt-1">Please download the file to view it.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right: Study Tools Sidebar -->
        <div class="w-full lg:w-80 space-y-6">
            
            <!-- Pomodoro Timer -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden relative">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-500 to-purple-600 opacity-10"></div>
                <div class="p-6 relative z-10 text-center">
                    <h3 class="font-bold text-slate-900 mb-2 flex items-center justify-center gap-2">
                        <span>⏳</span> Focus Timer
                    </h3>
                    <p class="text-xs text-slate-500 mb-6">Track your study time to earn profile stats!</p>
                    
                    <div class="text-5xl font-black font-mono text-indigo-600 tracking-wider mb-6" x-text="formattedTime">
                        25:00
                    </div>

                    <div class="flex gap-2 justify-center">
                        <button @click="toggleTimer" class="flex-1 py-3 px-4 rounded-xl font-bold text-white transition-all shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2"
                            :class="isRunning ? 'bg-rose-500 hover:bg-rose-600 focus:ring-rose-500 shadow-rose-200' : 'bg-indigo-600 hover:bg-indigo-700 focus:ring-indigo-600 shadow-indigo-200'">
                            <span x-text="isRunning ? 'Pause' : 'Start Focus'"></span>
                        </button>
                        <button @click="resetTimer" class="p-3 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors focus:outline-none" title="Reset">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        </button>
                    </div>

                    <div x-show="totalMinutesSession > 0" class="mt-4 pt-4 border-t border-slate-100 text-sm">
                        <p class="text-slate-600">Session: <span class="font-bold text-emerald-600" x-text="totalMinutesSession + ' min'"></span></p>
                        <button @click="saveStudyTime" class="text-xs font-semibold text-indigo-600 hover:underline mt-1">Save Progress</button>
                    </div>
                </div>
            </div>

            <!-- AI Flashcards -->
            <div class="bg-gradient-to-br from-indigo-900 to-purple-900 rounded-3xl shadow-sm overflow-hidden relative text-white">
                <div class="absolute top-0 right-0 p-4 opacity-10">
                    <span class="text-6xl">🤖</span>
                </div>
                <div class="p-6 relative z-10 text-center">
                    <h3 class="font-black text-xl mb-2 flex items-center justify-center gap-2">
                        <span>✨</span> AI Flashcards
                    </h3>
                    <p class="text-xs text-indigo-200 mb-6 font-medium">Generate smart flashcards from this note to test your knowledge.</p>
                    
                    <button @click="generateFlashcards({{ $note->id }})" x-show="flashcards.length === 0" :disabled="isGeneratingFlashcards" class="w-full py-3 px-4 rounded-xl font-bold bg-white text-indigo-900 hover:bg-indigo-50 transition-colors shadow-lg shadow-indigo-900/50 disabled:opacity-50 flex items-center justify-center gap-2">
                        <span x-show="!isGeneratingFlashcards">Generate Now</span>
                        <span x-show="isGeneratingFlashcards">
                            <svg class="animate-spin h-5 w-5 text-indigo-900" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </span>
                    </button>

                    <!-- Flashcard Viewer -->
                    <div x-show="flashcards.length > 0" style="display: none;" class="text-left mt-2">
                        <div class="relative w-full h-48 perspective-1000">
                            <!-- Card Container -->
                            <div class="w-full h-full relative transition-transform duration-500 transform-style-preserve-3d cursor-pointer" :class="showAnswer ? 'rotate-y-180' : ''" @click="showAnswer = !showAnswer">
                                
                                <!-- Front (Question) -->
                                <div class="absolute inset-0 w-full h-full bg-white rounded-2xl shadow-inner border border-indigo-100 p-4 flex flex-col justify-center items-center backface-hidden text-center text-slate-800">
                                    <span class="absolute top-3 left-3 text-xs font-bold text-indigo-400 tracking-wider uppercase">Question</span>
                                    <p class="font-bold text-[15px]" x-text="flashcards[currentCardIndex]?.question"></p>
                                    <p class="absolute bottom-3 text-[10px] text-slate-400 mt-2">Tap to flip</p>
                                </div>

                                <!-- Back (Answer) -->
                                <div class="absolute inset-0 w-full h-full bg-indigo-50 rounded-2xl shadow-inner border border-indigo-200 p-4 flex flex-col justify-center items-center backface-hidden rotate-y-180 text-center text-indigo-900">
                                    <span class="absolute top-3 left-3 text-xs font-bold text-indigo-400 tracking-wider uppercase">Answer</span>
                                    <p class="font-semibold text-sm" x-text="flashcards[currentCardIndex]?.answer"></p>
                                </div>
                            </div>
                        </div>

                        <!-- Controls -->
                        <div class="flex items-center justify-between mt-4">
                            <button @click="prevCard" :disabled="currentCardIndex === 0" class="p-2 rounded-full bg-white/10 hover:bg-white/20 disabled:opacity-30 transition-colors">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            </button>
                            <span class="text-sm font-bold text-indigo-200"><span x-text="currentCardIndex + 1"></span> / <span x-text="flashcards.length"></span></span>
                            <button @click="nextCard" :disabled="currentCardIndex === flashcards.length - 1" class="p-2 rounded-full bg-white/10 hover:bg-white/20 disabled:opacity-30 transition-colors">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Note Interactions -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 space-y-4">
                <h3 class="font-bold text-slate-900 border-b border-slate-100 pb-2">Details</h3>
                <div class="flex items-center justify-between text-sm">
                    <span class="text-slate-500">Subject</span>
                    <span class="font-semibold text-slate-800 bg-slate-100 px-2 py-0.5 rounded-md">{{ $note->subject }}</span>
                </div>
                
                <div class="pt-2 flex gap-2">
                    @php
                        $hasLiked = auth()->check() ? $note->likes->where('user_id', auth()->id())->isNotEmpty() : false;
                    @endphp
                    <form action="{{ route('notes.like', $note) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full py-2.5 {{ $hasLiked ? 'bg-rose-50 text-rose-600' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }} rounded-xl font-semibold flex items-center justify-center gap-2 transition-colors">
                            <svg class="w-5 h-5 {{ $hasLiked ? 'fill-current' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            {{ $note->likes->count() }}
                        </button>
                    </form>
                    
                    <a href="#comments" class="w-12 flex items-center justify-center py-2.5 bg-slate-50 text-slate-600 rounded-xl hover:bg-slate-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Comments -->
            <div id="comments" class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                <h3 class="font-bold text-slate-900 mb-4 flex items-center justify-between">
                    Comments <span class="bg-slate-100 text-slate-600 text-xs px-2 py-0.5 rounded-full">{{ $note->comments->count() }}</span>
                </h3>

                <div class="space-y-4 mb-4 max-h-80 overflow-y-auto pr-2 custom-scrollbar">
                    @forelse($note->comments as $comment)
                        <div class="bg-slate-50 p-3 rounded-xl">
                            <div class="flex justify-between items-start mb-1">
                                <a href="{{ route('profile.show', $comment->user) }}" class="text-xs font-bold text-slate-700 hover:text-indigo-600 hover:underline">{{ $comment->user->name }}</a>
                                <span class="text-[10px] text-slate-400">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-slate-600">{{ $comment->body }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 text-center py-4">Be the first to share your thoughts!</p>
                    @endforelse
                </div>

                <form action="{{ route('notes.comments.store', $note->id) }}" method="POST">
                    @csrf
                    <textarea name="body" rows="2" placeholder="Add a comment..." required class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 resize-none"></textarea>
                    <button type="submit" class="mt-2 w-full py-2 bg-indigo-600 text-white rounded-xl font-semibold hover:bg-indigo-700 transition-colors">
                        Post Comment
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('studyTimer', () => ({
            time: 25 * 60, // 25 minutes in seconds
            initialTime: 25 * 60,
            timer: null,
            isRunning: false,
            totalMinutesSession: 0,
            
            // Flashcards logic
            flashcards: [],
            isGeneratingFlashcards: false,
            currentCardIndex: 0,
            showAnswer: false,
            
            get formattedTime() {
                const minutes = String(Math.floor(this.time / 60)).padStart(2, '0');
                const seconds = String(this.time % 60).padStart(2, '0');
                return `${minutes}:${seconds}`;
            },
            
            toggleTimer() {
                if (this.isRunning) {
                    clearInterval(this.timer);
                    this.isRunning = false;
                } else {
                    this.isRunning = true;
                    this.timer = setInterval(() => {
                        if (this.time > 0) {
                            this.time--;
                            // Add 1 minute to session total every 60 seconds elapsed
                            if (this.time % 60 === 0) {
                                this.totalMinutesSession++;
                            }
                        } else {
                            clearInterval(this.timer);
                            this.isRunning = false;
                            // Play a sound or alert here in future
                            alert('Pomodoro session completed! Great focus.');
                        }
                    }, 1000);
                }
            },
            
            resetTimer() {
                clearInterval(this.timer);
                this.isRunning = false;
                this.time = this.initialTime;
            },
            
            saveStudyTime() {
                if(this.totalMinutesSession === 0) return;
                
                fetch('{{ route('study.save') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        minutes: this.totalMinutesSession
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        alert('Saved ' + this.totalMinutesSession + ' minutes to your profile!');
                        this.totalMinutesSession = 0; // reset after save
                    }
                })
                .catch(err => console.error(err));
            },

            // Flashcard methods
            generateFlashcards(noteId) {
                if (this.isGeneratingFlashcards) return;
                this.isGeneratingFlashcards = true;
                
                fetch(`/api/notes/${noteId}/flashcards`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.flashcards && Array.isArray(data.flashcards)) {
                        this.flashcards = data.flashcards;
                        this.currentCardIndex = 0;
                        this.showAnswer = false;
                    } else {
                        alert(data.error || 'Failed to generate flashcards. Make sure the API key is set.');
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Network error occurred.');
                })
                .finally(() => {
                    this.isGeneratingFlashcards = false;
                });
            },
            
            nextCard() {
                if (this.currentCardIndex < this.flashcards.length - 1) {
                    this.showAnswer = false;
                    setTimeout(() => { this.currentCardIndex++; }, 150); // slight delay for smooth transition
                }
            },
            
            prevCard() {
                if (this.currentCardIndex > 0) {
                    this.showAnswer = false;
                    setTimeout(() => { this.currentCardIndex--; }, 150);
                }
            }
        }))
    })
</script>

<style>
    .perspective-1000 {
        perspective: 1000px;
    }
    .transform-style-preserve-3d {
        transform-style: preserve-3d;
    }
    .backface-hidden {
        backface-visibility: hidden;
    }
    .rotate-y-180 {
        transform: rotateY(180deg);
    }
    
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f5f9; 
        border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1; 
        border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8; 
    }
</style>
@endsection

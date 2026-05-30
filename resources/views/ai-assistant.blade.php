@extends('layouts.app')

@section('title', 'AI Assistant')

@section('content')
    <!-- We use negative margins to make the chat UI span the full available space in the layout -->
    <div class="-m-6 md:-m-10 h-[calc(100vh-4rem)] md:h-screen flex bg-slate-50" x-data="aiChat()">
        
        <!-- Local Sidebar for Chat History -->
        <!-- Mobile backdrop -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/50 z-20 md:hidden" style="display: none;"></div>
        
        <div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed md:static inset-y-0 left-0 z-30 w-64 bg-slate-900 text-slate-300 flex flex-col transition-transform duration-300 ease-in-out md:translate-x-0">
            <div class="p-4 border-b border-slate-800 flex items-center justify-between">
                <h2 class="font-bold text-white flex items-center gap-2">
                    <span>🤖</span> AI Assistant
                </h2>
                <button @click="sidebarOpen = false" class="md:hidden text-slate-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="p-4">
                <button @click="createNewSession()" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg flex items-center justify-center gap-2 transition-colors shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    New Chat
                </button>
            </div>

            <div class="flex-1 overflow-y-auto custom-scrollbar p-3 space-y-1">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 px-2">Recent Chats</p>
                <template x-for="session in sessions" :key="session.id">
                    <div class="group relative flex items-center">
                        <button @click="selectSession(session.id)" 
                                class="w-full text-left px-3 py-2.5 rounded-lg text-sm truncate transition-colors flex-1"
                                :class="session.id === currentSessionId ? 'bg-slate-800 text-white font-medium' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-200'">
                            <span x-text="session.title"></span>
                        </button>
                        <button @click.stop="deleteSession(session.id)" 
                                class="absolute right-2 p-1.5 text-slate-500 hover:text-rose-400 opacity-0 group-hover:opacity-100 transition-opacity" title="Delete Chat">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </template>
                <div x-show="sessions.length === 0" class="text-center py-6 text-slate-500 text-sm">
                    No chat history.
                </div>
            </div>
        </div>

        <!-- Main Chat Area -->
        <div class="flex-1 flex flex-col min-w-0 bg-white">
            
            <!-- Header -->
            <div class="h-16 border-b border-slate-200 flex items-center justify-between px-4 md:px-6 shrink-0 bg-white shadow-sm z-10">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" class="md:hidden text-slate-500 hover:text-slate-800">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <h2 class="font-bold text-slate-800 truncate" x-text="currentSessionTitle || 'New Chat'"></h2>
                </div>
                
                <!-- Font Controls -->
                <div class="flex items-center gap-2 bg-slate-100 p-1 rounded-lg">
                    <button @click="decreaseFont" class="p-1.5 text-slate-600 hover:bg-white hover:shadow-sm rounded-md transition-all disabled:opacity-50" :disabled="fontSizeIndex === 0" title="Decrease Font Size">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                    </button>
                    <span class="text-xs font-bold text-slate-500 uppercase px-1">Font</span>
                    <button @click="increaseFont" class="p-1.5 text-slate-600 hover:bg-white hover:shadow-sm rounded-md transition-all disabled:opacity-50" :disabled="fontSizeIndex === fontSizes.length - 1" title="Increase Font Size">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </button>
                </div>
            </div>

            <!-- Output Area -->
            <div id="chat-container" class="flex-1 overflow-y-auto custom-scrollbar p-4 md:p-8 flex flex-col gap-8 scroll-smooth" :class="currentFontSize">
                
                <!-- Empty State -->
                <div x-show="messages.length === 0" class="flex flex-col items-center justify-center h-full text-center opacity-80 my-auto">
                    <div class="w-20 h-20 bg-indigo-50 text-indigo-500 rounded-full flex items-center justify-center mb-5 shadow-inner">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-800 mb-3">How can I help you study today?</h2>
                    <div class="flex flex-wrap justify-center gap-3 max-w-2xl mt-6">
                        <button @click="setPrompt('Explain Newton\'s Third Law in simple terms.')" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl shadow-sm hover:border-indigo-300 hover:shadow-md hover:text-indigo-600 transition-all text-sm font-medium">Explain Newton's Third Law</button>
                        <button @click="setPrompt('Can you help me outline an essay on Climate Change?')" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl shadow-sm hover:border-indigo-300 hover:shadow-md hover:text-indigo-600 transition-all text-sm font-medium">Outline an Essay</button>
                        <button @click="setPrompt('Give me a pop quiz on basic Calculus concepts.')" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl shadow-sm hover:border-indigo-300 hover:shadow-md hover:text-indigo-600 transition-all text-sm font-medium">Create a Pop Quiz</button>
                    </div>
                </div>

                <!-- Chat Messages -->
                <div class="max-w-4xl mx-auto w-full flex flex-col gap-8 pb-4">
                    <template x-for="(msg, index) in messages" :key="index">
                        <div class="flex gap-4 md:gap-6" :class="msg.role === 'user' ? 'flex-row-reverse' : ''">
                            
                            <!-- Avatar -->
                            <div class="shrink-0">
                                <template x-if="msg.role === 'user'">
                                    <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center font-bold text-slate-600 shadow-sm border border-slate-300">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                </template>

                                <template x-if="msg.role === 'ai'">
                                    <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center font-bold text-white shadow-md shadow-indigo-300">
                                        🤖
                                    </div>
                                </template>

                                <template x-if="msg.role === 'error'">
                                    <div class="w-10 h-10 rounded-full bg-rose-500 flex items-center justify-center font-bold text-white shadow-md shadow-rose-300">
                                        !
                                    </div>
                                </template>
                            </div>

                            <!-- Content -->
                            <div class="max-w-[85%] flex flex-col" :class="msg.role === 'user' ? 'items-end' : 'items-start'">
                                <template x-if="msg.role === 'user'">
                                    <div class="bg-indigo-600 text-white px-5 py-4 rounded-2xl rounded-tr-sm shadow-sm font-medium leading-relaxed" x-text="msg.content"></div>
                                </template>
                                
                                <template x-if="msg.role === 'ai'">
                                    <div class="bg-white px-6 py-5 rounded-2xl rounded-tl-sm border border-slate-200 text-slate-800 shadow-sm leading-relaxed w-full prose prose-slate max-w-none" 
                                         x-html="renderMarkdown(msg.content)"></div>
                                </template>

                                <template x-if="msg.role === 'error'">
                                    <div class="p-4 bg-red-50 text-red-600 rounded-2xl rounded-tl-sm border border-red-100 font-medium">
                                        <span x-text="msg.content"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- Loading Indicator -->
                    <div x-show="isLoading" class="flex gap-4 md:gap-6" style="display: none;">
                        <div class="shrink-0 w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center font-bold text-white shadow-md shadow-indigo-300">
                            🤖
                        </div>
                        <div class="bg-white px-6 py-5 rounded-2xl rounded-tl-sm border border-slate-200 text-slate-500 shadow-sm flex items-center gap-3">
                            <span class="flex gap-1">
                                <span class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce" style="animation-delay: 0ms"></span>
                                <span class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce" style="animation-delay: 150ms"></span>
                                <span class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce" style="animation-delay: 300ms"></span>
                            </span>
                            <span class="font-medium text-sm">Thinking...</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Input Area -->
            <div class="p-4 bg-white border-t border-slate-200 shrink-0">
                <div class="max-w-4xl mx-auto relative">
                    <form @submit.prevent="sendMessage" class="relative flex items-end gap-3 bg-slate-50 border border-slate-300 rounded-2xl p-2 focus-within:border-indigo-500 focus-within:ring-1 focus-within:ring-indigo-500 transition-all shadow-inner">
                        <textarea 
                            x-model="currentInput"
                            @keydown.enter.prevent="if(!isLoading && currentInput.trim() && !$event.shiftKey) sendMessage()"
                            rows="1" 
                            class="w-full bg-transparent border-0 focus:ring-0 resize-none max-h-32 min-h-[44px] py-3 px-3 text-slate-700" 
                            :class="currentFontSize"
                            placeholder="Message the AI Assistant... (Shift+Enter for new line)"
                            :disabled="isLoading"
                            x-ref="textarea"
                            @input="$refs.textarea.style.height = 'auto'; $refs.textarea.style.height = $refs.textarea.scrollHeight + 'px'"
                            required></textarea>
                        
                        <button type="submit" :disabled="isLoading || !currentInput.trim()" class="p-3 mb-1 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        </button>
                    </form>
                    <div class="text-center mt-2">
                        <p class="text-[10px] text-slate-400 font-medium">AI can make mistakes. Consider verifying important information.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('aiChat', () => ({
                sessions: [],
                currentSessionId: null,
                currentInput: '',
                isLoading: false,
                fontSizeIndex: 1,
                fontSizes: ['text-sm', 'text-base', 'text-lg', 'text-xl', 'text-2xl'],
                sidebarOpen: false,

                get messages() {
                    if (!this.currentSessionId) return [];
                    const session = this.sessions.find(s => s.id === this.currentSessionId);
                    return session ? session.messages : [];
                },

                get currentSessionTitle() {
                    if (!this.currentSessionId) return '';
                    const session = this.sessions.find(s => s.id === this.currentSessionId);
                    return session ? session.title : '';
                },

                get currentFontSize() {
                    return this.fontSizes[this.fontSizeIndex];
                },

                init() {
                    const saved = localStorage.getItem('ai_chat_sessions');
                    if (saved) {
                        try {
                            this.sessions = JSON.parse(saved);
                        } catch (e) {}
                    }
                    
                    if (this.sessions.length > 0) {
                        this.currentSessionId = this.sessions[0].id;
                    } else {
                        this.createNewSession();
                    }

                    const savedFont = localStorage.getItem('ai_chat_fontsize');
                    if (savedFont !== null) {
                        this.fontSizeIndex = parseInt(savedFont);
                    }

                    this.$nextTick(() => this.scrollToBottom());
                },

                increaseFont() {
                    if (this.fontSizeIndex < this.fontSizes.length - 1) {
                        this.fontSizeIndex++;
                        localStorage.setItem('ai_chat_fontsize', this.fontSizeIndex);
                        this.$nextTick(() => this.scrollToBottom());
                    }
                },

                decreaseFont() {
                    if (this.fontSizeIndex > 0) {
                        this.fontSizeIndex--;
                        localStorage.setItem('ai_chat_fontsize', this.fontSizeIndex);
                        this.$nextTick(() => this.scrollToBottom());
                    }
                },

                createNewSession() {
                    const newId = Date.now().toString();
                    this.sessions.unshift({
                        id: newId,
                        title: 'New Chat',
                        messages: [],
                        updatedAt: Date.now()
                    });
                    this.currentSessionId = newId;
                    this.saveSessions();
                    this.sidebarOpen = false;
                    this.$nextTick(() => {
                        this.scrollToBottom();
                        if(this.$refs.textarea) this.$refs.textarea.focus();
                    });
                },

                selectSession(id) {
                    this.currentSessionId = id;
                    this.sidebarOpen = false;
                    this.$nextTick(() => this.scrollToBottom());
                },

                deleteSession(id) {
                    if(!confirm('Are you sure you want to delete this chat?')) return;
                    
                    this.sessions = this.sessions.filter(s => s.id !== id);
                    if (this.currentSessionId === id) {
                        if (this.sessions.length > 0) {
                            this.currentSessionId = this.sessions[0].id;
                        } else {
                            this.createNewSession();
                        }
                    }
                    this.saveSessions();
                },

                saveSessions() {
                    localStorage.setItem('ai_chat_sessions', JSON.stringify(this.sessions));
                },

                setPrompt(text) {
                    this.currentInput = text;
                    if(this.$refs.textarea) this.$refs.textarea.focus();
                },

                renderMarkdown(text) {
                    let html = marked.parse(text);
                    html = html.replace(/<p>/g, '<p class="mb-4 leading-relaxed">')
                               .replace(/<h2>/g, '<h2 class="font-bold text-xl mb-3 mt-5">')
                               .replace(/<h3>/g, '<h3 class="font-bold text-lg mb-2 mt-4">')
                               .replace(/<ul>/g, '<ul class="list-disc list-outside mb-4 space-y-2 ml-5">')
                               .replace(/<ol>/g, '<ol class="list-decimal list-outside mb-4 space-y-2 ml-5">')
                               .replace(/<li>/g, '<li class="pl-1">')
                               .replace(/<pre>/g, '<pre class="bg-slate-800 text-slate-100 p-4 rounded-xl mb-4 overflow-x-auto shadow-inner text-sm">')
                               .replace(/<code>(?!.*<\/pre>)/g, '<code class="bg-indigo-50 text-indigo-700 px-1.5 py-0.5 rounded-md font-mono text-sm border border-indigo-100">');
                    return html;
                },

                scrollToBottom() {
                    const container = document.getElementById('chat-container');
                    if (container) {
                        container.scrollTop = container.scrollHeight;
                    }
                },

                async sendMessage() {
                    if (!this.currentInput.trim() || this.isLoading) return;

                    const prompt = this.currentInput.trim();
                    const sessionIndex = this.sessions.findIndex(s => s.id === this.currentSessionId);
                    
                    if (sessionIndex === -1) return;
                    
                    const session = this.sessions[sessionIndex];

                    // Set title if first message
                    if (session.messages.length === 0) {
                        session.title = prompt.substring(0, 30) + (prompt.length > 30 ? '...' : '');
                    }

                    session.messages.push({ role: 'user', content: prompt });
                    session.updatedAt = Date.now();
                    
                    this.currentInput = '';
                    if(this.$refs.textarea) {
                        this.$refs.textarea.style.height = 'auto';
                    }
                    
                    this.isLoading = true;
                    
                    // Move current session to top
                    const [currentSession] = this.sessions.splice(sessionIndex, 1);
                    this.sessions.unshift(currentSession);
                    
                    this.saveSessions();
                    this.$nextTick(() => this.scrollToBottom());

                    try {
                        const response = await fetch('{{ route('ai.assistant.ask') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({ prompt: prompt })
                        });

                        const data = await response.json();

                        if (response.ok) {
                            currentSession.messages.push({ role: 'ai', content: data.answer });
                        } else {
                            currentSession.messages.push({ role: 'error', content: data.error || 'Something went wrong.' });
                        }
                    } catch (error) {
                        currentSession.messages.push({ role: 'error', content: 'Network error. Please check your connection and try again.' });
                    } finally {
                        this.isLoading = false;
                        currentSession.updatedAt = Date.now();
                        this.saveSessions();
                        this.$nextTick(() => {
                            this.scrollToBottom();
                            if(this.$refs.textarea) this.$refs.textarea.focus();
                        });
                    }
                }
            }));
        });
    </script>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent; 
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1; 
            border-radius: 4px;
            border: 2px solid white;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8; 
        }
        
        /* Auto-resize textarea transition */
        textarea {
            transition: height 0.1s ease-in-out;
        }
    </style>
@endsection

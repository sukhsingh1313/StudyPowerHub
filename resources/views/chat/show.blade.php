@extends('layouts.app')

@section('title', 'Group Chat: ' . $group->name)

@section('content')
    <div class="max-w-4xl mx-auto h-[calc(100vh-8rem)] flex flex-col">
        <!-- Header -->
        <div class="mb-6 shrink-0 flex items-center justify-between">
            <div>
                <h1 class="font-heading text-3xl md:text-4xl font-extrabold text-slate-900 flex items-center gap-3">
                    {{ $group->name }}
                    <span class="px-3 py-1 bg-indigo-100 text-indigo-700 text-sm font-bold rounded-full">Group Chat</span>
                </h1>
                <p class="mt-2 text-slate-500">{{ $group->description ?? 'Discuss and collaborate with your peers.' }}</p>
            </div>
        </div>

        <!-- Chat Interface -->
        <div class="bg-white rounded-2xl shadow-md border border-slate-100 flex flex-col flex-1 overflow-hidden">
            
            <!-- Messages Area (Scrollable) -->
            <div id="messages-container" class="p-6 md:p-8 bg-slate-50 flex-1 overflow-y-auto space-y-6">
                <!-- Messages will be dynamically loaded here by JS -->
                <div class="flex justify-center text-slate-400 py-4" id="loading-indicator">
                    <svg class="animate-spin h-6 w-6 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                </div>
            </div>

            <!-- Input Area -->
            <div class="p-4 md:p-6 bg-white shrink-0 border-t border-slate-100">
                <form id="chat-form" class="relative">
                    <input type="hidden" id="group-id" value="{{ $group->id }}">
                    <textarea 
                        id="message-body"
                        rows="2" 
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl p-4 pr-16 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 resize-none transition-shadow text-slate-700 shadow-inner" 
                        placeholder="Type a message..."
                        required></textarea>
                    
                    <button type="submit" id="send-btn" class="absolute bottom-6 right-6 p-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Axios for AJAX -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const groupId = document.getElementById('group-id').value;
            const messagesContainer = document.getElementById('messages-container');
            const chatForm = document.getElementById('chat-form');
            const messageBody = document.getElementById('message-body');
            const sendBtn = document.getElementById('send-btn');
            
            const currentUserId = {{ auth()->id() }};
            let lastMessageCount = 0;

            // Fetch messages via polling
            function fetchMessages() {
                axios.get(`/api/groups/${groupId}/messages`)
                    .then(response => {
                        const messages = response.data;
                        
                        // Only re-render if we have new messages
                        if (messages.length !== lastMessageCount) {
                            renderMessages(messages);
                            lastMessageCount = messages.length;
                            scrollToBottom();
                        }
                        
                        document.getElementById('loading-indicator')?.remove();
                    })
                    .catch(error => console.error("Error fetching messages:", error));
            }

            function renderMessages(messages) {
                messagesContainer.innerHTML = ''; // Clear container

                if(messages.length === 0) {
                    messagesContainer.innerHTML = `<div class="text-center text-slate-400 py-10 font-medium">Say hello to the group! 👋</div>`;
                    return;
                }

                messages.forEach(msg => {
                    const isMe = msg.user_id === currentUserId;
                    
                    const msgHtml = `
                        <div class="flex gap-4 ${isMe ? 'flex-row-reverse' : ''}">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold shrink-0 shadow-sm border ${isMe ? 'bg-indigo-600 text-white border-indigo-700' : 'bg-white text-slate-600 border-slate-200'}">
                                ${msg.user.name.charAt(0)}
                            </div>
                            <div class="flex flex-col ${isMe ? 'items-end' : 'items-start'} max-w-[80%]">
                                <span class="text-xs text-slate-400 mb-1 font-medium mx-1">${msg.user.name}</span>
                                <div class="px-5 py-3 rounded-2xl shadow-sm text-[15px] leading-relaxed relative group ${isMe ? 'bg-indigo-600 text-white rounded-tr-none' : 'bg-white border border-slate-200 text-slate-800 rounded-tl-none'}">
                                    ${escapeHtml(msg.body)}
                                    ${isMe ? `
                                    <button onclick="deleteMessage(${msg.id})" class="absolute top-1/2 -translate-y-1/2 -left-10 text-rose-500 hover:text-rose-700 opacity-0 group-hover:opacity-100 transition-opacity bg-white rounded-full p-1.5 shadow-sm border border-slate-100" title="Delete message">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                    ` : ''}
                                </div>
                            </div>
                        </div>
                    `;
                    messagesContainer.insertAdjacentHTML('beforeend', msgHtml);
                });
            }

            function escapeHtml(unsafe) {
                return unsafe
                     .replace(/&/g, "&amp;")
                     .replace(/</g, "&lt;")
                     .replace(/>/g, "&gt;")
                     .replace(/"/g, "&quot;")
                     .replace(/'/g, "&#039;");
            }

            window.deleteMessage = function(messageId) {
                if(!confirm('Are you sure you want to delete this message?')) return;
                
                axios.delete(`/api/messages/${messageId}`, {
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
                })
                .then(response => {
                    fetchMessages(); // Refresh UI
                })
                .catch(error => {
                    console.error("Error deleting message:", error);
                    alert(error.response?.data?.message || "Failed to delete message.");
                });
            };

            function scrollToBottom() {
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }

            // Handle form submission
            chatForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const body = messageBody.value.trim();
                if (!body) return;

                // Disable UI while sending
                sendBtn.disabled = true;
                messageBody.disabled = true;

                axios.post(`/api/groups/${groupId}/messages`, { body: body }, {
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
                })
                .then(response => {
                    messageBody.value = '';
                    fetchMessages(); // Immediately fetch to update UI
                })
                .catch(error => {
                    console.error("Error sending message:", error);
                    if (error.response && error.response.status === 422) {
                        const errors = error.response.data.errors;
                        if (errors && errors.body) {
                            alert(errors.body[0]);
                        } else {
                            alert(error.response.data.message || "Invalid message format.");
                        }
                    } else {
                        alert("Failed to send message. Please try again.");
                    }
                })
                .finally(() => {
                    sendBtn.disabled = false;
                    messageBody.disabled = false;
                    messageBody.focus();
                });
            });

            // Enter key to submit
            messageBody.addEventListener('keydown', function(e) {
                if(e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    chatForm.dispatchEvent(new Event('submit'));
                }
            });

            // Start polling every 3 seconds
            fetchMessages();
            setInterval(fetchMessages, 3000);
        });
    </script>
@endsection

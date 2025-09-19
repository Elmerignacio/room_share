<x-layout />
<x-Admin.sidebar />

<main class="flex-1 p-6">

            <!-- Chat Interface -->
            <div class="flex-1 flex h-full min-h-0">
                <!-- Conversations List -->
                <div class="w-1/3 bg-white border-r border-gray-200 flex flex-col h-full">
                    <div class="p-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white flex-shrink-0">
                        <h2 class="text-lg font-bold">Chat Conversations</h2>
                        <p class="text-sm text-blue-100">Manage owner communications</p>
                    </div>

                    <div class="flex-1 overflow-y-auto min-h-0 max-h-full">
                        @if(isset($allConversations) && $allConversations->count() > 0)
                            @foreach($allConversations as $conversation)
                                <a href="{{ route('admin.chat', isset($conversation['is_client_inquiry']) ? ['user_email' => $conversation['owner_email'], 'client_name' => $conversation['client_name']] : ['user_email' => $conversation['owner_email'], 'user_type' => 'owner']) }}" 
                                   class="block p-4 border-b border-gray-100 hover:bg-gray-50 transition-colors
                                   {{ (isset($selectedUserEmail) && $selectedUserEmail === ($conversation['owner_email'] ?? '')) ? 'bg-blue-50 border-l-4 border-l-blue-500' : '' }}">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-2">
                                                <p class="text-sm font-medium text-gray-900 truncate">
                                                    {{ $conversation['owner_name'] ?? 'Landlord' }}
                                                </p>
                                                @if(isset($conversation['is_client_inquiry']))
                                                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-medium">Client Inquiry</span>
                                                @else
                                                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full font-medium">Owner</span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-gray-500 truncate">
                                                {{ $conversation['owner_email'] ?? '' }}
                                            </p>
                                            @if(isset($conversation['last_message_time']) && $conversation['last_message_time'])
                                                <p class="text-xs text-gray-400 mt-1">
                                                    {{ date('M j, g:i A', strtotime($conversation['last_message_time'])) }}
                                                </p>
                                            @else
                                                <p class="text-xs text-gray-400 mt-1">
                                                    No messages yet
                                                </p>
                                            @endif
                                        </div>
                                        @if(isset($conversation['unread_count']) && $conversation['unread_count'] > 0)
                                            <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1 font-semibold">
                                                {{ $conversation['unread_count'] }}
                                            </span>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        @else
                            <div class="p-8 text-center text-gray-500">
                                <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                <p class="text-sm">No conversations available</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Chat Messages -->
                <div class="flex-1 flex flex-col h-full min-h-0">
                    @if(isset($selectedUserEmail))
                        <!-- Chat Header -->
                        <div class="p-4 bg-white border-b border-gray-200 flex-shrink-0">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-semibold text-gray-900">
                                            {{ $allConversations->where('owner_email', $selectedUserEmail)->first()['owner_name'] ?? 'Landlord' }}
                                        </h3>
                                        @if(isset($selectedClientName))
                                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-medium">Client Inquiry</span>
                                        @else
                                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full font-medium">Owner</span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-gray-500">{{ $selectedUserEmail }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Messages Container -->
                        <div id="messagesContainer" class="flex-1 p-4 overflow-y-auto bg-gray-50 space-y-4 min-h-0">
                            @foreach($messages as $message)
                                @if($message->sender_type === 'owner')
                                    <!-- Owner Message (Left) -->
                                    <div class="flex justify-start">
                                        <div class="max-w-xs lg:max-w-md">
                                            <div class="bg-white p-3 rounded-2xl rounded-bl-md border border-gray-200">
                                                <p class="text-sm text-gray-800 whitespace-pre-line">{{ $message->message }}</p>
                                            </div>
                                            <div class="text-xs text-gray-500 mt-1">
                                                {{ $message->actual_owner_name ?? $message->owner_name ?? 'Landlord' }} • {{ date('M j, Y g:i A', strtotime($message->created_at)) }}
                                            </div>
                                        </div>
                                    </div>
                                @elseif($message->sender_type === 'client')
                                    <!-- Client Inquiry Message (Left) -->
                                    <div class="flex justify-start">
                                        <div class="max-w-xs lg:max-w-md">
                                            <div class="bg-white p-3 rounded-2xl rounded-bl-md border border-gray-200">
                                                <p class="text-sm text-gray-800 whitespace-pre-line">{{ $message->message }}</p>
                                            </div>
                                            <div class="text-xs text-gray-500 mt-1">
                                                {{ $message->name ?? 'Client' }} • {{ date('M j, Y g:i A', strtotime($message->created_at)) }}
                                            </div>
                                        </div>
                                    </div>
                                @elseif($message->sender_type === 'owner_reply_to_client')
                                    <!-- Owner Reply to Client Message (Left) -->
                                    <div class="flex justify-start">
                                        <div class="max-w-xs lg:max-w-md">
                                            <div class="bg-white p-3 rounded-2xl rounded-bl-md border border-gray-200">
                                                <p class="text-sm text-gray-800 whitespace-pre-line">{{ $message->message }}</p>
                                            </div>
                                            <div class="text-xs text-gray-500 mt-1">
                                                {{ $message->actual_owner_name ?? $message->owner_name ?? 'Landlord' }} (Reply to Client) • {{ date('M j, Y g:i A', strtotime($message->created_at)) }}
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <!-- Admin Message (Right) -->
                                    <div class="flex justify-end">
                                        <div class="max-w-xs lg:max-w-md">
                                            <div class="bg-blue-600 text-white p-3 rounded-2xl rounded-br-md">
                                                <p class="text-sm whitespace-pre-line">{{ $message->message }}</p>
                                            </div>
                                            <div class="text-xs text-gray-500 mt-1 text-right">
                                                {{ $message->admin_name ?? 'Admin Support' }} • {{ date('M j, Y g:i A', strtotime($message->created_at)) }}
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <!-- Message Input - Only for owner conversations, not client inquiries -->
                        @if(!isset($selectedClientName))
                        <div class="p-4 bg-white border-t border-gray-200 flex-shrink-0">
                            <form id="chatForm" class="flex gap-3">
                                @csrf
                                <input type="hidden" name="user_email" value="{{ $selectedUserEmail }}">
                                <input type="hidden" name="user_type" value="{{ $selectedUserType }}">
                                <textarea 
                                    id="messageInput" 
                                    name="message" 
                                    placeholder="Type your reply..."
                                    class="flex-1 p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                                    rows="1"
                                    required
                                    maxlength="1000"></textarea>
                                <button 
                                    type="submit" 
                                    id="sendButton"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-lg font-semibold transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                        @else
                        <!-- Display message for client inquiries that admins can only view -->
                        <div class="p-4 bg-white border-t border-gray-200 flex-shrink-0">
                            <div class="text-center text-gray-500 text-sm">
                                <p>This is a client inquiry conversation. You can view the messages but cannot reply directly.</p>
                                <p class="mt-1">To communicate with the client, please contact them through other means.</p>
                            </div>
                        </div>
                        @endif
                    @else
                        <!-- No conversation selected -->
                        <div class="flex-1 flex items-center justify-center bg-gray-50">
                            <div class="text-center">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Select a conversation</h3>
                                <p class="text-gray-500">Choose a conversation from the sidebar to start messaging</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
</main>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chatForm = document.getElementById('chatForm');
            const messageInput = document.getElementById('messageInput');
            const sendButton = document.getElementById('sendButton');
            const messagesContainer = document.getElementById('messagesContainer');
            
            if (chatForm) {
                // Auto-resize textarea
                messageInput.addEventListener('input', function() {
                    this.style.height = 'auto';
                    this.style.height = (this.scrollHeight) + 'px';
                });
                
                // Handle form submission
                chatForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const message = messageInput.value.trim();
                    const userEmail = document.querySelector('input[name="user_email"]').value;
                    const userType = document.querySelector('input[name="user_type"]').value;
                    
                    if (!message) return;
                    
                    // Disable send button
                    sendButton.disabled = true;
                    sendButton.innerHTML = `
                        <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    `;
                    
                    // Send message via AJAX
                    const formData = new FormData();
                    formData.append('message', message);
                    formData.append('user_email', userEmail);
                    formData.append('user_type', userType);
                    formData.append('_token', '{{ csrf_token() }}');
                    
                    fetch('{{ route("admin.chat.send") }}', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok: ' + response.status);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // Add message to chat
                            addMessageToChat(data.data);
                            
                            // Clear input
                            messageInput.value = '';
                            messageInput.style.height = 'auto';
                            
                            // Scroll to bottom
                            messagesContainer.scrollTop = messagesContainer.scrollHeight;
                        } else {
                            alert(data.message || 'Failed to send message');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred while sending the message: ' + error.message);
                    })
                    .finally(() => {
                        // Re-enable send button
                        sendButton.disabled = false;
                        sendButton.innerHTML = `
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                        `;
                    });
                });
                
                // Function to add message to chat
                function addMessageToChat(messageData) {
                    const messageElement = document.createElement('div');
                    messageElement.className = 'flex justify-end';
                    messageElement.innerHTML = `
                        <div class="max-w-xs lg:max-w-md">
                            <div class="bg-blue-600 text-white p-3 rounded-2xl rounded-br-md">
                                <p class="text-sm whitespace-pre-line">${messageData.message}</p>
                            </div>
                            <div class="text-xs text-gray-500 mt-1 text-right">
                                Admin • ${messageData.created_at}
                            </div>
                        </div>
                    `;
                    
                    messagesContainer.appendChild(messageElement);
                }
                
                // Check for pre-filled message from property modal
                const prefilledMessage = localStorage.getItem('chatPrefilledMessage');
                if (prefilledMessage) {
                    messageInput.value = prefilledMessage;
                    // Auto-resize textarea
                    messageInput.style.height = 'auto';
                    messageInput.style.height = (messageInput.scrollHeight) + 'px';
                    
                    // Remove from localStorage after using
                    localStorage.removeItem('chatPrefilledMessage');
                    
                    // Focus on the input
                    messageInput.focus();
                }
                
                // Auto-scroll to bottom on page load
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
                
                // Enter key to send (Shift+Enter for new line)
                messageInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        chatForm.dispatchEvent(new Event('submit'));
                    }
                });
            }
        });
    </script>
</```
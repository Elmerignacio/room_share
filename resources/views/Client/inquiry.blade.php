<x-layout /> 
<meta name="csrf-token" content="{{ csrf_token() }}">
<main class="flex-1 flex flex-col">
   <x-Client.header :user="$user"/>

  <div class="p-6 flex-grow flex flex-col">
     <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Property Inquiries</h1>
        <p class="text-gray-600">Manage your property inquiries and conversations with owners</p>
     </div>

     <!-- Debug information -->
    <!--
    <div class="mb-4 p-4 bg-yellow-100 rounded-lg">
        <p>Selected Property ID: {{ $selectedPropertyId ?? 'Not set' }}</p>
        <p>Property exists: {{ isset($property) ? 'Yes' : 'No' }}</p>
        <p>Messages count: {{ $messages->count() ?? '0' }}</p>
        @if(isset($debugInfo))
            <p>Debug Info:</p>
            <ul>
                @foreach($debugInfo as $key => $value)
                    <li>{{ $key }}: {{ is_array($value) || is_object($value) ? print_r($value, true) : $value }}</li>
                @endforeach
            </ul>
        @endif
    </div>
    -->

     <!-- Tabs -->
     <div class="border-b border-gray-200 mb-8">
       <x-Client.navigation :pending-applications-count="$pendingApplicationsCount ?? 0" />
     </div>

     <div class="flex flex-col lg:flex-row gap-6">
         <!-- Inquiries List -->
         <div class="w-full lg:w-1/3 bg-white rounded-xl shadow-md flex flex-col h-[calc(100vh-300px)]">
            <div class="p-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white flex-shrink-0 rounded-t-xl">
                <h2 class="text-lg font-bold">Your Inquiries</h2>
                <p class="text-sm text-blue-100">Property conversations</p>
            </div>
            <div class="flex-1 overflow-y-auto min-h-0">
                @if($allInquiries && $allInquiries->count() > 0)
                    <div class="space-y-3 p-4">
                        @foreach($allInquiries as $inquiry)
                            @if($inquiry->property_id)
                                <a href="{{ route('client.inquiry', ['property_id' => $inquiry->property_id]) }}" 
                                   class="block p-4 border border-gray-100 hover:bg-gray-50 transition rounded-lg
                                   {{ (isset($selectedPropertyId) && $selectedPropertyId == $inquiry->property_id) ? 'bg-blue-50 border-l-4 border-l-blue-500' : 'border-gray-200' }}">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1 min-w-0">
                                            <h3 class="font-medium text-gray-900 truncate">{{ $inquiry->owner_name ?? 'Property Owner' }}</h3>
                                            <p class="text-xs text-gray-400 mt-1">
                                                {{ isset($inquiry->last_message_time) ? date('M j, g:i A', strtotime($inquiry->last_message_time)) : 'Unknown time' }}
                                            </p>
                                        </div>
                                        @if(isset($inquiry->unread_count) && $inquiry->unread_count > 0)
                                            <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1 font-semibold">
                                                {{ $inquiry->unread_count }}
                                            </span>
                                        @endif
                                    </div>
                                </a>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="p-8 text-center text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                        <p class="text-sm">You haven't made any inquiries yet.</p>
                        <a href="{{ route('client.findingapartment') }}" class="text-blue-500 hover:underline mt-2 inline-block">
                            Browse properties
                        </a>
                    </div>
                @endif
            </div>
        </div>

         <!-- Conversation Area -->
         <div class="w-full lg:w-2/3 flex flex-col">
             @if($selectedPropertyId)
                 <div class="bg-white rounded-xl shadow-md flex flex-col h-[calc(100vh-300px)]">
                     <!-- Property Header -->
                     <div class="p-4 bg-white border-b border-gray-200 flex-shrink-0 rounded-t-xl">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h2 class="font-bold text-lg">{{ $property->apartment ?? $property->property_name ?? 'Property #' . ($property->property_id ?? $selectedPropertyId ?? 'Unknown') }}</h2>
                                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-medium">Property</span>
                                </div>
                                <p class="text-gray-600 text-sm">{{ $property->location ?? 'Location not available' }}</p>
                            </div>
                        </div>
                        
                        <!-- Property Owner Profile Section -->
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <div class="flex items-center gap-3">
                                @if(isset($property) && isset($property->avatar) && $property->avatar)
                                    <img src="{{ $property->avatar }}" alt="Owner Avatar" class="w-10 h-10 rounded-full object-cover">
                                @else
                                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                @endif
                                <div>
                                    <h3 class="font-medium text-gray-900">Property Owner</h3>
                                    <p class="text-gray-600 text-sm">{{ $property->owner_name ?? 'Owner Name' }}</p>
                                </div>
                            </div>
                            <div class="mt-2 ml-13 text-sm">
                                <p class="text-gray-500">Email: {{ $property->email ?? 'Email not available' }}</p>
                                @if(isset($property) && isset($property->contact_number) && $property->contact_number)
                                    <p class="text-gray-500">Phone: {{ $property->contact_number }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                     <!-- Messages Container -->
                    <div id="messagesContainer" class="flex-grow overflow-y-auto p-4 bg-gray-50 space-y-4" style="max-height: calc(100vh - 400px);">
                        @forelse($messages as $message)
                            @if(isset($message->sender_type) && $message->sender_type === 'client')
                                <!-- Client Message (Right) -->
                                <div class="flex justify-end">
                                    <div class="max-w-xs lg:max-w-md">
                                        <div class="bg-blue-600 text-white p-3 rounded-2xl rounded-br-md">
                                            <p class="text-sm whitespace-pre-line">{{ $message->message ?? 'No message content' }}</p>
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1 text-right">
                                            You • {{ isset($message->created_at) ? date('M j, Y g:i A', strtotime($message->created_at)) : 'Unknown time' }}
                                        </div>
                                    </div>
                                </div>
                            @elseif(isset($message->sender_type) && $message->sender_type === 'owner_reply_to_client')
                                <!-- Owner Message (Left) -->
                                <div class="flex justify-start">
                                    <div class="max-w-xs lg:max-w-md">
                                        <div class="bg-white p-3 rounded-2xl rounded-bl-md border border-gray-200">
                                            <p class="text-sm whitespace-pre-line">{{ $message->message ?? 'No message content' }}</p>
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $property->owner_name ?? $message->name ?? 'Owner' }} • {{ isset($message->created_at) ? date('M j, Y g:i A', strtotime($message->created_at)) : 'Unknown time' }}
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- Other message types (shouldn't normally appear in this context) -->
                                <div class="flex justify-start">
                                    <div class="max-w-xs lg:max-w-md">
                                        <div class="bg-white p-3 rounded-2xl rounded-bl-md border border-gray-200">
                                            <p class="text-sm whitespace-pre-line">{{ $message->message ?? 'No message content' }}</p>
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $property->owner_name ?? $message->name ?? 'Owner' }} • {{ isset($message->created_at) ? date('M j, Y g:i A', strtotime($message->created_at)) : 'Unknown time' }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <!-- No messages found -->
                            <div class="text-center text-gray-500 py-4">
                                <svg class="w-12 h-12 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                <p class="text-sm mt-2">No messages found for this property.</p>
                            </div>
                        @endforelse
                    </div>

                     <!-- Reply Form -->
                     <div class="p-4 bg-white border-t border-gray-200 flex-shrink-0 rounded-b-xl">
                         <form id="replyForm" class="flex gap-3">
                             @csrf
                             <input type="hidden" name="property_id" value="{{ $property->property_id ?? $selectedPropertyId ?? '' }}">
                             <textarea 
                                 name="message" 
                                 placeholder="Type your message..."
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
                 </div>
             @else
                 <div class="bg-white rounded-xl shadow-md flex-1 flex items-center justify-center h-[calc(100vh-300px)]">
                     <div class="text-center p-8">
                         <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                         </svg>
                         <h3 class="text-lg font-medium text-gray-900 mt-4">Select an inquiry</h3>
                         <p class="text-gray-500 mt-2">Choose an inquiry from the list to view the conversation</p>
                     </div>
                 </div>
             @endif
         </div>
     </div>
  </div>
   
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const replyForm = document.getElementById('replyForm');
    const messageInput = document.querySelector('textarea[name="message"]');
    const messagesContainer = document.getElementById('messagesContainer');
    const sendButton = document.getElementById('sendButton');
    
    if (replyForm) {
        // Auto-resize textarea
        messageInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
        
        // Function to scroll to bottom of messages
        function scrollToBottom() {
            if (messagesContainer) {
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }
        }
        
        // Scroll to bottom on page load with a small delay to ensure content is rendered
        setTimeout(function() {
            scrollToBottom();
        }, 100);
        
        replyForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const message = messageInput.value.trim();
            if (!message) return;
            
            const formData = new FormData(replyForm);
            
            // Disable send button
            sendButton.disabled = true;
            sendButton.innerHTML = `
                <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            `;
            
            // Send reply via AJAX
            fetch('{{ route("client.inquiry.reply") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Add message to chat
                    addMessageToChat(data.data);
                    
                    // Clear input
                    messageInput.value = '';
                    messageInput.style.height = 'auto';
                    
                    // Scroll to bottom
                    scrollToBottom();
                } else {
                    alert(data.message || 'Failed to send message');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while sending the message');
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
            // Validate messageData
            if (!messageData || !messageData.message) {
                console.error('Invalid message data:', messageData);
                return;
            }
            
            const messageElement = document.createElement('div');
            messageElement.className = 'flex justify-end';
            
            // Determine sender type for styling
            const senderType = messageData.sender_type || 'client';
            const isClient = senderType === 'client';
            
            if (isClient) {
                messageElement.innerHTML = `
                    <div class="max-w-xs lg:max-w-md">
                        <div class="bg-blue-600 text-white p-3 rounded-2xl rounded-br-md">
                            <p class="text-sm whitespace-pre-line">${messageData.message}</p>
                        </div>
                        <div class="text-xs text-gray-500 mt-1 text-right">
                            You • ${messageData.created_at || new Date().toLocaleString()}
                        </div>
                    </div>
                `;
            } else {
                messageElement.className = 'flex justify-start';
                messageElement.innerHTML = `
                    <div class="max-w-xs lg:max-w-md">
                        <div class="bg-white p-3 rounded-2xl rounded-bl-md border border-gray-200">
                            <p class="text-sm whitespace-pre-line">${messageData.message}</p>
                        </div>
                        <div class="text-xs text-gray-500 mt-1">
                            ${messageData.sender_name || 'Owner'} • ${messageData.created_at || new Date().toLocaleString()}
                        </div>
                    </div>
                `;
            }
            
            messagesContainer.appendChild(messageElement);
            
            // Scroll to bottom after adding new message
            setTimeout(scrollToBottom, 100);
        }
        
        // Enter key to send (Shift+Enter for new line)
        messageInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                replyForm.dispatchEvent(new Event('submit'));
            }
        });
    }
});
</script>
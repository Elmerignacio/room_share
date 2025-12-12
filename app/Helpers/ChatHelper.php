<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ChatHelper
{
    /**
     * Get all messages between owner and admin
     */
    public static function getOwnerMessages($ownerEmail)
    {
        return DB::table('messages')
            ->leftJoin('users', 'messages.user_id', '=', 'users.user_id')
            ->select('messages.*', 'users.name as actual_owner_name')
            ->where('users.email', $ownerEmail)
            ->where(function($query) {
                $query->where('messages.sender_type', 'owner')
                      ->orWhere('messages.sender_type', 'admin');
            })
            ->orderBy('messages.created_at', 'asc')
            ->get();
    }

    /**
     * Send message from owner to admin
     */
    public static function sendOwnerMessage($ownerEmail, $ownerName, $adminName, $message)
    {
        // Get the user_id for the owner
        $user = DB::table('users')->where('email', $ownerEmail)->first();
        if (!$user) {
            throw new \Exception('User not found');
        }
        
        return DB::table('messages')->insert([
            'user_id' => $user->user_id, // Owner's user_id as identifier
            'name' => $adminName,   // Admin's name (the person this conversation is with)
            'message' => $message,
            'sender_type' => 'owner',
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Send message from admin to owner
     */
    public static function sendAdminMessage($ownerEmail, $adminName, $message)
    {
        // Get the user_id for the owner
        $user = DB::table('users')->where('email', $ownerEmail)->first();
        if (!$user) {
            throw new \Exception('User not found');
        }
        
        return DB::table('messages')->insert([
            'user_id' => $user->user_id, // Owner's user_id as recipient identifier
            'name' => $adminName,   // Admin's name (the person sending this message)
            'message' => $message,
            'sender_type' => 'admin',
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Mark messages as read
     */
    public static function markMessagesAsRead($ownerEmail, $senderType = null)
    {
        // Get the user_id for the owner
        $user = DB::table('users')->where('email', $ownerEmail)->first();
        if (!$user) {
            return 0; // No user found, nothing to update
        }
        
        $query = DB::table('messages')
            ->where('user_id', $user->user_id);

        if ($senderType) {
            // Handle the special case for owner messages which can be 'owner' or 'owner_reply_to_client'
            if ($senderType === 'owner') {
                $query->where(function($q) {
                    $q->where('sender_type', 'owner')
                      ->orWhere('sender_type', 'owner_reply_to_client');
                });
            } else {
                $query->where('sender_type', $senderType);
            }
        }

        return $query->update(['is_read' => true, 'updated_at' => now()]);
    }

    /**
     * Get unread message count for owner
     */
    public static function getUnreadMessageCount($ownerEmail)
    {
        // Get the user_id for the owner
        $user = DB::table('users')->where('email', $ownerEmail)->first();
        if (!$user) {
            return 0; // No user found
        }
        
        return DB::table('messages')
            ->where('user_id', $user->user_id)
            ->where('is_read', false)
            ->count();
    }

    /**
     * Get all conversations for admin (from all owners)
     * If $adminName is provided, only count unread messages for that specific admin
     */
    public static function getAdminConversations($adminName = null)
    {
        // Get conversations with message history
        // We need to handle owner messages and client inquiries separately to avoid duplicates
        
        // Get owner conversations (messages where sender_type = 'owner')
        $ownerQuery = DB::table('messages')
            ->leftJoin('users', 'messages.user_id', '=', 'users.user_id')
            ->select(
                'users.email as owner_email',
                'users.name as owner_name',
                DB::raw('MAX(messages.created_at) as last_message_time'),
                DB::raw('NULL as client_name'),
                DB::raw('NULL as is_client_inquiry')
            )
            ->where('messages.sender_type', 'owner')
            ->orWhere('messages.sender_type', 'owner_reply_to_client')
            ->groupBy('users.email', 'users.name');
        
        // Get client inquiry conversations (messages where sender_type = 'client')
        $clientQuery = DB::table('messages')
            ->leftJoin('users', 'messages.user_id', '=', 'users.user_id')
            ->select(
                'users.email as owner_email',
                'users.name as owner_name',
                DB::raw('MAX(messages.created_at) as last_message_time'),
                'messages.name as client_name',
                DB::raw('1 as is_client_inquiry')
            )
            ->where('messages.sender_type', 'client')
            ->groupBy('users.email', 'users.name', 'messages.name');
        
        // Combine both queries using union
        $conversationsWithMessages = $ownerQuery->union($clientQuery)->get();
        
        // Group by owner_email and owner_name to eliminate duplicates
        $groupedConversations = collect($conversationsWithMessages)->groupBy(function($item) {
            return $item->owner_email . '|' . $item->owner_name . '|' . ($item->is_client_inquiry ? $item->client_name : 'owner');
        })->map(function($group) use ($adminName) {
            // For each group, take the latest last_message_time
            $latestTime = $group->max('last_message_time');
            
            // Calculate unread count for this specific admin if provided
            $unreadCount = 0;
            if ($adminName) {
                // Get the user_id for the owner
                $ownerEmail = $group->first()->owner_email;
                $user = DB::table('users')->where('email', $ownerEmail)->first();
                
                if ($user) {
                    // Count unread messages from owner to this specific admin
                    // Note: We only count 'owner' messages (direct to admin), not 'owner_reply_to_client' or 'client' messages
                    $unreadCount = DB::table('messages')
                        ->where('user_id', $user->user_id)
                        ->where('name', $adminName)
                        ->where('is_read', false)
                        ->where('sender_type', 'owner')  // Only direct messages to admin, not replies to clients
                        ->count();
                }
            } else {
                // If no specific admin, count only unread messages from owners to admins (not client messages)
                $ownerEmail = $group->first()->owner_email;
                $user = DB::table('users')->where('email', $ownerEmail)->first();
                
                if ($user) {
                    // Count only unread messages from owners to admins (not client messages or owner replies to clients)
                    $unreadCount = DB::table('messages')
                        ->where('user_id', $user->user_id)
                        ->where('is_read', false)
                        ->where('sender_type', 'owner')  // Only direct messages to admin, not replies to clients
                        ->count();
                }
            }
            
            return (object) [
                'owner_email' => $group->first()->owner_email,
                'owner_name' => $group->first()->owner_name,
                'last_message_time' => $latestTime,
                'unread_count' => $unreadCount,
                'client_name' => $group->first()->client_name,
                'is_client_inquiry' => $group->first()->is_client_inquiry
            ];
        })->values();
        
        // Also get all owners who have properties but no messages yet
        $ownersWithoutMessages = DB::table('users')
            ->leftJoin('messages', 'users.user_id', '=', 'messages.user_id')
            ->where('users.role', 'landlord')
            ->whereNull('messages.user_id') // No messages
            ->select(
                'users.email as owner_email',
                'users.name as owner_name',
                DB::raw('NULL as last_message_time'),
                DB::raw('0 as unread_count'),
                DB::raw('NULL as client_name'),
                DB::raw('NULL as is_client_inquiry')
            )
            ->get();
        
        // Merge both collections
        $allConversations = $groupedConversations->merge($ownersWithoutMessages);
        
        // Sort by last_message_time in descending order
        return $allConversations->sortByDesc(function($conversation) {
            return $conversation->last_message_time ?? '1970-01-01 00:00:00';
        })->values();
    }

    /**
     * Get all admin users for the conversation list
     */
    public static function getAllAdminUsers()
    {
        return DB::table('users')
            ->where('role', 'admin')
            ->orWhere('role', 'admin_support')
            ->select('email', 'name')
            ->get();
    }

    /**
     * Get conversations for a specific owner (different admin staff members they've chatted with)
     */
    public static function getOwnerConversations($ownerEmail)
    {
        // Get the user_id for the owner
        $user = DB::table('users')->where('email', $ownerEmail)->first();
        if (!$user) {
            return collect(); // Return empty collection if user not found
        }
        
        // Get all messages for this owner (both sent and received)
        $messages = DB::table('messages')
            ->where('user_id', $user->user_id)
            ->orderBy('created_at', 'asc')
            ->get();
        
        // Group messages by the person they're communicating with
        $conversations = $messages->groupBy('name')->map(function($conversationMessages, $contactName) use ($user) {
            // Determine if this is a client inquiry or admin conversation
            $isClientInquiry = $conversationMessages->first()->sender_type === 'client';
            
            // Get the latest message time
            $lastMessageTime = $conversationMessages->max('created_at');
            
            // Count unread messages (messages not sent by the owner/admin)
            $unreadCount = $conversationMessages->filter(function($message) use ($user) {
                // For client inquiries, count messages from the client
                // For admin conversations, count messages from the admin
                return !$message->is_read && (
                    ($message->sender_type === 'client') || 
                    ($message->sender_type === 'admin')
                );
            })->count();
            
            return (object) [
                'contact_name' => $contactName,
                'last_message_time' => $lastMessageTime,
                'unread_count' => $unreadCount,
                'is_client_inquiry' => $isClientInquiry,
                'property_id' => $conversationMessages->first()->property_id ?? null
            ];
        })->values();
        
        // Sort by last_message_time in descending order
        return $conversations->sortByDesc(function($conversation) {
            return $conversation->last_message_time ?? '1970-01-01 00:00:00';
        })->values();
    }

    /**
     * Get all conversations for a specific owner (both admin conversations and client inquiries)
     * This now includes all admin users, even those without existing conversations
     */
    public static function getOwnerAllConversations($ownerEmail)
    {
        // Get the user_id for the owner
        $user = DB::table('users')->where('email', $ownerEmail)->first();
        if (!$user) {
            return collect(); // No user found
        }
        
        // Get admin conversations (messages where sender_type = 'admin')
        $adminConversations = DB::table('messages')
            ->select(
                'name as admin_name',
                DB::raw('MAX(created_at) as last_message_time'),
                DB::raw('COUNT(CASE WHEN is_read = 0 AND sender_type = "admin" THEN 1 END) as unread_count'),
                DB::raw('"admin" as conversation_type'),
                DB::raw('NULL as is_client_inquiry'),
                DB::raw('NULL as property_id')
            )
            ->where('user_id', $user->user_id)
            ->where('sender_type', 'admin')
            ->groupBy('name');
        
        // Get client inquiry conversations (messages where sender_type = 'client' or 'owner_reply_to_client')
        // Group by client name only to avoid duplication
        $clientInquiries = DB::table('messages')
            ->select(
                'name as admin_name',
                DB::raw('MAX(created_at) as last_message_time'),
                DB::raw('COUNT(CASE WHEN is_read = 0 AND sender_type = "client" THEN 1 END) as unread_count'),
                DB::raw('"client" as conversation_type'),
                DB::raw('1 as is_client_inquiry'),
                DB::raw('MIN(property_id) as property_id') // Get one property ID for reference
            )
            ->where('user_id', $user->user_id)
            ->where(function($query) {
                $query->where('sender_type', 'client')
                      ->orWhere('sender_type', 'owner_reply_to_client');
            })
            ->groupBy('name'); // Group by client name only, not by property_id
        
        // Combine both queries using union
        $allConversations = $adminConversations->union($clientInquiries)->get();
        
        // Get all admin users to ensure they appear in the conversation list
        $allAdminUsers = self::getAllAdminUsers();
        
        // Create a collection to hold the final conversations
        $finalConversations = collect();
        
        // Add existing conversations (admin and client) to the final collection
        foreach ($allConversations as $conversation) {
            $finalConversations->push((object) [
                'admin_name' => $conversation->admin_name,
                'last_message_time' => $conversation->last_message_time,
                'unread_count' => $conversation->unread_count,
                'conversation_type' => $conversation->conversation_type,
                'is_client_inquiry' => $conversation->is_client_inquiry,
                'property_id' => $conversation->property_id
            ]);
        }
        
        // Add admin users that don't have existing conversations
        foreach ($allAdminUsers as $adminUser) {
            // Check if this admin already has a conversation
            $existingConversation = $finalConversations->first(function($conv) use ($adminUser) {
                return $conv->admin_name === $adminUser->name && !$conv->is_client_inquiry;
            });
            
            // If no existing conversation, add a placeholder for this admin
            if (!$existingConversation) {
                $finalConversations->push((object) [
                    'admin_name' => $adminUser->name,
                    'last_message_time' => null,
                    'unread_count' => 0,
                    'conversation_type' => 'admin',
                    'is_client_inquiry' => null,
                    'property_id' => null
                ]);
            }
        }
        
        // Sort by last_message_time in descending order (nulls last)
        return $finalConversations->sortByDesc(function($conversation) {
            return $conversation->last_message_time ?? '1970-01-01 00:00:00';
        })->values();
    }

    /**
     * Get total unread messages count for admin (from all owners)
     * Note: This only counts direct owner-to-admin messages, excluding client messages 
     * and owner replies to clients as they should not trigger admin notifications
     */
    public static function getAdminUnreadCount()
    {
        return DB::table('messages')
            ->where('sender_type', 'owner')  // Only direct messages to admin, not replies to clients
            ->where('is_read', false)
            ->count();
    }

    /**
     * Get unread messages count for specific owner (from admin and client inquiries)
     */
    public static function getOwnerUnreadCount($ownerEmail)
    {
        // Get the user_id for the owner
        $user = DB::table('users')->where('email', $ownerEmail)->first();
        if (!$user) {
            return 0; // No user found
        }
        
        return DB::table('messages')
            ->where('user_id', $user->user_id)
            ->where(function($query) {
                // Admin messages to owner
                $query->where('sender_type', 'admin')
                      // Client inquiries to owner
                      ->orWhere('sender_type', 'client');
            })
            ->where('is_read', false)
            ->count();
    }

    /**
     * Get total unread client inquiries count for a specific client
     */
    public static function getClientUnreadInquiriesCount($clientName)
    {
        // Get all unread messages for this client where sender is not the client (i.e., replies from owners)
        return DB::table('messages')
            ->where('name', $clientName)
            ->where('sender_type', '!=', 'client') // Replies from owners/admins
            ->where('is_read', false)
            ->count();
    }

    /**
     * Get messages between owner and specific admin or client
     */
    public static function getOwnerMessagesWithAdminOrClient($ownerEmail, $contactName, $isClientInquiry = false)
    {
        // Get the user_id for the owner
        $user = DB::table('users')->where('email', $ownerEmail)->first();
        if (!$user) {
            return collect(); // No user found
        }
        
        if ($isClientInquiry) {
            // Get messages where the owner is the recipient and the contact is a client
            return DB::table('messages')
                ->leftJoin('users', 'messages.user_id', '=', 'users.user_id')
                ->select('messages.*', 'users.name as actual_owner_name')
                ->where('messages.user_id', $user->user_id)  // Owner's user_id
                ->where('messages.name', $contactName)  // Client's name
                ->where(function($query) {
                    // Messages sent by client to owner
                    $query->where('messages.sender_type', 'client')
                          // Messages sent by owner as reply to client
                          ->orWhere('messages.sender_type', 'owner_reply_to_client');
                })
                ->orderBy('messages.created_at', 'asc')
                ->get();
        } else {
            // Get admin user to get their email
            $adminUser = DB::table('users')
                ->where('name', $contactName)
                ->where(function($query) {
                    $query->where('role', 'admin')
                          ->orWhere('role', 'admin_support');
                })
                ->first();
            
            if (!$adminUser) {
                return collect(); // Return empty collection if admin not found
            }
            
            // Get messages where either:
            // 1. Owner is recipient and admin is sender
            // 2. Owner is sender and admin is recipient
            // Both cases use the owner's user_id in the user_id field
            return DB::table('messages')
                ->leftJoin('users', 'messages.user_id', '=', 'users.user_id')
                ->select('messages.*', 'users.name as actual_owner_name')
                ->where('messages.user_id', $user->user_id)  // Both message types use owner's user_id
                ->where('messages.name', $adminUser->name)  // Both message types use admin's name
                ->where(function($query) {
                    // Messages sent to owner by admin
                    $query->where('messages.sender_type', 'admin')
                          // Messages sent by owner to admin
                          ->orWhere('messages.sender_type', 'owner');
                })
                ->orderBy('messages.created_at', 'asc')
                ->get();
        }
    }

    /**
     * Mark messages as read for specific admin conversation
     */
    public static function markMessagesAsReadForAdmin($ownerEmail, $adminName)
    {
        // Get the user_id for the owner
        $user = DB::table('users')->where('email', $ownerEmail)->first();
        if (!$user) {
            return 0; // No user found, nothing to update
        }
        
        // Mark both admin messages to owner AND owner messages to admin as read
        return DB::table('messages')
            ->where('user_id', $user->user_id)
            ->where('name', $adminName)
            ->where(function($query) {
                $query->where('sender_type', 'admin')
                      ->orWhere('sender_type', 'owner');
            })
            ->update(['is_read' => true, 'updated_at' => now()]);
    }

    /**
     * Mark client inquiry messages as read
     */
    public static function markMessagesAsReadForClientInquiry($ownerEmail, $clientName)
    {
        // Get the user_id for the owner
        $user = DB::table('users')->where('email', $ownerEmail)->first();
        if (!$user) {
            return 0; // No user found, nothing to update
        }
        
        // Mark client messages to owner as read
        return DB::table('messages')
            ->where('user_id', $user->user_id)
            ->where('name', $clientName)
            ->where('sender_type', 'client')
            ->update(['is_read' => true, 'updated_at' => now()]);
    }

    /**
     * Ensure the messages table exists
     * Note: Table is now created via migration, this is just a safety check
     */
    public static function ensureTableExists()
    {
        if (!Schema::hasTable('messages')) {
            throw new \Exception('messages table does not exist. Please run: php artisan migrate');
        }
    }
}
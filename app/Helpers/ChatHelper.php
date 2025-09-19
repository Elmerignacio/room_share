<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class ChatHelper
{
    /**
     * Get all messages between owner and admin
     */
    public static function getOwnerMessages($ownerEmail)
    {
        return DB::table('messages')
            ->leftJoin('users', 'messages.email', '=', 'users.email')
            ->select('messages.*', 'users.name as actual_owner_name')
            ->where('messages.email', $ownerEmail)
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
        return DB::table('messages')->insert([
            'email' => $ownerEmail, // Owner's email as identifier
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
        return DB::table('messages')->insert([
            'email' => $ownerEmail, // Owner's email as recipient identifier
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
        $query = DB::table('messages')
            ->where('email', $ownerEmail);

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
        return DB::table('messages')
            ->where('email', $ownerEmail)
            ->where('is_read', false)
            ->count();
    }

    /**
     * Get all conversations for admin (from all owners)
     */
    public static function getAdminConversations()
    {
        // Get conversations with message history
        // We need to handle owner messages and client inquiries separately to avoid duplicates
        
        // Get owner conversations (messages where sender_type = 'owner')
        $ownerConversations = DB::table('messages')
            ->leftJoin('users', 'messages.email', '=', 'users.email')
            ->select(
                'messages.email as owner_email',
                'users.name as owner_name',
                DB::raw('MAX(messages.created_at) as last_message_time'),
                DB::raw('COUNT(CASE WHEN messages.is_read = 0 AND messages.sender_type = "owner" THEN 1 END) as unread_count')
            )
            ->where('messages.sender_type', 'owner')
            ->groupBy('messages.email', 'users.name');
        
        // Get client inquiry conversations (messages where sender_type = 'client')
        $clientInquiries = DB::table('messages')
            ->leftJoin('users', 'messages.email', '=', 'users.email')
            ->select(
                'messages.email as owner_email',
                'users.name as owner_name',
                DB::raw('MAX(messages.created_at) as last_message_time'),
                DB::raw('COUNT(CASE WHEN messages.is_read = 0 AND messages.sender_type = "client" THEN 1 END) as unread_count')
            )
            ->where('messages.sender_type', 'client')
            ->groupBy('messages.email', 'users.name');
        
        // Combine both queries using union
        $conversationsWithMessages = $ownerConversations->union($clientInquiries)->get();
        
        // Group by owner_email and owner_name to eliminate duplicates
        $groupedConversations = collect($conversationsWithMessages)->groupBy(function($item) {
            return $item->owner_email . '|' . $item->owner_name;
        })->map(function($group) {
            // For each group, take the latest last_message_time and sum the unread counts
            $latestTime = $group->max('last_message_time');
            $totalUnread = $group->sum('unread_count');
            
            return (object) [
                'owner_email' => $group->first()->owner_email,
                'owner_name' => $group->first()->owner_name,
                'last_message_time' => $latestTime,
                'unread_count' => $totalUnread
            ];
        })->values();
        
        // Sort by last_message_time in descending order
        return $groupedConversations->sortByDesc('last_message_time')->values();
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
        // For owner conversations, we need to get messages where the owner is the recipient
        // Since the new schema doesn't differentiate between sender and recipient clearly,
        // we'll need to make an assumption that admin messages to owners have sender_type = 'admin'
        // and owner messages to admins have sender_type = 'owner'
        return DB::table('messages')
            ->select(
                'name as admin_name',
                DB::raw('MAX(created_at) as last_message_time'),
                DB::raw('COUNT(CASE WHEN is_read = 0 AND sender_type = "admin" THEN 1 END) as unread_count')
            )
            ->where('email', $ownerEmail)
            ->where('sender_type', 'admin') // Only admin messages to owner
            ->groupBy('name')
            ->orderBy('last_message_time', 'desc')
            ->get();
    }

    /**
     * Get all conversations for a specific owner (both admin conversations and client inquiries)
     * This now includes all admin users, even those without existing conversations
     */
    public static function getOwnerAllConversations($ownerEmail)
    {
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
            ->where('email', $ownerEmail)
            ->where('sender_type', 'admin')
            ->groupBy('name');
        
        // Get client inquiry conversations (messages where sender_type = 'client' or 'owner_reply_to_client')
        // Group by client name only to avoid duplication
        $clientInquiries = DB::table('messages')
            ->select(
                'name as admin_name',
                DB::raw('MAX(created_at) as last_message_time'),
                DB::raw('COUNT(CASE WHEN is_read = 0 AND (sender_type = "client" OR sender_type = "owner_reply_to_client") THEN 1 END) as unread_count'),
                DB::raw('"client" as conversation_type'),
                DB::raw('1 as is_client_inquiry'),
                DB::raw('MIN(property_id) as property_id') // Get one property ID for reference
            )
            ->where('email', $ownerEmail)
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
     */
    public static function getAdminUnreadCount()
    {
        return DB::table('messages')
            ->where(function($query) {
                $query->where('sender_type', 'owner')
                      ->orWhere('sender_type', 'owner_reply_to_client');
            })
            ->where('is_read', false)
            ->count();
    }

    /**
     * Get unread messages count for specific owner (from admin and client inquiries)
     */
    public static function getOwnerUnreadCount($ownerEmail)
    {
        return DB::table('messages')
            ->where('email', $ownerEmail)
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
     * Get messages between owner and specific admin or client
     */
    public static function getOwnerMessagesWithAdminOrClient($ownerEmail, $contactName, $isClientInquiry = false)
    {
        if ($isClientInquiry) {
            // Get messages where the owner is the recipient and the contact is a client
            return DB::table('messages')
                ->leftJoin('users', 'messages.email', '=', 'users.email')
                ->select('messages.*', 'users.name as actual_owner_name')
                ->where('messages.email', $ownerEmail)  // Owner's email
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
            // Both cases use the owner's email in the email field
            return DB::table('messages')
                ->leftJoin('users', 'messages.email', '=', 'users.email')
                ->select('messages.*', 'users.name as actual_owner_name')
                ->where('messages.email', $ownerEmail)  // Both message types use owner's email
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
        // Mark both admin messages to owner AND owner messages to admin as read
        return DB::table('messages')
            ->where('email', $ownerEmail)
            ->where('name', $adminName)
            ->where(function($query) {
                $query->where('sender_type', 'admin')
                      ->orWhere('sender_type', 'owner');
            })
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
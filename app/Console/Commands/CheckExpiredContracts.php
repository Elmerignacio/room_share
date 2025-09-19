<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use App\Models\users;
use App\Helpers\NotificationHelper;
use Illuminate\Support\Facades\DB;

class CheckExpiredContracts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-expired-contracts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for expired rental contracts and update their status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired contracts...');
        
        // Get all bookings that might have expired
        $bookings = Booking::where(function ($query) {
                $query->where('status', 'confirmed')
                      ->orWhere('status', 'active');
            })
            ->get();
            
        $count = 0;
        
        foreach ($bookings as $booking) {
            // Check if the contract has expired
            if ($booking->isExpired()) {
                // Update the booking status to 'expired'
                $booking->status = 'expired';
                $booking->save();
                
                // Notify the client via notification
                if ($booking->client) {
                    NotificationHelper::create(
                        $booking->client->email,
                        'contract_expired',
                        'Contract Expired',
                        "Your rental contract for {$booking->property->apartment} has expired.",
                        [
                            'booking_id' => $booking->id,
                            'property_name' => $booking->property->apartment
                        ]
                    );
                }
                
                // Send automatic chat message to client
                $this->sendExpirationChat($booking);
                
                $count++;
            }
        }
        
        $this->info("{$count} contracts have been marked as expired.");
    }
    
    /**
     * Send automatic chat message to client about contract expiration
     */
    private function sendExpirationChat($booking)
    {
        // Get owner details
        $owner = $booking->owner;
        $client = $booking->client;
        $property = $booking->property;
        
        if ($owner && $client && $property) {
            // Create expiration message
            $message = "Hello {$client->name},\n\n" .
                      "This is to inform you that your rental contract for \"{$property->apartment}\" " .
                      "has expired as of today. \n\n" .
                      "If you wish to renew your contract or have any questions, please let me know.\n\n" .
                      "Thank you for being a valued tenant.\n\n" .
                      "Best regards,\n" .
                      "{$owner->name}";
            
            // Insert the chat message
            DB::table('messages')->insert([
                'email' => $owner->email, // Owner's email
                'name' => $client->name,  // Client's name
                'message' => $message,
                'sender_type' => 'owner_reply_to_client',
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
                'property_id' => $booking->property_id
            ]);
        }
    }
}
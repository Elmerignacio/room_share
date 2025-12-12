<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Application;
use App\Models\users;
use App\Helpers\NotificationHelper;
use Illuminate\Support\Facades\DB;

class CheckExpiredApplicationContracts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-expired-application-contracts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for expired application contracts and update their status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired application contracts...');
        
        // Get all applications that might have expired
        $applications = Application::where(function ($query) {
                $query->where('status', 'Active Tenant')
                      ->orWhere('status', 'active');
            })
            ->get();
            
        $expiredCount = 0;
        $partiallyExpiredCount = 0;
        
        foreach ($applications as $application) {
            // Check if the contract has expired
            if ($application->isExpired()) {
                // Update the application status to 'expired'
                $application->status = 'expired';
                $application->save();
                
                // Notify the client via notification
                if ($application->user) {
                    NotificationHelper::create(
                        $application->user->user_id,
                        'application_contract_expired',
                        'Application Contract Expired',
                        "Your rental contract for application #{$application->application_id} has expired.",
                        [
                            'application_id' => $application->application_id,
                            'property_name' => $application->property->apartment ?? 'N/A'
                        ]
                    );
                }
                
                // Send automatic chat message to client
                $this->sendExpirationChat($application);
                
                $expiredCount++;
            }
            // Check if the contract is partially expired (within 30 days)
            elseif ($application->isPartiallyExpired()) {
                // Notify the client about partial expiration
                if ($application->user) {
                    NotificationHelper::create(
                        $application->user->user_id,
                        'application_contract_partial_expiration',
                        'Contract Nearing Expiration',
                        "Your rental contract for application #{$application->application_id} will expire in less than 30 days.",
                        [
                            'application_id' => $application->application_id,
                            'property_name' => $application->property->apartment ?? 'N/A'
                        ]
                    );
                }
                
                $partiallyExpiredCount++;
            }
        }
        
        $this->info("{$expiredCount} application contracts have been marked as expired.");
        $this->info("{$partiallyExpiredCount} application contracts are partially expired (within 30 days).");
    }
    
    /**
     * Send automatic chat message to client about contract expiration
     */
    private function sendExpirationChat($application)
    {
        // Get owner details
        $owner = $application->property->user ?? null;
        $client = $application->user ?? null;
        $property = $application->property ?? null;
        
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
                'user_id' => $owner->user_id, // Owner's user_id
                'name' => $client->name,  // Client's name
                'email' => $client->email, // Client's email
                'message' => $message,
                'sender_type' => 'owner_reply_to_client',
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
                'property_id' => $application->property_id
            ]);
        }
    }
}
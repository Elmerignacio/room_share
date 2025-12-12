<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Application extends Model
{
    protected $primaryKey = 'application_id';
    
    protected $fillable = [
        'user_id',
        'property_id',
        'income_document_type',
        'move_in_date',
        'message_to_landlord',
        'number_of_occupants',
        'contract_duration',
        'valid_id_path',
        'income_document_path',
        'status',
        'payment_status'
    ];
    
    protected $casts = [
        'move_in_date' => 'date',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
    
    public function property()
    {
        return $this->belongsTo(addproperties::class, 'property_id', 'property_id');
    }
    
    /**
     * Calculate the end date of the application contract
     *
     * @return \Carbon\Carbon
     */
    public function getEndDateAttribute()
    {
        if (!$this->move_in_date || !$this->contract_duration) {
            return null;
        }
        
        // Fix: Include the move-in date as the first month by adding (contract_duration - 1) months
        return $this->move_in_date->copy()->addMonths($this->contract_duration - 1);
    }
    
    /**
     * Check if the application contract has expired
     *
     * @return bool
     */
    public function isExpired()
    {
        $endDate = $this->getEndDateAttribute();
        
        return $endDate && $endDate->isPast() && 
               in_array($this->status, ['Active Tenant', 'active']);
    }
    
    /**
     * Check if the application contract is partially expired (within 30 days of expiration)
     *
     * @return bool
     */
    public function isPartiallyExpired()
    {
        $endDate = $this->getEndDateAttribute();
        
        if (!$endDate || !in_array($this->status, ['Active Tenant', 'active'])) {
            return false;
        }
        
        $currentDate = Carbon::now();
        $daysUntilExpiration = $currentDate->diffInDays($endDate, false);
        
        // Partially expired if within 30 days of expiration but not yet expired
        return $daysUntilExpiration <= 30 && $daysUntilExpiration > 0;
    }
}
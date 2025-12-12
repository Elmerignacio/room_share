<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Helpers\NotificationHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ForLandlordReviewVisitRequestCountTest extends TestCase
{
    /** @test */
    public function it_can_get_for_landlord_review_visit_request_count()
    {
        // Mock the database query to avoid schema issues
        DB::shouldReceive('table')
            ->with('visit_requests')
            ->andReturnSelf();
            
        DB::shouldReceive('join')
            ->with('addproperties', 'visit_requests.property_id', '=', 'addproperties.property_id')
            ->andReturnSelf();
            
        DB::shouldReceive('where')
            ->with('addproperties.user_id', 1)
            ->andReturnSelf();
            
        DB::shouldReceive('where')
            ->with('visit_requests.status', 'for landlord review')
            ->andReturnSelf();
            
        DB::shouldReceive('count')
            ->andReturn(3);
        
        // Test the method
        $count = NotificationHelper::getForLandlordReviewVisitRequestCount(1);

        // Assert that we have 3 "For Landlord Review" visit requests
        $this->assertEquals(3, $count);
    }

    /** @test */
    public function it_returns_zero_when_no_for_landlord_review_visit_requests_exist()
    {
        // Mock the database query to avoid schema issues
        DB::shouldReceive('table')
            ->with('visit_requests')
            ->andReturnSelf();
            
        DB::shouldReceive('join')
            ->with('addproperties', 'visit_requests.property_id', '=', 'addproperties.property_id')
            ->andReturnSelf();
            
        DB::shouldReceive('where')
            ->with('addproperties.user_id', 1)
            ->andReturnSelf();
            
        DB::shouldReceive('where')
            ->with('visit_requests.status', 'for landlord review')
            ->andReturnSelf();
            
        DB::shouldReceive('count')
            ->andReturn(0);
        
        // Test the method
        $count = NotificationHelper::getForLandlordReviewVisitRequestCount(1);

        // Assert that we have 0 "For Landlord Review" visit requests
        $this->assertEquals(0, $count);
    }
}
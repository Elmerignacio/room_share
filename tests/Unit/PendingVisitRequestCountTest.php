<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Helpers\NotificationHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PendingVisitRequestCountTest extends TestCase
{
    /** @test */
    public function it_can_get_pending_visit_request_count()
    {
        // Mock the database query to avoid schema issues
        DB::shouldReceive('table')
            ->with('visit_requests')
            ->andReturnSelf();
            
        DB::shouldReceive('where')
            ->with('status', 'pending')
            ->andReturnSelf();
            
        DB::shouldReceive('count')
            ->andReturn(2);
        
        // Test the method
        $count = NotificationHelper::getPendingVisitRequestCount();

        // Assert that we have 2 pending visit requests
        $this->assertEquals(2, $count);
    }

    /** @test */
    public function it_returns_zero_when_no_pending_visit_requests_exist()
    {
        // Mock the database query to avoid schema issues
        DB::shouldReceive('table')
            ->with('visit_requests')
            ->andReturnSelf();
            
        DB::shouldReceive('where')
            ->with('status', 'pending')
            ->andReturnSelf();
            
        DB::shouldReceive('count')
            ->andReturn(0);
        
        // Test the method
        $count = NotificationHelper::getPendingVisitRequestCount();

        // Assert that we have 0 pending visit requests
        $this->assertEquals(0, $count);
    }
}
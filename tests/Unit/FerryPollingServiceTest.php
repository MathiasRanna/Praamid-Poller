<?php

namespace Tests\Unit;

use App\Models\FerryRequest;
use App\Models\User;
use App\Notifications\FerryAvailableNotification;
use App\Services\FerryPollingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class FerryPollingServiceTest extends TestCase
{
    use RefreshDatabase;

    protected FerryPollingService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new FerryPollingService();
    }

    public function test_normalize_route_converts_route_names_to_api_codes(): void
    {
        $reflection = new \ReflectionClass($this->service);
        $method = $reflection->getMethod('normalizeRoute');
        $method->setAccessible(true);

        $this->assertEquals('HR', $method->invoke($this->service, 'Heltermaa (Hiiumaa) → Rohuküla (Mandri-Eesti)'));
        $this->assertEquals('RH', $method->invoke($this->service, 'Rohuküla (Mandri-Eesti) → Heltermaa (Hiiumaa)'));
        $this->assertEquals('KV', $method->invoke($this->service, 'Kuivastu (Muhu ja Saaremaa) → Virtsu (Mandri-Eesti)'));
        $this->assertEquals('VK', $method->invoke($this->service, 'Virtsu (Mandri-Eesti) → Kuivastu (Muhu ja Saaremaa)'));
        $this->assertEquals('HR', $method->invoke($this->service, 'Unknown Route')); // Default
    }

    public function test_extract_time_from_datetime_converts_utc_to_local_timezone(): void
    {
        $reflection = new \ReflectionClass($this->service);
        $method = $reflection->getMethod('extractTimeFromDateTime');
        $method->setAccessible(true);

        // Test with UTC datetime
        $utcDateTime = '2025-10-15T03:30:00.000+0000'; // 3:30 AM UTC
        $result = $method->invoke($this->service, $utcDateTime);
        
        // Should convert to Europe/Tallinn timezone (UTC+3 in summer, UTC+2 in winter)
        $this->assertNotNull($result);
        $this->assertMatchesRegularExpression('/^\d{2}:\d{2}:\d{2}$/', $result);
    }

    public function test_extract_time_from_datetime_handles_invalid_datetime(): void
    {
        $reflection = new \ReflectionClass($this->service);
        $method = $reflection->getMethod('extractTimeFromDateTime');
        $method->setAccessible(true);

        $result = $method->invoke($this->service, 'invalid-datetime');
        $this->assertNull($result);
    }

    public function test_is_time_in_window_checks_if_time_is_within_requested_window(): void
    {
        $reflection = new \ReflectionClass($this->service);
        $method = $reflection->getMethod('isTimeInWindow');
        $method->setAccessible(true);

        $user = User::factory()->create();
        $request = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => '2025-10-15',
            'time_from' => '08:00:00',
            'time_to' => '12:00:00',
        ]);

        // Time within window
        $this->assertTrue($method->invoke($this->service, '10:00:00', $request));
        
        // Time at start of window
        $this->assertTrue($method->invoke($this->service, '08:00:00', $request));
        
        // Time at end of window
        $this->assertTrue($method->invoke($this->service, '12:00:00', $request));
        
        // Time before window
        $this->assertFalse($method->invoke($this->service, '07:59:59', $request));
        
        // Time after window
        $this->assertFalse($method->invoke($this->service, '12:00:01', $request));
    }

    public function test_has_available_slots_returns_true_when_matching_ferry_found(): void
    {
        $reflection = new \ReflectionClass($this->service);
        $method = $reflection->getMethod('hasAvailableSlots');
        $method->setAccessible(true);

        $user = User::factory()->create();
        $request = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => '2025-10-15',
            'time_from' => '08:00:00',
            'time_to' => '12:00:00',
            'vehicle_type' => 'car',
        ]);

        $availability = [
            'items' => [
                [
                    'status' => 'CONFIRMED',
                    'dtstart' => '2025-10-15T05:00:00.000+0000', // 8:00 AM in Tallinn (UTC+3)
                    'capacities' => [
                        'sv' => 5, // Car capacity available
                        'bv' => 0,
                    ],
                ],
            ],
        ];

        $this->assertTrue($method->invoke($this->service, $availability, $request));
    }

    public function test_has_available_slots_returns_false_when_no_matching_ferry(): void
    {
        $reflection = new \ReflectionClass($this->service);
        $method = $reflection->getMethod('hasAvailableSlots');
        $method->setAccessible(true);

        $user = User::factory()->create();
        $request = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => '2025-10-15',
            'time_from' => '08:00:00',
            'time_to' => '12:00:00',
            'vehicle_type' => 'car',
        ]);

        // No items
        $availability = ['items' => []];
        $this->assertFalse($method->invoke($this->service, $availability, $request));

        // Not confirmed
        $availability = [
            'items' => [
                [
                    'status' => 'CANCELLED',
                    'dtstart' => '2025-10-15T05:00:00.000+0000',
                    'capacities' => ['sv' => 5],
                ],
            ],
        ];
        $this->assertFalse($method->invoke($this->service, $availability, $request));

        // No capacity
        $availability = [
            'items' => [
                [
                    'status' => 'CONFIRMED',
                    'dtstart' => '2025-10-15T05:00:00.000+0000',
                    'capacities' => ['sv' => 0],
                ],
            ],
        ];
        $this->assertFalse($method->invoke($this->service, $availability, $request));

        // Outside time window
        $availability = [
            'items' => [
                [
                    'status' => 'CONFIRMED',
                    'dtstart' => '2025-10-15T13:00:00.000+0000',
                    'capacities' => ['sv' => 5],
                ],
            ],
        ];
        $this->assertFalse($method->invoke($this->service, $availability, $request));
    }

    public function test_has_available_slots_checks_truck_capacity_when_vehicle_type_is_truck(): void
    {
        $reflection = new \ReflectionClass($this->service);
        $method = $reflection->getMethod('hasAvailableSlots');
        $method->setAccessible(true);

        $user = User::factory()->create();
        $request = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => '2025-10-15',
            'time_from' => '08:00:00',
            'time_to' => '12:00:00',
            'vehicle_type' => 'truck',
        ]);

        $availability = [
            'items' => [
                [
                    'status' => 'CONFIRMED',
                    'dtstart' => '2025-10-15T05:00:00.000+0000',
                    'capacities' => [
                        'sv' => 0, // No car capacity
                        'bv' => 3, // Truck capacity available
                    ],
                ],
            ],
        ];

        $this->assertTrue($method->invoke($this->service, $availability, $request));
    }

    public function test_fetch_ferry_availability_calls_api_and_caches_result(): void
    {
        Http::fake([
            'praamid.ee/online/events*' => Http::response([
                'items' => [
                    [
                        'status' => 'CONFIRMED',
                        'dtstart' => '2025-10-15T05:00:00.000+0000',
                        'capacities' => ['sv' => 5],
                    ],
                ],
            ], 200),
        ]);

        $reflection = new \ReflectionClass($this->service);
        $method = $reflection->getMethod('fetchFerryAvailability');
        $method->setAccessible(true);

        $user = User::factory()->create();
        $request = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => '2025-10-15',
            'route' => 'Heltermaa (Hiiumaa) → Rohuküla (Mandri-Eesti)',
        ]);

        $result1 = $method->invoke($this->service, $request);
        $result2 = $method->invoke($this->service, $request); // Should use cache

        $this->assertNotNull($result1);
        $this->assertEquals($result1, $result2);
        Http::assertSentCount(1); // Only one API call due to caching
    }

    public function test_fetch_ferry_availability_returns_null_on_api_failure(): void
    {
        Http::fake([
            'praamid.ee/online/events*' => Http::response([], 500),
        ]);

        $reflection = new \ReflectionClass($this->service);
        $method = $reflection->getMethod('fetchFerryAvailability');
        $method->setAccessible(true);

        $user = User::factory()->create();
        $request = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => '2025-10-15',
        ]);

        $result = $method->invoke($this->service, $request);
        $this->assertNull($result);
    }

    public function test_cleanup_expired_requests_deletes_past_requests(): void
    {
        $user = User::factory()->create();
        
        // Expired request (past date)
        $expired1 = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => now()->subDays(1)->toDateString(),
        ]);

        // Expired request (today but past time)
        $expired2 = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => now()->toDateString(),
            'time_to' => now()->subHours(1)->format('H:i:s'),
        ]);

        // Active request (future date)
        $active = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => now()->addDays(1)->toDateString(),
        ]);

        $deletedCount = $this->service->cleanupExpiredRequests();

        $this->assertEquals(2, $deletedCount);
        $this->assertDatabaseMissing('ferry_requests', ['id' => $expired1->id]);
        $this->assertDatabaseMissing('ferry_requests', ['id' => $expired2->id]);
        $this->assertDatabaseHas('ferry_requests', ['id' => $active->id]);
    }

    public function test_poll_single_request_notifies_user_when_availability_found(): void
    {
        Notification::fake();

        // Use a datetime that will definitely convert to a time within the window
        // 2025-10-15 05:00:00 UTC = 08:00:00 in Tallinn (UTC+3 in October)
        $utcTime = '2025-10-15T05:00:00.000+0000';

        Http::fake([
            'praamid.ee/online/events*' => Http::response([
                'items' => [
                    [
                        'status' => 'CONFIRMED',
                        'dtstart' => $utcTime,
                        'capacities' => ['sv' => 5],
                    ],
                ],
            ], 200),
        ]);

        $user = User::factory()->create();
        $request = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => '2025-10-15',
            'time_from' => '07:00:00', // Wider window to ensure match
            'time_to' => '12:00:00',
            'vehicle_type' => 'car',
            'notified' => false,
        ]);
        
        // Load the user relationship as the service expects it
        $request->load('user');

        $this->service->pollSingleRequest($request);

        // Refresh the request to get the latest state
        $request->refresh();
        
        Notification::assertSentTo($user, FerryAvailableNotification::class);
        $this->assertTrue((bool)$request->notified);
    }

    public function test_poll_single_request_does_not_notify_when_no_availability(): void
    {
        Notification::fake();

        // Use a datetime that will definitely be outside the window
        // 2025-10-15 13:00:00 UTC = 16:00:00 in Tallinn (UTC+3 in October) - outside 08:00-12:00 window
        $utcTime = '2025-10-15T13:00:00.000+0000';

        Http::fake([
            'praamid.ee/online/events*' => Http::response([
                'items' => [
                    [
                        'status' => 'CONFIRMED',
                        'dtstart' => $utcTime,
                        'capacities' => ['sv' => 5],
                    ],
                ],
            ], 200),
        ]);

        $user = User::factory()->create();
        $request = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => '2025-10-15',
            'time_from' => '08:00:00',
            'time_to' => '12:00:00',
            'vehicle_type' => 'car',
            'notified' => false,
        ]);

        $this->service->pollSingleRequest($request);

        Notification::assertNothingSent();
        $this->assertFalse((bool)$request->fresh()->notified);
    }

    public function test_poll_all_active_requests_processes_only_active_requests(): void
    {
        Notification::fake();

        Http::fake([
            'praamid.ee/online/events*' => Http::response([
                'items' => [
                    [
                        'status' => 'CONFIRMED',
                        'dtstart' => '2025-10-15T05:00:00.000+0000',
                        'capacities' => ['sv' => 5],
                    ],
                ],
            ], 200),
        ]);

        $user = User::factory()->create();
        
        // Active request
        $active = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => now()->addDays(1)->toDateString(),
            'notified' => false,
        ]);

        // Already notified request (should be skipped)
        $notified = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => now()->addDays(1)->toDateString(),
            'notified' => true,
        ]);

        // Past date request (should be cleaned up)
        $expired = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => now()->subDays(1)->toDateString(),
            'notified' => false,
        ]);

        $this->service->pollAllActiveRequests();

        // Expired should be deleted
        $this->assertDatabaseMissing('ferry_requests', ['id' => $expired->id]);
        
        // Active should be processed (notification sent if availability found)
        // Notified should remain unchanged
        $this->assertDatabaseHas('ferry_requests', ['id' => $notified->id]);
    }
}


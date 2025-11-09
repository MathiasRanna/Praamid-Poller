<?php

namespace Tests\Unit;

use App\Models\FerryRequest;
use App\Models\User;
use App\Notifications\FerryAvailableNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class FerryAvailableNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_notification_can_be_sent_via_mail(): void
    {
        $user = User::factory()->create();
        $ferryRequest = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'locale' => 'en',
        ]);

        $availability = [
            'items' => [
                [
                    'status' => 'CONFIRMED',
                    'dtstart' => '2025-10-15T05:00:00.000+0000',
                    'dtend' => '2025-10-15T06:00:00.000+0000',
                    'capacities' => ['sv' => 5],
                    'ship' => ['code' => 'TI'],
                ],
            ],
        ];

        $notification = new FerryAvailableNotification($ferryRequest, $availability);

        $this->assertEquals(['mail'], $notification->via($user));
    }

    public function test_notification_gets_available_schedules_for_car(): void
    {
        $user = User::factory()->create();
        $ferryRequest = FerryRequest::factory()->create([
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
                    'dtstart' => '2025-10-15T05:00:00.000+0000',
                    'dtend' => '2025-10-15T06:00:00.000+0000',
                    'capacities' => ['sv' => 5, 'bv' => 0],
                    'ship' => ['code' => 'TI'],
                ],
            ],
        ];

        $notification = new FerryAvailableNotification($ferryRequest, $availability);
        
        $reflection = new \ReflectionClass($notification);
        $method = $reflection->getMethod('getAvailableSchedules');
        $method->setAccessible(true);
        
        $schedules = $method->invoke($notification);

        $this->assertCount(1, $schedules);
        $this->assertEquals(5, $schedules[0]['available_slots']);
        $this->assertNotNull($schedules[0]['departure_time']);
    }

    public function test_notification_gets_available_schedules_for_truck(): void
    {
        $user = User::factory()->create();
        $ferryRequest = FerryRequest::factory()->create([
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
                    'dtend' => '2025-10-15T06:00:00.000+0000',
                    'capacities' => ['sv' => 0, 'bv' => 3],
                    'ship' => ['code' => 'LE'],
                ],
            ],
        ];

        $notification = new FerryAvailableNotification($ferryRequest, $availability);
        
        $reflection = new \ReflectionClass($notification);
        $method = $reflection->getMethod('getAvailableSchedules');
        $method->setAccessible(true);
        
        $schedules = $method->invoke($notification);

        $this->assertCount(1, $schedules);
        $this->assertEquals(3, $schedules[0]['available_slots']);
    }

    public function test_notification_maps_ship_codes_to_names(): void
    {
        $user = User::factory()->create();
        $ferryRequest = FerryRequest::factory()->create([
            'user_id' => $user->id,
        ]);

        $notification = new FerryAvailableNotification($ferryRequest, ['items' => []]);
        
        $reflection = new \ReflectionClass($notification);
        $method = $reflection->getMethod('mapShipCodeToName');
        $method->setAccessible(true);

        $this->assertEquals('Tiiu', $method->invoke($notification, 'TI'));
        $this->assertEquals('Leigri', $method->invoke($notification, 'LE'));
        $this->assertEquals('Piret', $method->invoke($notification, 'PI'));
        $this->assertEquals('Tõll', $method->invoke($notification, 'TO'));
        $this->assertEquals('Regula', $method->invoke($notification, 'RA'));
        $this->assertEquals('Unknown', $method->invoke($notification, null));
        $this->assertEquals('UNKNOWN', $method->invoke($notification, 'UNKNOWN'));
    }

    public function test_notification_builds_booking_url(): void
    {
        $user = User::factory()->create();
        $ferryRequest = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'route' => 'Heltermaa (Hiiumaa) → Rohuküla (Mandri-Eesti)',
        ]);

        $notification = new FerryAvailableNotification($ferryRequest, ['items' => []]);
        
        $reflection = new \ReflectionClass($notification);
        $method = $reflection->getMethod('getBookingUrl');
        $method->setAccessible(true);
        
        $url = $method->invoke($notification);

        $this->assertStringContainsString('praamid.ee/portal/ticket/departure', $url);
        $this->assertStringContainsString('direction=HR', $url);
    }

    public function test_notification_builds_keep_tracking_url(): void
    {
        $user = User::factory()->create();
        $ferryRequest = FerryRequest::factory()->create([
            'user_id' => $user->id,
        ]);

        $notification = new FerryAvailableNotification($ferryRequest, ['items' => []]);
        
        $reflection = new \ReflectionClass($notification);
        $method = $reflection->getMethod('getKeepTrackingUrl');
        $method->setAccessible(true);
        
        $url = $method->invoke($notification);

        $this->assertStringContainsString('ferry-requests', $url);
        $this->assertStringContainsString($ferryRequest->id, $url);
    }

    public function test_notification_filters_schedules_by_time_window(): void
    {
        $user = User::factory()->create();
        $ferryRequest = FerryRequest::factory()->create([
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
                    'dtstart' => '2025-10-15T05:00:00.000+0000', // 8:00 AM - within window
                    'dtend' => '2025-10-15T06:00:00.000+0000',
                    'capacities' => ['sv' => 5],
                    'ship' => ['code' => 'TI'],
                ],
                [
                    'status' => 'CONFIRMED',
                    'dtstart' => '2025-10-15T13:00:00.000+0000', // 4:00 PM - outside window
                    'dtend' => '2025-10-15T14:00:00.000+0000',
                    'capacities' => ['sv' => 3],
                    'ship' => ['code' => 'LE'],
                ],
            ],
        ];

        $notification = new FerryAvailableNotification($ferryRequest, $availability);
        
        $reflection = new \ReflectionClass($notification);
        $method = $reflection->getMethod('getAvailableSchedules');
        $method->setAccessible(true);
        
        $schedules = $method->invoke($notification);

        $this->assertCount(1, $schedules);
        $this->assertEquals('Tiiu', $schedules[0]['ferry_name'] ?? null);
    }
}


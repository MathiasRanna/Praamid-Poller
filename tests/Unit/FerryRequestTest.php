<?php

namespace Tests\Unit;

use App\Models\FerryRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FerryRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_ferry_request_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $ferryRequest = FerryRequest::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->assertInstanceOf(User::class, $ferryRequest->user);
        $this->assertEquals($user->id, $ferryRequest->user->id);
    }

    public function test_ferry_request_has_fillable_attributes(): void
    {
        $user = User::factory()->create();
        
        $data = [
            'user_id' => $user->id,
            'ferry_date' => '2025-10-15',
            'route' => 'Heltermaa (Hiiumaa) → Rohuküla (Mandri-Eesti)',
            'time_from' => '08:00:00',
            'time_to' => '12:00:00',
            'vehicle_type' => 'car',
            'locale' => 'en',
            'notified' => false,
        ];

        $ferryRequest = FerryRequest::create($data);

        $this->assertEquals($data['user_id'], $ferryRequest->user_id);
        $this->assertEquals($data['ferry_date'], $ferryRequest->ferry_date);
        $this->assertEquals($data['route'], $ferryRequest->route);
        $this->assertEquals($data['time_from'], $ferryRequest->time_from);
        $this->assertEquals($data['time_to'], $ferryRequest->time_to);
        $this->assertEquals($data['vehicle_type'], $ferryRequest->vehicle_type);
        $this->assertEquals($data['locale'], $ferryRequest->locale);
        $this->assertEquals($data['notified'], $ferryRequest->notified);
    }

    public function test_ferry_request_factory_creates_valid_instance(): void
    {
        $ferryRequest = FerryRequest::factory()->create();

        $this->assertInstanceOf(FerryRequest::class, $ferryRequest);
        $this->assertNotNull($ferryRequest->user_id);
        $this->assertNotNull($ferryRequest->ferry_date);
        $this->assertNotNull($ferryRequest->route);
        $this->assertNotNull($ferryRequest->time_from);
        $this->assertNotNull($ferryRequest->time_to);
        $this->assertContains($ferryRequest->vehicle_type, ['car', 'truck']);
        $this->assertContains($ferryRequest->locale, ['en', 'et']);
        $this->assertIsBool($ferryRequest->notified);
    }
}


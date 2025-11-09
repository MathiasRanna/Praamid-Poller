<?php

namespace Tests\Feature;

use App\Models\FerryRequest;
use App\Models\User;
use App\Services\FerryPollingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FerryRequestControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_ferry_request(): void
    {
        $user = User::factory()->create();
        
        Http::fake([
            'praamid.ee/online/events*' => Http::response(['items' => []], 200),
        ]);

        $response = $this->actingAs($user)->post(route('ferry-requests.store'), [
            'ferry_date' => now()->addDays(1)->format('Y-m-d'),
            'route' => 'Heltermaa (Hiiumaa) → Rohuküla (Mandri-Eesti)',
            'time_from' => '08:00',
            'time_to' => '12:00',
            'vehicle_type' => 'car',
            'locale' => 'en',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        
        $this->assertDatabaseHas('ferry_requests', [
            'user_id' => $user->id,
            'route' => 'Heltermaa (Hiiumaa) → Rohuküla (Mandri-Eesti)',
            'vehicle_type' => 'car',
            'locale' => 'en',
            'notified' => false,
        ]);
    }

    public function test_ferry_request_creation_validates_required_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('ferry-requests.store'), []);

        $response->assertSessionHasErrors([
            'ferry_date',
            'route',
            'time_from',
            'time_to',
            'vehicle_type',
            'locale',
        ]);
    }

    public function test_ferry_request_creation_validates_ferry_date_must_be_today_or_later(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('ferry-requests.store'), [
            'ferry_date' => now()->subDays(1)->format('Y-m-d'),
            'route' => 'Heltermaa (Hiiumaa) → Rohuküla (Mandri-Eesti)',
            'time_from' => '08:00',
            'time_to' => '12:00',
            'vehicle_type' => 'car',
            'locale' => 'en',
        ]);

        $response->assertSessionHasErrors(['ferry_date']);
    }

    public function test_ferry_request_creation_validates_time_to_must_be_after_time_from(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('ferry-requests.store'), [
            'ferry_date' => now()->addDays(1)->format('Y-m-d'),
            'route' => 'Heltermaa (Hiiumaa) → Rohuküla (Mandri-Eesti)',
            'time_from' => '12:00',
            'time_to' => '08:00',
            'vehicle_type' => 'car',
            'locale' => 'en',
        ]);

        $response->assertSessionHasErrors(['time_to']);
    }

    public function test_ferry_request_creation_validates_vehicle_type(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('ferry-requests.store'), [
            'ferry_date' => now()->addDays(1)->format('Y-m-d'),
            'route' => 'Heltermaa (Hiiumaa) → Rohuküla (Mandri-Eesti)',
            'time_from' => '08:00',
            'time_to' => '12:00',
            'vehicle_type' => 'invalid',
            'locale' => 'en',
        ]);

        $response->assertSessionHasErrors(['vehicle_type']);
    }

    public function test_ferry_request_creation_validates_locale(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('ferry-requests.store'), [
            'ferry_date' => now()->addDays(1)->format('Y-m-d'),
            'route' => 'Heltermaa (Hiiumaa) → Rohuküla (Mandri-Eesti)',
            'time_from' => '08:00',
            'time_to' => '12:00',
            'vehicle_type' => 'car',
            'locale' => 'invalid',
        ]);

        $response->assertSessionHasErrors(['locale']);
    }

    public function test_ferry_request_creation_triggers_immediate_poll(): void
    {
        $user = User::factory()->create();
        
        Http::fake([
            'praamid.ee/online/events*' => Http::response(['items' => []], 200),
        ]);

        $this->actingAs($user)->post(route('ferry-requests.store'), [
            'ferry_date' => now()->addDays(1)->format('Y-m-d'),
            'route' => 'Heltermaa (Hiiumaa) → Rohuküla (Mandri-Eesti)',
            'time_from' => '08:00',
            'time_to' => '12:00',
            'vehicle_type' => 'car',
            'locale' => 'en',
        ]);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'praamid.ee/online/events');
        });
    }

    public function test_user_can_delete_own_ferry_request(): void
    {
        $user = User::factory()->create();
        $ferryRequest = FerryRequest::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->delete(route('ferry-requests.destroy', $ferryRequest));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('ferry_requests', ['id' => $ferryRequest->id]);
    }

    public function test_user_cannot_delete_other_users_ferry_request(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $ferryRequest = FerryRequest::factory()->create([
            'user_id' => $user2->id,
        ]);

        $response = $this->actingAs($user1)->delete(route('ferry-requests.destroy', $ferryRequest));

        $response->assertStatus(403);
        $this->assertDatabaseHas('ferry_requests', ['id' => $ferryRequest->id]);
    }

    public function test_keep_tracking_resets_notified_flag(): void
    {
        $user = User::factory()->create();
        $ferryRequest = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'notified' => true,
        ]);

        $url = route('ferry-requests.keep-tracking', $ferryRequest);
        $signedUrl = \Illuminate\Support\Facades\URL::signedRoute('ferry-requests.keep-tracking', ['ferryRequest' => $ferryRequest->id]);

        $response = $this->get($signedUrl);

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->component('KeepTrackingConfirmation'));
        $this->assertFalse((bool)$ferryRequest->fresh()->notified);
    }

    public function test_keep_tracking_requires_signed_url(): void
    {
        $ferryRequest = FerryRequest::factory()->create([
            'notified' => true,
        ]);

        // Try to access without signed URL
        $response = $this->get(route('ferry-requests.keep-tracking', $ferryRequest));

        $response->assertStatus(403);
    }

    public function test_unauthenticated_user_cannot_create_ferry_request(): void
    {
        $response = $this->post(route('ferry-requests.store'), [
            'ferry_date' => now()->addDays(1)->format('Y-m-d'),
            'route' => 'Heltermaa (Hiiumaa) → Rohuküla (Mandri-Eesti)',
            'time_from' => '08:00',
            'time_to' => '12:00',
            'vehicle_type' => 'car',
            'locale' => 'en',
        ]);

        $response->assertRedirect(route('login'));
    }
}


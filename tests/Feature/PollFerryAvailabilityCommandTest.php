<?php

namespace Tests\Feature;

use App\Models\FerryRequest;
use App\Models\User;
use App\Services\FerryPollingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PollFerryAvailabilityCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_polls_all_active_requests(): void
    {
        Http::fake([
            'praamid.ee/online/events*' => Http::response(['items' => []], 200),
        ]);

        $user = User::factory()->create();
        
        // Create requests with different routes/dates to avoid caching
        FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => now()->addDays(1)->toDateString(),
            'route' => 'Heltermaa (Hiiumaa) → Rohuküla (Mandri-Eesti)',
            'notified' => false,
        ]);
        
        FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => now()->addDays(2)->toDateString(),
            'route' => 'Rohuküla (Mandri-Eesti) → Heltermaa (Hiiumaa)',
            'notified' => false,
        ]);
        
        FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => now()->addDays(3)->toDateString(),
            'route' => 'Kuivastu (Muhu ja Saaremaa) → Virtsu (Mandri-Eesti)',
            'notified' => false,
        ]);

        $exitCode = Artisan::call('ferry:poll');

        $this->assertEquals(0, $exitCode);
        // Each request should trigger an API call (different route+date combinations)
        Http::assertSentCount(3);
    }

    public function test_command_cleans_up_expired_requests(): void
    {
        $user = User::factory()->create();
        
        $expired = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => now()->subDays(1)->toDateString(),
        ]);

        $active = FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => now()->addDays(1)->toDateString(),
        ]);

        Artisan::call('ferry:poll');

        $this->assertDatabaseMissing('ferry_requests', ['id' => $expired->id]);
        $this->assertDatabaseHas('ferry_requests', ['id' => $active->id]);
    }

    public function test_command_handles_api_errors_gracefully(): void
    {
        Http::fake([
            'praamid.ee/online/events*' => Http::response([], 500),
        ]);

        $user = User::factory()->create();
        
        FerryRequest::factory()->create([
            'user_id' => $user->id,
            'ferry_date' => now()->addDays(1)->toDateString(),
        ]);

        $exitCode = Artisan::call('ferry:poll');

        // Command should complete without throwing
        $this->assertEquals(0, $exitCode);
    }

    public function test_command_outputs_success_message(): void
    {
        Http::fake([
            'praamid.ee/online/events*' => Http::response(['items' => []], 200),
        ]);

        Artisan::call('ferry:poll');

        $output = Artisan::output();
        $this->assertStringContainsString('Starting ferry availability polling', $output);
        $this->assertStringContainsString('Ferry polling completed', $output);
    }
}


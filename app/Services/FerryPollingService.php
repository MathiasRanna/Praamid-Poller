<?php

namespace App\Services;

use App\Models\FerryRequest;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FerryPollingService
{
    protected $apiBaseUrl = 'https://www.praamid.ee/online/events';
    
    // In-memory per-run cache for day+route availability responses
    protected $availabilityCache = [];
    
    public function pollAllActiveRequests()
    {
        // First, clean up expired requests
        $this->cleanupExpiredRequests();

        $activeRequests = FerryRequest::where('notified', false)
            ->where('ferry_date', '>=', now()->toDateString())
            ->with('user')
            ->get();

        Log::info("Polling {$activeRequests->count()} active ferry requests");

        foreach ($activeRequests as $request) {
            $this->pollSingleRequest($request);
        }
    }

    public function cleanupExpiredRequests()
    {
        $now = now();
        
        // Find requests where the end date/time has passed
        $expiredRequests = FerryRequest::where(function ($query) use ($now) {
            $query->where('ferry_date', '<', $now->toDateString())
                ->orWhere(function ($subQuery) use ($now) {
                    $subQuery->where('ferry_date', '=', $now->toDateString())
                        ->where('time_to', '<', $now->format('H:i:s'));
                });
        })->get();

        if ($expiredRequests->count() > 0) {
            Log::info("Cleaning up {$expiredRequests->count()} expired ferry requests");
            
            foreach ($expiredRequests as $request) {
                Log::info("Deleting expired request ID {$request->id} for user {$request->user_id} (date: {$request->ferry_date}, time_to: {$request->time_to})");
                $request->delete();
            }
        }

        return $expiredRequests->count();
    }


    public function pollSingleRequest(FerryRequest $request)
    {
        try {
            Log::info("Polling request {$request->id} - {$request->route}");

            $availability = $this->fetchFerryAvailability($request);

            Log::info("Fetched availability for request: ". json_encode($availability));

            
            if ($availability && $this->hasAvailableSlots($availability, $request)) {
                // Log the exact snapshot used for the decision to notify
                Log::info('Availability matched — notifying user', [
                    'request_id' => $request->id,
                    'user_email' => optional($request->user)->email,
                    'route' => $request->route,
                    'ferry_date' => $request->ferry_date,
                    'vehicle_type' => $request->vehicle_type,
                    'window' => [$request->time_from, $request->time_to],
                    'api_response' => $availability, // full parsed API response snapshot
                ]);

                $this->notifyUser($request, $availability);
                $request->update(['notified' => true]);
                
                Log::info("User {$request->user->email} notified for route {$request->route}");
            }

        } catch (\Exception $e) {
            Log::error("Error polling ferry request {$request->id}: " . $e->getMessage());
        }
    }


    protected function fetchFerryAvailability(FerryRequest $request)
    {
        // Use in-memory cache keyed by normalized route and date to avoid redundant calls
        $routeCode = $this->normalizeRoute($request->route);
        $cacheKey = $routeCode . '|' . $request->ferry_date;

        if (array_key_exists($cacheKey, $this->availabilityCache)) {
            Log::debug("Availability cache hit for {$cacheKey}");
            return $this->availabilityCache[$cacheKey];
        }

        // Praamid API call - polls the whole day at once
        $query = [
            'direction' => $routeCode,
            'departure-date' => $request->ferry_date,
            'time-shift' => 300,
        ];
        
        $response = Http::timeout(30)->get($this->apiBaseUrl, $query);

        if ($response->successful()) {
            $data = $response->json();
            Log::info('Praamid API response received', [
                'request_id' => $request->id,
                'cache_key' => $cacheKey,
                'status' => $response->status(),
                'items_count' => is_array($data['items'] ?? null) ? count($data['items']) : 0,
            ]);
            $this->availabilityCache[$cacheKey] = $data;
            Log::debug("Availability cache store for {$cacheKey}");
            return $data;
        }

        Log::warning("Failed to fetch ferry availability for request {$request->id}. Status: {$response->status()}", [
            'request_id' => $request->id,
            'cache_key' => $cacheKey,
            'status' => $response->status(),
        ]);
        return null;
    }

    protected function normalizeRoute(string $route)
    {
        // Convert route names to Praamid API direction codes
        $routeMap = [
            'Heltermaa (Hiiumaa) → Rohuküla (Mandri-Eesti)' => 'HR', // Heltermaa to Rohuküla
            'Rohuküla (Mandri-Eesti) → Heltermaa (Hiiumaa)' => 'RH', // Rohuküla to Heltermaa
            'Kuivastu (Muhu ja Saaremaa) → Virtsu (Mandri-Eesti)' => 'KV', // Kuivastu to Virtsu
            'Virtsu (Mandri-Eesti) → Kuivastu (Muhu ja Saaremaa)' => 'VK', // Virtsu to Kuivastu
        ];

        return $routeMap[$route] ?? 'HR'; // Default to HR if route not found
    }

    protected function hasAvailableSlots(array $availability, FerryRequest $request)
    {
        
        if (!isset($availability['items']) || !is_array($availability['items'])) {
            return false;
        }

        // Choose capacity key by vehicle type: 'sv' for cars, 'bv' for trucks
        $capacityKey = $request->vehicle_type === 'truck' ? 'bv' : 'sv';

        foreach ($availability['items'] as $item) {
            // Check if the ferry is confirmed and has available capacity
            if (isset($item['status']) && $item['status'] === 'CONFIRMED') {
                // Check if there are available slots for selected vehicle type
                if (isset($item['capacities'][$capacityKey]) && $item['capacities'][$capacityKey] > 0) {
                    // Check if the departure time is within our requested window
                    $departureTime = $this->extractTimeFromDateTime($item['dtstart']);
                    if ($departureTime && $this->isTimeInWindow($departureTime, $request)) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    protected function extractTimeFromDateTime(string $isoDateTime)
    {
        // Extract time from ISO datetime format like "2025-10-15T03:30:00.000+0000"
        // Convert from UTC to local timezone before extracting time
        try {
            $dateTime = new \DateTime($isoDateTime);
            // Convert to local timezone (Europe/Tallinn)
            $dateTime->setTimezone(new \DateTimeZone(config('app.timezone', 'Europe/Tallinn')));
            return $dateTime->format('H:i:s');
        } catch (\Exception $e) {
            Log::warning("Failed to parse datetime: {$isoDateTime}");
            return null;
        }
    }

    protected function isTimeInWindow(string $scheduleTime, FerryRequest $request)
    {
        $scheduleDateTime = $request->ferry_date . ' ' . $scheduleTime;
        $windowStart = $request->ferry_date . ' ' . $request->time_from;
        $windowEnd = $request->ferry_date . ' ' . $request->time_to;

        return $scheduleDateTime >= $windowStart && $scheduleDateTime <= $windowEnd;
    }

    protected function notifyUser(FerryRequest $request, array $availability)
    {
        $user = $request->user;
        
        // Send email notification
        $user->notify(new \App\Notifications\FerryAvailableNotification($request, $availability));
        
    }

}

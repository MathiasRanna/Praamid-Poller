<?php

namespace App\Http\Controllers;

use App\Models\FerryRequest;
use App\Services\FerryPollingService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class FerryRequestController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ferry_date' => 'required|date|after_or_equal:today',
            'route' => 'required|string|max:255',
            'time_from' => 'required|date_format:H:i',
            'time_to' => 'required|date_format:H:i|after:time_from',
            'vehicle_type' => ['required', Rule::in(['car', 'truck'])],
            'locale' => 'required|string|in:en,et',
        ]);

        $ferryRequest = FerryRequest::create([
            'user_id' => auth()->id(),
            'ferry_date' => $validated['ferry_date'],
            'route' => $validated['route'],
            'time_from' => $validated['time_from'],
            'time_to' => $validated['time_to'],
            'vehicle_type' => $validated['vehicle_type'],
            'locale' => $validated['locale'],
        ]);

        // Immediately poll this newly created request once
        try {
            $ferryRequest->load('user');
            app(FerryPollingService::class)->pollSingleRequest($ferryRequest);
        } catch (\Throwable $e) {
            Log::error('Immediate ferry poll failed: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', trans('messages.ferry_polling_scheduled_successfully'));
    }

    public function index()
    {
        // Root route now renders the authenticated home and receives ferryRequests via props
        return redirect('/');
    }

    public function destroy(FerryRequest $ferryRequest)
    {
        // Ensure user can only delete their own requests
        if ($ferryRequest->user_id !== auth()->id()) {
            abort(403);
        }

        $ferryRequest->delete();

        return redirect()->back()->with('success', trans('messages.ferry_request_deleted_successfully'));
    }

    public function keepTracking(Request $request, FerryRequest $ferryRequest)
    {
        // Signed route ensures link integrity from email; no auth required here.
        try {
            // Flip notified back to false so polling continues
            $ferryRequest->update(['notified' => false]);
            Log::info('Keep tracking enabled via email link', [
                'ferry_request_id' => $ferryRequest->id,
                'user_id' => $ferryRequest->user_id,
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed enabling keep tracking: ' . $e->getMessage());
        }

        return Inertia::render('KeepTrackingConfirmation', [
            'flash' => [
                'success' => trans('messages.polling_reactivated'),
            ],
        ]);
    }
}

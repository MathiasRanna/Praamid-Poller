<?php

namespace App\Notifications;

use App\Models\FerryRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class FerryAvailableNotification extends Notification
{
    use Queueable;

    protected $ferryRequest;
    protected $availability;

    public function __construct(FerryRequest $ferryRequest, array $availability)
    {
        $this->ferryRequest = $ferryRequest;
        $this->availability = $availability;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $availableSchedules = $this->getAvailableSchedules();
        
        // Get user's locale from the ferry request or default to 'en'
        $locale = $this->ferryRequest->locale ?? 'et';
        
        // Set the application locale for translations
        app()->setLocale($locale);
        
        return (new MailMessage)
            ->subject('🚢 ' . trans('messages.ferry_tickets_available'))
            ->view('emails.ferry-available', [
                'ferryRequest' => $this->ferryRequest,
                'availableSchedules' => $availableSchedules,
                'bookingUrl' => $this->getBookingUrl(),
                'keepTrackingUrl' => $this->getKeepTrackingUrl(),
                'locale' => $locale,
            ]);
    }

    protected function getAvailableSchedules()
    {
        $availableSchedules = [];
        
        if (isset($this->availability['items'])) {
            foreach ($this->availability['items'] as $item) {
                // Check if the ferry is confirmed and has available car slots
                if (isset($item['status']) && $item['status'] === 'CONFIRMED') {
                    // Choose capacity key by vehicle type: 'sv' for cars, 'bv' for trucks
                    $capacityKey = $this->ferryRequest->vehicle_type === 'truck' ? 'bv' : 'sv';

                    if (isset($item['capacities'][$capacityKey]) && $item['capacities'][$capacityKey] > 0) {
                        // Extract time from ISO datetime
                        $departureTime = $this->extractTimeFromDateTime($item['dtstart'] ?? '');
                        if ($departureTime && $this->isTimeInWindow($departureTime)) {
                            $shipCode = $item['ship']['code'] ?? null;
                            $availableSchedules[] = [
                                'departure_time' => $departureTime,
                                'ferry_name' => $this->mapShipCodeToName($shipCode),
                                'available_slots' => $item['capacities'][$capacityKey],
                                'price' => 'Check website', // API doesn't provide price
                                'dtstart' => $item['dtstart'],
                                'dtend' => $item['dtend'],
                            ];
                        }
                    }
                }
            }
        }

        return $availableSchedules;
    }

    protected function mapShipCodeToName(?string $shipCode)
    {
        if (!$shipCode) {
            return 'Unknown';
        }

        $map = [
            'TI' => 'Tiiu',
            'LE' => 'Leigri',
            'PI' => 'Piret',
            'TO' => 'Tõll',
            'RA' => 'Regula',
        ];

        return $map[$shipCode] ?? $shipCode;
    }

    protected function isTimeInWindow(string $scheduleTime)
    {
        if (empty($scheduleTime)) {
            return false;
        }

        $scheduleDateTime = $this->ferryRequest->ferry_date . ' ' . $scheduleTime;
        $windowStart = $this->ferryRequest->ferry_date . ' ' . $this->ferryRequest->time_from;
        $windowEnd = $this->ferryRequest->ferry_date . ' ' . $this->ferryRequest->time_to;

        return $scheduleDateTime >= $windowStart && $scheduleDateTime <= $windowEnd;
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
            return null;
        }
    }

    protected function getBookingUrl()
    {
        // Build booking URL pointing to Praamid portal with correct direction based on requested route
        $direction = $this->getDirectionCodeFromRoute($this->ferryRequest->route);
        return 'https://www.praamid.ee/portal/ticket/departure?direction=' . urlencode($direction);
    }

    protected function getDirectionCodeFromRoute(string $route)
    {
        // Mirror mapping used in service normalizeRoute
        $routeMap = [
            'Heltermaa (Hiiumaa) → Rohuküla (Mandri-Eesti)' => 'HR',
            'Rohuküla (Mandri-Eesti) → Heltermaa (Hiiumaa)' => 'RH',
            'Kuivastu (Muhu ja Saaremaa) → Virtsu (Mandri-Eesti)' => 'KV',
            'Virtsu (Mandri-Eesti) → Kuivastu (Muhu ja Saaremaa)' => 'VK',
        ];

        return $routeMap[$route] ?? 'HR';
    }

    protected function getKeepTrackingUrl(): string
    {
        return URL::signedRoute('ferry-requests.keep-tracking', [
            'ferryRequest' => $this->ferryRequest->id,
        ]);
    }

    public function toArray($notifiable)
    {
        return [
            'ferry_request_id' => $this->ferryRequest->id,
            'route' => $this->ferryRequest->route,
            'date' => $this->ferryRequest->ferry_date,
            'time_window' => $this->ferryRequest->time_from . ' - ' . $this->ferryRequest->time_to,
            'available_schedules' => $this->getAvailableSchedules(),
        ];
    }
}

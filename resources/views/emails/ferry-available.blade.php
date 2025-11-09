<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ferry Tickets Available</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .header h1 {
            font-size: 24px;
            margin: 0 0 10px 0;
        }
        .header p {
            font-size: 14px;
            margin: 0;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .ferry-info {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #667eea;
        }
        .schedule-item {
            background: #e8f4fd;
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
            border-left: 3px solid #2196F3;
        }
        .cta-button {
            display: inline-block;
            background: #4CAF50;
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 20px 0;
        }
        .cta-button.secondary {
            background: #607D8B;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🚢 {{ trans('messages.ferry_tickets_available') }}</h1>
        <p>{{ trans('messages.great_news') }}</p>
    </div>
    
    <div class="content">
        <div class="ferry-info">
            <h2>{{ trans('messages.your_polling_details') }}</h2>
            <p><strong>{{ trans('messages.route') }}:</strong> {{ $ferryRequest->route }}</p>
            <p><strong>{{ trans('messages.date') }}:</strong> {{ \Carbon\Carbon::parse($ferryRequest->ferry_date)->format('d.m.Y') }}</p>
            <p><strong>{{ trans('messages.time_window') }}:</strong> {{ $ferryRequest->time_from }} - {{ $ferryRequest->time_to }}</p>
            <p><strong>{{ trans('messages.vehicle_type') }}:</strong> {{ $ferryRequest->vehicle_type === 'truck' ? trans('messages.truck') : trans('messages.car') }}</p>
        </div>

        <!-- Primary Action: Book Now -->
        <div style="text-align: center; margin: 30px 0;">
            <p style="font-size: 13px; color: #666; margin-bottom: 15px; line-height: 1.6;">
                <strong>{{ trans('messages.date_selection_reminder') }}:</strong><br>
                {{ trans('messages.date_selection_instruction') }}
            </p>
            <p style="margin: 0;">
                <a href="{{ $bookingUrl }}" class="cta-button">{{ trans('messages.book_now') }}</a>
            </p>
        </div>

        <!-- Secondary Action: Keep Tracking - moved up to prevent truncation -->
        <div style="text-align: center; margin: 30px 0; padding: 20px; background: #f5f5f5; border-radius: 5px;">
            <p style="font-size: 12px; color: #666; margin: 0 0 10px 0;">
                {{ trans('messages.reacted_late_message') }}
            </p>
            <p style="margin: 0;">
                <a href="{{ $keepTrackingUrl }}" class="cta-button secondary">{{ trans('messages.keep_tracking') }}</a>
            </p>
        </div>

        @if(!empty($availableSchedules))
        <h3>{{ trans('messages.available_departures') }}:</h3>
        @foreach($availableSchedules as $schedule)
        <div class="schedule-item">
            <strong>{{ $schedule['departure_time'] }}</strong> - {{ $schedule['ferry_name'] }}<br>
            <small>
                {{ trans('messages.available_slots') }} {{ $ferryRequest->vehicle_type === 'truck' ? trans('messages.truck') : trans('messages.car') }}:
                {{ $schedule['available_slots'] }}
            </small>
        </div>
        @endforeach
        @endif
        
        <p style="margin-top: 30px;"><em>{{ trans('messages.notification_explanation') }}</em></p>

        <!-- Footer moved inside content to prevent truncation -->
        <div class="footer" style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; text-align: center; color: #666; font-size: 12px;">
            <p style="margin: 5px 0;">{{ trans('messages.praamid_poller_service') }}</p>
            <p style="margin: 5px 0;">{{ trans('messages.contact_email') }}</p>
        </div>
    </div>
</body>
</html>

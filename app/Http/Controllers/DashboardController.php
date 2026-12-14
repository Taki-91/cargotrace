<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\Location;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Throwable;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $role = $user->role;

        // BASE SHIPMENT QUERY
        $shipmentQuery = Shipment::query();

        if ($role === 'customer') {
            $shipmentQuery->where('user_id', $user->id);
        }

        // MAIN STATISTICS
        $totalShipments = (clone $shipmentQuery)->count();

        $inTransitShipments = (clone $shipmentQuery)
            ->where('status', 'IN_TRANSIT')
            ->count();

        $deliveredShipments = (clone $shipmentQuery)
            ->where('status', 'DELIVERED')
            ->count();

        $delayedShipments = (clone $shipmentQuery)
            ->whereNotNull('estimated_delivery_at')
            ->where('estimated_delivery_at', '<', now())
            ->where('status', '!=', 'DELIVERED')
            ->count();

        // OPEN EXCEPTIONS
        $exceptionQuery = ShipmentException::query()
            ->whereIn('status', ['OPEN', 'INVESTIGATING']);

        if ($role === 'customer') {
            $exceptionQuery->whereHas('shipment', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            });
        }

        $openExceptions = $exceptionQuery->count();

        // UNREAD NOTIFICATIONS
        $unreadNotifications = $user
            ->unreadNotifications()
            ->count();

        // RECENT SHIPMENTS
        $recentShipments = (clone $shipmentQuery)
            ->with([
                'carrier',
                'originLocation',
                'destinationLocation'
            ])
            ->latest()
            ->take(5)
            ->get();

        // =====================================
        // WEATHER LOCATION ACCESS
        // =====================================

        $weatherLocationQuery = Location::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        // CUSTOMER ONLY SEES LOCATIONS
        // CONNECTED TO THEIR OWN SHIPMENTS
        if ($role === 'customer') {
            $weatherLocationQuery->where(function ($query) use ($shipmentQuery) {

                $query->whereIn(
                    'id',
                    (clone $shipmentQuery)
                        ->whereNotNull('origin_location_id')
                        ->select('origin_location_id')
                );

                $query->orWhereIn(
                    'id',
                    (clone $shipmentQuery)
                        ->whereNotNull('destination_location_id')
                        ->select('destination_location_id')
                );
            });
        }

        // =====================================
        // MULTI-LOCATION WEATHER API
        // =====================================

        $weatherDescriptions = [
            0 => 'Clear sky',
            1 => 'Mainly clear',
            2 => 'Partly cloudy',
            3 => 'Overcast',
            45 => 'Fog',
            48 => 'Depositing rime fog',
            51 => 'Light drizzle',
            53 => 'Moderate drizzle',
            55 => 'Dense drizzle',
            61 => 'Slight rain',
            63 => 'Moderate rain',
            65 => 'Heavy rain',
            71 => 'Slight snow',
            73 => 'Moderate snow',
            75 => 'Heavy snow',
            80 => 'Rain showers',
            81 => 'Moderate rain showers',
            82 => 'Violent rain showers',
            95 => 'Thunderstorm',
            96 => 'Thunderstorm with hail',
            99 => 'Heavy thunderstorm with hail',
        ];

        $weatherLocations = $weatherLocationQuery
            ->orderBy('name')
            ->get()
            ->unique(function ($location) {
                return $location->latitude . ',' . $location->longitude;
            })
            ->values()
            ->map(function ($location) use ($weatherDescriptions) {

                $cacheKey = 'cargotrace_weather_' . md5(
                    $location->latitude . ',' . $location->longitude
                );

                $weather = null;

                try {
                    $weather = Cache::remember(
                        $cacheKey,
                        now()->addMinutes(15),
                        function () use ($location) {

                            $response = Http::acceptJson()
                                ->timeout(8)
                                ->get('https://api.open-meteo.com/v1/forecast', [
                                    'latitude' => $location->latitude,
                                    'longitude' => $location->longitude,
                                    'current' => 'temperature_2m,relative_humidity_2m,apparent_temperature,weather_code,wind_speed_10m',
                                    'timezone' => 'auto',
                                    'temperature_unit' => 'celsius',
                                    'wind_speed_unit' => 'kmh',
                                ]);

                            if (!$response->successful()) {
                                return null;
                            }

                            return $response->json('current');
                        }
                    );
                } catch (Throwable $exception) {
                    report($exception);
                }

                $weatherCode = (int) ($weather['weather_code'] ?? -1);

                return [
                    'location' => $location,
                    'weather' => $weather,
                    'description' => $weatherDescriptions[$weatherCode] ?? 'Unknown conditions',
                ];
            });

        // CHART 1: SHIPMENT PERFORMANCE
        $shipmentTrendLabels = [];
        $shipmentTrendData = [];

        $startMonth = now()->copy()
            ->subMonths(5)
            ->startOfMonth();

        $monthlyShipments = (clone $shipmentQuery)
            ->where('created_at', '>=', $startMonth)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month")
            ->selectRaw('COUNT(*) as total')
            ->groupBy('month')
            ->pluck('total', 'month');

        for ($i = 0; $i < 6; $i++) {
            $month = $startMonth->copy()->addMonths($i);
            $monthKey = $month->format('Y-m');

            $shipmentTrendLabels[] = $month->format('M Y');
            $shipmentTrendData[] = (int) ($monthlyShipments[$monthKey] ?? 0);
        }

        // CHART 2: SHIPMENT STATUS
        $statusCounts = (clone $shipmentQuery)
            ->select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $shipmentStatusLabels = [
            'CREATED',
            'BOOKED',
            'PICKED_UP',
            'IN_TRANSIT',
            'DELIVERED'
        ];

        $shipmentStatusData = [];

        foreach ($shipmentStatusLabels as $status) {
            $shipmentStatusData[] = (int) ($statusCounts[$status] ?? 0);
        }

        // CHART 3: DELIVERY MONITORING
        $onTimeDeliveries = (clone $shipmentQuery)
            ->where('status', 'DELIVERED')
            ->whereNotNull('actual_delivery_at')
            ->whereNotNull('estimated_delivery_at')
            ->whereColumn(
                'actual_delivery_at',
                '<=',
                'estimated_delivery_at'
            )
            ->count();

        $lateDeliveries = (clone $shipmentQuery)
            ->where('status', 'DELIVERED')
            ->whereNotNull('actual_delivery_at')
            ->whereNotNull('estimated_delivery_at')
            ->whereColumn(
                'actual_delivery_at',
                '>',
                'estimated_delivery_at'
            )
            ->count();

        $deliveryMonitoringLabels = [
            'On Time',
            'Late Delivery',
            'Overdue'
        ];

        $deliveryMonitoringData = [
            $onTimeDeliveries,
            $lateDeliveries,
            $delayedShipments
        ];

        // RETURN DASHBOARD
        return view('dashboard', compact(
            'user',
            'role',
            'totalShipments',
            'inTransitShipments',
            'deliveredShipments',
            'openExceptions',
            'delayedShipments',
            'unreadNotifications',
            'recentShipments',
            'weatherLocations',
            'shipmentTrendLabels',
            'shipmentTrendData',
            'shipmentStatusLabels',
            'shipmentStatusData',
            'deliveryMonitoringLabels',
            'deliveryMonitoringData'
        ));
    }
}

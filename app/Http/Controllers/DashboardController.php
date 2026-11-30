<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $role = $user->role;

        // Query dasar shipment
        $shipmentQuery = Shipment::query();

        // Customer hanya melihat data miliknya
        if ($role === 'customer') {
            $shipmentQuery->where('user_id', $user->id);
        }

        // Statistik utama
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

        // Exception yang relevan dengan shipment pengguna
        $exceptionQuery = ShipmentException::query()
            ->whereIn('status', ['OPEN', 'INVESTIGATING']);

        if ($role === 'customer') {
            $exceptionQuery->whereHas('shipment', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            });
        }

        $openExceptions = $exceptionQuery->count();

        // Notifikasi belum dibaca
        $unreadNotifications = $user
            ->unreadNotifications()
            ->count();

        // Pengiriman terbaru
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
        // CHART 1: SHIPMENT PERFORMANCE
        // Jumlah shipment selama 6 bulan terakhir
        // =====================================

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

        // =====================================
        // CHART 2: SHIPMENT STATUS DISTRIBUTION
        // Distribusi status shipment
        // =====================================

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

        // =====================================
        // CHART 3: DELIVERY MONITORING
        // Tepat waktu, terlambat, dan overdue
        // =====================================

        $onTimeDeliveries = (clone $shipmentQuery)
            ->where('status', 'DELIVERED')
            ->whereNotNull('actual_delivery_at')
            ->whereNotNull('estimated_delivery_at')
            ->whereColumn('actual_delivery_at', '<=', 'estimated_delivery_at')
            ->count();

        $lateDeliveries = (clone $shipmentQuery)
            ->where('status', 'DELIVERED')
            ->whereNotNull('actual_delivery_at')
            ->whereNotNull('estimated_delivery_at')
            ->whereColumn('actual_delivery_at', '>', 'estimated_delivery_at')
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
            'shipmentTrendLabels',
            'shipmentTrendData',
            'shipmentStatusLabels',
            'shipmentStatusData',
            'deliveryMonitoringLabels',
            'deliveryMonitoringData'
        ));
    }
}

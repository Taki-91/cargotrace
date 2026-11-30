<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Map | CargoTrace</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        burgundy: {
                            950: '#16090e',
                            900: '#210d14',
                            800: '#35121e',
                            700: '#501b2b',
                            600: '#76263d',
                            500: '#96344f'
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background: #16090e;
            color: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        #map {
            height: 620px;
            width: 100%;
            border-radius: 16px;
            z-index: 1;
        }

        .leaflet-container {
            background: #210d14;
            font-family: Arial, sans-serif;
        }

        .leaflet-popup-content-wrapper,
        .leaflet-popup-tip {
            background: #35121e;
            color: #f8fafc;
        }

        .leaflet-popup-content {
            line-height: 1.7;
        }

        .leaflet-popup-content strong {
            color: #fda4af;
        }

        .leaflet-control-zoom a {
            background: #35121e !important;
            color: #f8fafc !important;
            border-color: #501b2b !important;
        }

        .leaflet-control-attribution {
            background: rgba(22, 9, 14, 0.85) !important;
            color: #cbd5e1 !important;
        }

        .leaflet-control-attribution a {
            color: #fda4af !important;
        }

        .map-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            background: rgba(244, 63, 94, 0.1);
            color: #fda4af;
        }

        @media (max-width: 640px) {
            #map {
                height: 450px;
            }
        }
    </style>
</head>

<body class="min-h-screen">

@php
    $user = auth()->user();
    $role = $user->role;
    $unreadCount = $unreadCount ?? $unreadNotifications ?? 0;
@endphp

<div class="max-w-[1600px] mx-auto px-5 sm:px-7 lg:px-10 py-8">

    <!-- HEADER -->
    <header class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 mb-9">

        <div>
            <div class="flex items-center gap-3 mb-3">
                <a href="{{ route('dashboard') }}"
                   class="text-sm text-slate-400 hover:text-rose-300 transition">
                    Dashboard
                </a>

                <span class="text-slate-700">/</span>

                <span class="text-sm text-rose-300">
                    Global Map
                </span>
            </div>

            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight">
                Global Shipment Map
            </h1>

            <p class="text-slate-400 mt-3">
                Worldwide logistics locations and shipment route visualization.
            </p>
        </div>

        <div class="flex items-center gap-3">

            <div class="hidden sm:flex items-center gap-2 px-4 py-3 rounded-xl border border-white/10 bg-burgundy-900">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <span class="text-xs text-slate-300 font-medium">
                    Map System Active
                </span>
            </div>

            <!-- NOTIFICATION BELL -->
            <x-notification-bell />

            <a href="{{ route('dashboard') }}"
               class="px-5 py-3 rounded-xl bg-burgundy-700 hover:bg-burgundy-600 text-sm font-semibold transition">
                ← Dashboard
            </a>

        </div>

    </header>

    <!-- USER INFORMATION -->
    <div class="flex items-center justify-between gap-4 mb-7 px-5 py-4 rounded-xl bg-burgundy-900 border border-white/10">

        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-burgundy-600 flex items-center justify-center font-bold">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>

            <div>
                <p class="text-sm font-semibold">
                    {{ $user->name }}
                </p>

                <p class="text-xs text-slate-500 capitalize">
                    {{ $role }}
                </p>
            </div>
        </div>

        <a href="{{ route('notifications.index') }}"
           class="text-xs text-rose-300 hover:text-rose-200 transition">
            View Notifications →
        </a>

    </div>

    <!-- STATISTICS -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 mb-7">

        <div class="bg-burgundy-900 border border-white/10 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm text-slate-400">Registered Locations</p>
                <div class="w-11 h-11 rounded-xl bg-rose-400/10 flex items-center justify-center text-rose-300 text-xl">
                    ◎
                </div>
            </div>

            <h2 class="text-3xl font-bold mt-5 tabular-nums">
                {{ $locations->count() }}
            </h2>

            <p class="text-xs text-slate-500 mt-2">
                Locations stored in the system
            </p>
        </div>

        <div class="bg-burgundy-900 border border-white/10 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm text-slate-400">Countries Represented</p>
                <div class="w-11 h-11 rounded-xl bg-purple-400/10 flex items-center justify-center text-purple-300 text-xl">
                    ◉
                </div>
            </div>

            <h2 class="text-3xl font-bold mt-5 tabular-nums">
                {{ $locations->pluck('country')->unique()->count() }}
            </h2>

            <p class="text-xs text-slate-500 mt-2">
                Countries covered by registered locations
            </p>
        </div>

        <div class="bg-burgundy-900 border border-white/10 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm text-slate-400">Mapped Shipments</p>
                <div class="w-11 h-11 rounded-xl bg-emerald-400/10 flex items-center justify-center text-emerald-300 text-xl">
                    ↗
                </div>
            </div>

            <h2 class="text-3xl font-bold mt-5 tabular-nums">
                {{ $routes->count() }}
            </h2>

            <p class="text-xs text-slate-500 mt-2">
                Shipment routes available on the map
            </p>
        </div>

    </section>

    <!-- MAP SECTION -->
    <section class="bg-burgundy-900 border border-white/10 rounded-2xl p-4 sm:p-6 mb-7">

        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 mb-6">

            <div>
                <h2 class="text-xl font-bold">
                    Worldwide Shipment Routes
                </h2>

                <p class="text-sm text-slate-500 mt-2">
                    Explore registered locations and shipment connections.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-4 text-xs">

                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-cyan-400"></span>
                    <span class="text-slate-300">Locations</span>
                </div>

                <div class="flex items-center gap-2">
                    <span class="w-7 h-1 rounded-full bg-rose-400"></span>
                    <span class="text-slate-300">Shipment Routes</span>
                </div>

                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
                    <span class="text-slate-300">Origin</span>
                </div>

                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                    <span class="text-slate-300">Destination</span>
                </div>

            </div>

        </div>

        <div class="relative">
            <div id="map"></div>
        </div>

        <div class="flex flex-col sm:flex-row justify-between gap-2 mt-5 text-xs text-slate-500">
            <p>Map data provided by OpenStreetMap.</p>
            <p>Select a marker or route to view shipment details.</p>
        </div>

    </section>

    <!-- SHIPMENT TABLE -->
    <section class="bg-burgundy-900 border border-white/10 rounded-2xl overflow-hidden">

        <div class="p-6 border-b border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">

            <div>
                <h2 class="text-xl font-bold">
                    Mapped Shipments
                </h2>

                <p class="text-sm text-slate-500 mt-2">
                    Shipment routes currently registered in CargoTrace.
                </p>
            </div>

            <div class="px-4 py-2 rounded-xl bg-burgundy-800 border border-white/5">
                <span class="text-xs text-slate-400">Total:</span>

                <span class="text-sm font-bold text-rose-300 ml-1">
                    {{ $routes->count() }}
                </span>
            </div>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-burgundy-950/60 text-slate-400 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Tracking Number</th>
                        <th class="px-6 py-4 font-semibold">Carrier</th>
                        <th class="px-6 py-4 font-semibold">Origin</th>
                        <th class="px-6 py-4 font-semibold">Destination</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/5">

                    @forelse($routes as $shipment)

                        <tr class="hover:bg-burgundy-800/40 transition">

                            <td class="px-6 py-5">
                                <span class="font-semibold text-rose-300 whitespace-nowrap">
                                    {{ $shipment['tracking_number'] }}
                                </span>
                            </td>

                            <td class="px-6 py-5 text-slate-300 whitespace-nowrap">
                                {{ $shipment['carrier'] }}
                            </td>

                            <td class="px-6 py-5">
                                <p class="text-slate-200">
                                    {{ $shipment['origin']['city'] }}
                                </p>

                                <p class="text-xs text-slate-500 mt-1">
                                    {{ $shipment['origin']['country'] }}
                                </p>
                            </td>

                            <td class="px-6 py-5">
                                <p class="text-slate-200">
                                    {{ $shipment['destination']['city'] }}
                                </p>

                                <p class="text-xs text-slate-500 mt-1">
                                    {{ $shipment['destination']['country'] }}
                                </p>
                            </td>

                            <td class="px-6 py-5">
                                <span class="map-status">
                                    {{ str_replace('_', ' ', $shipment['status']) }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">

                                <div class="text-3xl text-slate-600 mb-4">
                                    ◎
                                </div>

                                <p class="font-semibold text-slate-300">
                                    No Mapped Shipments
                                </p>

                                <p class="text-xs text-slate-500 mt-2">
                                    Shipment routes will appear here when available.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    <!-- FOOTER -->
    <footer class="text-center py-9">
        <p class="text-sm font-bold">
            Cargo<span class="text-rose-400">Trace</span>
        </p>

        <p class="text-xs text-slate-600 mt-2">
            Global Shipment Visibility & Tracking Platform
        </p>
    </footer>

</div>

<!-- LEAFLET -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    const locations = @js($locations);
    const routes = @js($routes);

    const map = L.map('map', {
        scrollWheelZoom: true
    }).setView([20, 0], 2);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    const mapBounds = [];

    // LOCATION MARKERS
    locations.forEach(location => {

        const lat = Number(location.latitude);
        const lng = Number(location.longitude);

        if (
            !Number.isFinite(lat) ||
            !Number.isFinite(lng) ||
            lat < -90 || lat > 90 ||
            lng < -180 || lng > 180
        ) {
            return;
        }

        const marker = L.circleMarker([lat, lng], {
            radius: 7,
            color: '#67e8f9',
            fillColor: '#0891b2',
            fillOpacity: 0.95,
            weight: 2
        }).addTo(map);

        marker.bindPopup(`
            <strong>${location.name}</strong><br>
            ${location.city}, ${location.country}
        `);

        mapBounds.push([lat, lng]);
    });

    // SHIPMENT ROUTES
    const routeColors = [
        '#fb7185',
        '#22d3ee',
        '#a78bfa',
        '#fbbf24',
        '#34d399'
    ];

    routes.forEach((shipment, index) => {

        const start = [
            Number(shipment.origin.latitude),
            Number(shipment.origin.longitude)
        ];

        const end = [
            Number(shipment.destination.latitude),
            Number(shipment.destination.longitude)
        ];

        if (
            !Number.isFinite(start[0]) ||
            !Number.isFinite(start[1]) ||
            !Number.isFinite(end[0]) ||
            !Number.isFinite(end[1]) ||
            start[0] < -90 || start[0] > 90 ||
            end[0] < -90 || end[0] > 90 ||
            start[1] < -180 || start[1] > 180 ||
            end[1] < -180 || end[1] > 180
        ) {
            return;
        }

        const color = routeColors[index % routeColors.length];

        L.circleMarker(start, {
            radius: 6,
            color: '#6ee7b7',
            fillColor: '#059669',
            fillOpacity: 1,
            weight: 2
        }).addTo(map);

        L.circleMarker(end, {
            radius: 6,
            color: '#fda4af',
            fillColor: '#e11d48',
            fillOpacity: 1,
            weight: 2
        }).addTo(map);

        const routeLine = L.polyline([start, end], {
            color: color,
            weight: 3,
            opacity: 0.9,
            dashArray: '8, 8'
        }).addTo(map);

        routeLine.bindPopup(`
            <strong>${shipment.tracking_number}</strong><br>
            Carrier: ${shipment.carrier}<br>
            Origin: ${shipment.origin.city}, ${shipment.origin.country}<br>
            Destination: ${shipment.destination.city}, ${shipment.destination.country}<br>
            Status: ${shipment.status.replace(/_/g, ' ')}
        `);

        mapBounds.push(start);
        mapBounds.push(end);
    });

    // FIT MAP TO AVAILABLE DATA
    if (mapBounds.length > 0) {
        map.fitBounds(mapBounds, {
            padding: [40, 40],
            maxZoom: 8
        });
    }

    console.log('Registered locations:', locations.length);
    console.log('Mapped shipment routes:', routes.length);
</script>

</body>
</html>

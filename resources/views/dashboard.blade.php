<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        burgundy: {
                            950: '#160B10',
                            900: '#1E0D15',
                            800: '#27121B',
                            700: '#3D1727',
                            600: '#641C35',
                            500: '#842443',
                            400: '#A83255',
                            300: '#D47791'
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background: #160B10;
            font-family: Inter, ui-sans-serif, system-ui, sans-serif;
        }

        .glass {
            background: rgba(39, 18, 27, 0.88);
            border: 1px solid rgba(168, 50, 85, 0.18);
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            color: #A99AA1;
            font-size: 13px;
            transition: .2s;
        }

        .nav-link:hover {
            background: rgba(168, 50, 85, .13);
            color: white;
        }

        .nav-active {
            background: linear-gradient(100deg, #641C35, #842443);
            color: white;
            box-shadow: 0 5px 20px rgba(100, 28, 53, .25);
        }

        .stat-card,
        .weather-card,
        .action-card {
            transition: transform .2s, border-color .2s;
        }

        .stat-card:hover,
        .weather-card:hover,
        .action-card:hover {
            transform: translateY(-3px);
            border-color: rgba(168, 50, 85, .55);
        }

        .custom-scroll::-webkit-scrollbar {
            height: 6px;
            width: 6px;
        }

        .custom-scroll::-webkit-scrollbar-thumb {
            background: #641C35;
            border-radius: 10px;
        }

        .chart-container {
            position: relative;
            width: 100%;
            height: 280px;
        }

        .chart-container-small {
            position: relative;
            width: 100%;
            height: 260px;
        }

        .sidebar-overlay {
            background: rgba(0, 0, 0, .65);
        }
    </style>
</head>

<body class="min-h-screen text-white">

@php
    $user = auth()->user();
    $role = $user->role;
    $unreadCount = $unreadNotifications ?? 0;

    $isAdmin = $role === 'administrator';
    $isOperator = $role === 'operator';
    $canManageLogistics = $isAdmin || $isOperator;
@endphp

<div class="min-h-screen">

    <!-- MOBILE OVERLAY -->
    <div id="sidebarOverlay"
         class="sidebar-overlay fixed inset-0 z-40 hidden lg:hidden">
    </div>

    <!-- SIDEBAR -->
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-50 w-72 lg:w-64
                  bg-burgundy-900 border-r border-burgundy-700/40
                  flex flex-col transform -translate-x-full
                  lg:translate-x-0 transition-transform duration-300">

        <!-- BRAND -->
        <div class="px-7 py-7 border-b border-burgundy-700/30 flex items-center justify-between">

            <div>
                <a href="{{ route('dashboard') }}"
                   class="text-2xl font-bold tracking-tight">
                    Cargo<span class="text-burgundy-400">Trace</span>
                </a>

                <p class="text-xs text-gray-500 mt-2 tracking-widest uppercase">
                    Logistics Platform
                </p>
            </div>

            <button id="closeSidebar"
                    type="button"
                    class="lg:hidden text-gray-400 hover:text-white text-xl">
                ✕
            </button>

        </div>

        <!-- NAVIGATION -->
        <div class="px-5 py-6 flex-1 overflow-y-auto custom-scroll">

            <p class="text-[10px] font-semibold text-gray-500 tracking-[2px] uppercase px-3 mb-3">
                Main Menu
            </p>

            <nav class="space-y-1">

                <a href="{{ route('dashboard') }}"
                   class="nav-link nav-active">
                    <span>▦</span>
                    Dashboard
                </a>

                <a href="{{ route('shipments.index') }}"
                   class="nav-link">
                    <span>▤</span>
                    Shipments
                </a>

                <a href="{{ route('tracking.index') }}"
                   class="nav-link">
                    <span>⌕</span>
                    Public Tracking
                </a>

                <a href="{{ route('map.index') }}"
                   class="nav-link">
                    <span>◎</span>
                    Global Map
                </a>

                <a href="{{ route('exceptions.index') }}"
                   class="nav-link">
                    <span>⚑</span>
                    Exceptions
                </a>

                <a href="{{ route('notifications.index') }}"
                   class="nav-link">

                    <span>♧</span>
                    Notifications

                    @if($unreadCount > 0)
                        <span class="ml-auto bg-burgundy-500 text-white text-[10px] px-2 py-1 rounded-full">
                            {{ $unreadCount }}
                        </span>
                    @endif

                </a>

            </nav>

            <!-- LOGISTICS MANAGEMENT -->
            @if($canManageLogistics)

                <p class="text-[10px] font-semibold text-gray-500 tracking-[2px] uppercase px-3 mt-9 mb-3">
                    Logistics Management
                </p>

                <nav class="space-y-1">

                    <a href="{{ route('carriers.index') }}"
                       class="nav-link">
                        <span>◇</span>
                        Carriers
                    </a>

                    <a href="{{ route('locations.index') }}"
                       class="nav-link">
                        <span>⌖</span>
                        Locations
                    </a>

                </nav>

            @endif

            <!-- ADMINISTRATION -->
            @if($isAdmin)

                <p class="text-[10px] font-semibold text-gray-500 tracking-[2px] uppercase px-3 mt-9 mb-3">
                    Administration
                </p>

                <nav class="space-y-1">

                    <a href="{{ route('users.index') }}"
                       class="nav-link">
                        <span>♙</span>
                        User Management
                    </a>

                    <a href="{{ route('audit-logs.index') }}"
                       class="nav-link">
                        <span>≡</span>
                        Audit Logs
                    </a>

                </nav>

            @endif

        </div>

        <!-- USER PROFILE -->
        <div class="p-5 border-t border-burgundy-700/30">

            <div class="flex items-center gap-3 mb-4">

                <div class="w-10 h-10 rounded-xl bg-burgundy-600 flex items-center justify-center font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <p class="text-sm font-semibold truncate">
                        {{ $user->name }}
                    </p>

                    <p class="text-[11px] text-burgundy-300 capitalize">
                        {{ $role }}
                    </p>
                </div>

            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="w-full text-left px-4 py-2.5 rounded-lg text-sm
                               text-gray-400 hover:bg-red-500/10
                               hover:text-red-400 transition">
                    ↪ Sign Out
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="min-h-screen lg:ml-64 min-w-0">

        <!-- HEADER -->
        <header class="h-20 px-5 md:px-9 flex items-center justify-between
                       border-b border-burgundy-700/30 bg-burgundy-900/70">

            <div class="flex items-center gap-4">

                <button id="openSidebar"
                        type="button"
                        class="lg:hidden w-10 h-10 rounded-xl glass
                               flex items-center justify-center text-lg">
                    ☰
                </button>

                <div>
                    <p class="text-xs text-gray-500">
                        Workspace / Overview
                    </p>

                    <h2 class="font-semibold text-lg mt-1">
                        Dashboard
                    </h2>
                </div>

            </div>

            <div class="flex items-center gap-4">

                <a href="{{ route('notifications.index') }}"
                   class="relative w-10 h-10 rounded-xl glass flex items-center justify-center
                          text-gray-300 hover:text-white">

                    ♧

                    @if($unreadCount > 0)
                        <span class="absolute -top-1 -right-1 min-w-4 h-4 px-1
                                     bg-red-500 rounded-full text-[9px]
                                     flex items-center justify-center">
                            {{ $unreadCount }}
                        </span>
                    @endif

                </a>

                <div class="hidden sm:block text-right">
                    <p class="text-sm font-medium">
                        {{ $user->name }}
                    </p>

                    <p class="text-[11px] text-burgundy-300 capitalize">
                        {{ $role }}
                    </p>
                </div>

                <div class="w-10 h-10 rounded-xl bg-gradient-to-br
                            from-burgundy-500 to-burgundy-700
                            flex items-center justify-center font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

            </div>

        </header>

        <div class="p-5 md:p-9 max-w-[1500px] mx-auto">

            <!-- WELCOME -->
            <section class="mb-9">

                <div class="flex flex-col md:flex-row md:items-end
                            justify-between gap-4">

                    <div>

                        <p class="text-burgundy-300 text-xs font-semibold tracking-[3px] uppercase">
                            Overview
                        </p>

                        <h1 class="text-3xl md:text-4xl font-bold mt-3 tracking-tight">
                            Welcome back, {{ $user->name }}
                        </h1>

                        <p class="text-gray-500 text-sm mt-3">
                            Monitor your shipment operations from one workspace.
                        </p>

                    </div>

                    @if($canManageLogistics)

                        <a href="{{ route('shipments.create') }}"
                           class="inline-flex items-center justify-center gap-2
                                  bg-burgundy-600 hover:bg-burgundy-500
                                  px-5 py-3 rounded-xl text-sm font-semibold
                                  transition shadow-lg shadow-burgundy-950/40">

                            <span class="text-lg">+</span>
                            Create Shipment

                        </a>

                    @endif

                </div>

            </section>

            <!-- STATISTICS -->
            <section class="mb-9">

                <div class="flex items-center justify-between mb-5">

                    <div>
                        <h2 class="font-semibold text-lg">
                            Shipment Overview
                        </h2>

                        <p class="text-gray-500 text-xs mt-1">
                            Current logistics performance
                        </p>
                    </div>

                    <span class="text-[10px] tracking-wider uppercase
                                 text-burgundy-300 border border-burgundy-600/40
                                 px-3 py-1.5 rounded-full">
                        {{ $role }} Account
                    </span>

                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">

                    <!-- TOTAL -->
                    <div class="glass stat-card rounded-2xl p-5">

                        <div class="flex justify-between items-center">
                            <p class="text-gray-400 text-xs">
                                Total Shipments
                            </p>

                            <span class="w-9 h-9 rounded-xl bg-burgundy-600/20
                                         text-burgundy-300 flex items-center justify-center">
                                ▤
                            </span>
                        </div>

                        <h3 class="text-3xl font-bold mt-5">
                            {{ $totalShipments }}
                        </h3>

                        <p class="text-gray-500 text-xs mt-2">
                            Registered shipments
                        </p>

                    </div>

                    <!-- IN TRANSIT -->
                    <div class="glass stat-card rounded-2xl p-5">

                        <div class="flex justify-between items-center">
                            <p class="text-gray-400 text-xs">
                                In Transit
                            </p>

                            <span class="w-9 h-9 rounded-xl bg-blue-500/10
                                         text-blue-400 flex items-center justify-center">
                                ➜
                            </span>
                        </div>

                        <h3 class="text-3xl font-bold mt-5">
                            {{ $inTransitShipments }}
                        </h3>

                        <p class="text-gray-500 text-xs mt-2">
                            Currently moving
                        </p>

                    </div>

                    <!-- DELIVERED -->
                    <div class="glass stat-card rounded-2xl p-5">

                        <div class="flex justify-between items-center">
                            <p class="text-gray-400 text-xs">
                                Delivered
                            </p>

                            <span class="w-9 h-9 rounded-xl bg-green-500/10
                                         text-green-400 flex items-center justify-center">
                                ✓
                            </span>
                        </div>

                        <h3 class="text-3xl font-bold mt-5">
                            {{ $deliveredShipments }}
                        </h3>

                        <p class="text-gray-500 text-xs mt-2">
                            Successfully delivered
                        </p>

                    </div>

                    <!-- DELAYED -->
                    <a href="{{ route('shipments.delayed') }}"
                       class="glass stat-card rounded-2xl p-5 block">

                        <div class="flex justify-between items-center">
                            <p class="text-gray-400 text-xs">
                                Delayed
                            </p>

                            <span class="w-9 h-9 rounded-xl bg-orange-500/10
                                         text-orange-400 flex items-center justify-center">
                                !
                            </span>
                        </div>

                        <h3 class="text-3xl font-bold mt-5 text-orange-400">
                            {{ $delayedShipments }}
                        </h3>

                        <p class="text-gray-500 text-xs mt-2">
                            Past estimated delivery
                        </p>

                    </a>

                    <!-- EXCEPTIONS -->
                    <a href="{{ route('exceptions.index') }}"
                       class="glass stat-card rounded-2xl p-5 block">

                        <div class="flex justify-between items-center">
                            <p class="text-gray-400 text-xs">
                                Open Exceptions
                            </p>

                            <span class="w-9 h-9 rounded-xl bg-red-500/10
                                         text-red-400 flex items-center justify-center">
                                ⚑
                            </span>
                        </div>

                        <h3 class="text-3xl font-bold mt-5">
                            {{ $openExceptions }}
                        </h3>

                        <p class="text-gray-500 text-xs mt-2">
                            Shipment issues
                        </p>

                    </a>

                </div>

            </section>

            <!-- GLOBAL LOCATION WEATHER -->
            <section class="glass rounded-2xl p-5 md:p-6 mb-9">

                <div class="flex flex-col sm:flex-row sm:items-center
                            justify-between gap-4 mb-6">

                    <div>

                        <p class="text-burgundy-300 text-[10px]
                                  font-semibold tracking-[2px] uppercase">
                            External API Integration
                        </p>

                        <h2 class="font-semibold text-lg mt-1">
                            Global Location Weather
                        </h2>

                        <p class="text-gray-500 text-xs mt-1">
                            Current weather across registered CargoTrace locations
                        </p>

                    </div>

                    <span class="text-[10px] text-burgundy-300
                                 bg-burgundy-600/15 border border-burgundy-600/30
                                 px-3 py-1.5 rounded-full w-fit">
                        OPEN-METEO API
                    </span>

                </div>

                @if(isset($weatherLocations) && $weatherLocations->isNotEmpty())

                    <!-- SEARCH -->
                    <div class="flex flex-col sm:flex-row gap-3
                                justify-between mb-5">

                        <div class="relative flex-1">

                            <span class="absolute left-4 top-1/2
                                         -translate-y-1/2 text-burgundy-300">
                                ⌕
                            </span>

                            <input
                                type="text"
                                id="weatherSearch"
                                placeholder="Search location or city..."
                                autocomplete="off"
                                class="w-full bg-burgundy-900 border border-burgundy-700/50
                                       rounded-xl pl-11 pr-4 py-3 text-sm text-white
                                       placeholder-gray-500 focus:outline-none
                                       focus:border-burgundy-400"
                            >

                        </div>

                        <div class="flex items-center gap-2 text-xs text-gray-400">

                            <span class="text-burgundy-300 font-semibold"
                                  id="weatherTotal">
                                {{ $weatherLocations->count() }}
                            </span>

                            registered locations

                        </div>

                    </div>

                    <!-- WEATHER CARDS -->
                    <div id="weatherGrid"
                         class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">

                        @foreach($weatherLocations as $weatherItem)

                            @php
                                $location = $weatherItem['location'];
                                $currentWeather = $weatherItem['weather'];
                                $description = $weatherItem['description'];
                            @endphp

                            <div
                                class="weather-pagination-item weather-card
                                       rounded-xl bg-burgundy-900/70
                                       border border-burgundy-700/40 p-5"
                                data-search="{{ strtolower($location->name . ' ' . ($location->city ?? '') . ' ' . ($location->country ?? '')) }}"
                            >

                                <!-- LOCATION -->
                                <div class="flex items-start justify-between gap-3">

                                    <div class="min-w-0">

                                        <p class="text-burgundy-300 text-[10px]
                                                  uppercase tracking-wider font-semibold">
                                            Registered Location
                                        </p>

                                        <h3 class="font-semibold text-base mt-2 truncate">
                                            {{ $location->name }}
                                        </h3>

                                        <p class="text-gray-500 text-xs mt-1">
                                            {{ collect([
                                                $location->city,
                                                $location->country
                                            ])->filter()->implode(', ') ?: 'Location details unavailable' }}
                                        </p>

                                    </div>

                                    <span class="text-2xl">🌍</span>

                                </div>

                                <div class="border-t border-burgundy-700/30 my-4"></div>

                                @if(!empty($currentWeather))

                                    <!-- TEMPERATURE -->
                                    <div class="flex items-center justify-between">

                                        <div>

                                            <p class="text-gray-400 text-xs">
                                                Current Temperature
                                            </p>

                                            <div class="flex items-end gap-2 mt-2">

                                                <span class="text-4xl font-bold">
                                                    {{ isset($currentWeather['temperature_2m']) ? round($currentWeather['temperature_2m']) : '--' }}°
                                                </span>

                                                <span class="text-burgundy-300 text-sm mb-1">
                                                    Celsius
                                                </span>

                                            </div>

                                            <p class="text-burgundy-300 text-sm mt-2">
                                                {{ $description }}
                                            </p>

                                        </div>

                                        <span class="text-4xl">🌤️</span>

                                    </div>

                                    <!-- WEATHER DETAILS -->
                                    <div class="grid grid-cols-2 gap-3 mt-5">

                                        <div class="bg-burgundy-800/70 rounded-lg p-3">
                                            <p class="text-gray-500 text-[10px] uppercase">
                                                Feels Like
                                            </p>

                                            <p class="font-semibold text-sm mt-1">
                                                {{ isset($currentWeather['apparent_temperature']) ? round($currentWeather['apparent_temperature']) . '°C' : 'N/A' }}
                                            </p>
                                        </div>

                                        <div class="bg-burgundy-800/70 rounded-lg p-3">
                                            <p class="text-gray-500 text-[10px] uppercase">
                                                Humidity
                                            </p>

                                            <p class="font-semibold text-sm mt-1">
                                                {{ isset($currentWeather['relative_humidity_2m']) ? round($currentWeather['relative_humidity_2m']) . '%' : 'N/A' }}
                                            </p>
                                        </div>

                                        <div class="bg-burgundy-800/70 rounded-lg p-3">
                                            <p class="text-gray-500 text-[10px] uppercase">
                                                Wind Speed
                                            </p>

                                            <p class="font-semibold text-sm mt-1">
                                                {{ isset($currentWeather['wind_speed_10m']) ? round($currentWeather['wind_speed_10m']) . ' km/h' : 'N/A' }}
                                            </p>
                                        </div>

                                        <div class="bg-burgundy-800/70 rounded-lg p-3">
                                            <p class="text-gray-500 text-[10px] uppercase">
                                                Weather Code
                                            </p>

                                            <p class="font-semibold text-sm mt-1">
                                                {{ $currentWeather['weather_code'] ?? 'N/A' }}
                                            </p>
                                        </div>

                                    </div>

                                    <p class="text-gray-600 text-[10px] mt-4">

                                        @if(!empty($currentWeather['time']))
                                            Updated:
                                            {{ \Illuminate\Support\Carbon::parse($currentWeather['time'])->format('d M Y, H:i') }}
                                        @else
                                            Latest available weather data
                                        @endif

                                    </p>

                                @else

                                    <div class="bg-burgundy-800/70 rounded-lg p-5 text-center">

                                        <p class="text-gray-300 text-sm">
                                            Weather data unavailable
                                        </p>

                                        <p class="text-gray-500 text-xs mt-2">
                                            Could not retrieve weather information for this location.
                                        </p>

                                    </div>

                                @endif

                            </div>

                        @endforeach

                    </div>

                    <!-- EMPTY SEARCH -->
                    <div id="weatherEmpty"
                         class="hidden text-center py-10">

                        <p class="text-gray-300 text-sm">
                            No matching locations found.
                        </p>

                        <p class="text-gray-500 text-xs mt-2">
                            Try another location or city name.
                        </p>

                    </div>

                    <!-- PAGINATION -->
                    <div id="weatherPagination"
                         class="flex flex-col sm:flex-row items-center
                                justify-between gap-4 mt-6 pt-5
                                border-t border-burgundy-700/30">

                        <p class="text-xs text-gray-500"
                           id="weatherPageInfo">
                        </p>

                        <div class="flex items-center gap-3">

                            <button
                                type="button"
                                id="weatherPrev"
                                class="px-4 py-2 rounded-lg bg-burgundy-800
                                       border border-burgundy-700/50 text-sm
                                       text-gray-300 hover:bg-burgundy-600
                                       disabled:opacity-30 disabled:cursor-not-allowed
                                       transition">
                                ← Previous
                            </button>

                            <span id="weatherPageNumber"
                                  class="text-xs text-burgundy-300
                                         font-semibold min-w-12 text-center">
                            </span>

                            <button
                                type="button"
                                id="weatherNext"
                                class="px-4 py-2 rounded-lg bg-burgundy-800
                                       border border-burgundy-700/50 text-sm
                                       text-gray-300 hover:bg-burgundy-600
                                       disabled:opacity-30 disabled:cursor-not-allowed
                                       transition">
                                Next →
                            </button>

                        </div>

                    </div>

                @else

                    <div class="rounded-xl bg-burgundy-900/70
                                border border-burgundy-700/40 p-8 text-center">

                        <p class="text-gray-300 text-sm font-medium">
                            No registered locations with coordinates.
                        </p>

                        <p class="text-gray-500 text-xs mt-2">
                            Add locations with latitude and longitude to display weather information.
                        </p>

                    </div>

                @endif

                <p class="text-gray-600 text-[10px] mt-5">

                    Weather data provided by

                    <a href="https://open-meteo.com/"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="text-burgundy-300 hover:text-white underline">
                        Open-Meteo
                    </a>.

                    Weather information is indicative and may change.

                </p>

            </section>

            <!-- ANALYTICS -->
            <section class="mb-9">

                <div class="mb-5">

                    <h2 class="font-semibold text-lg">
                        Shipment Analytics
                    </h2>

                    <p class="text-gray-500 text-xs mt-1">
                        Visual insights based on actual shipment records
                    </p>

                </div>

                <!-- SHIPMENT PERFORMANCE -->
                <div class="glass rounded-2xl p-5 md:p-6 mb-4">

                    <div class="flex flex-col sm:flex-row sm:items-center
                                justify-between gap-2 mb-6">

                        <div>

                            <h3 class="font-semibold">
                                Shipment Performance
                            </h3>

                            <p class="text-gray-500 text-xs mt-1">
                                Monthly shipment volume
                            </p>

                        </div>

                        <span class="text-[10px] text-burgundy-300
                                     bg-burgundy-600/15 border
                                     border-burgundy-600/30 px-3 py-1.5
                                     rounded-full">
                            LAST 6 MONTHS
                        </span>

                    </div>

                    <div class="chart-container">
                        <canvas id="shipmentTrendChart"></canvas>
                    </div>

                </div>

                <!-- STATUS AND DELIVERY -->
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">

                    <div class="glass rounded-2xl p-5 md:p-6">

                        <div class="mb-5">

                            <h3 class="font-semibold">
                                Shipment Status
                            </h3>

                            <p class="text-gray-500 text-xs mt-1">
                                Distribution by current status
                            </p>

                        </div>

                        <div class="chart-container-small">
                            <canvas id="shipmentStatusChart"></canvas>
                        </div>

                    </div>

                    <div class="glass rounded-2xl p-5 md:p-6">

                        <div class="mb-5">

                            <h3 class="font-semibold">
                                Delivery Monitoring
                            </h3>

                            <p class="text-gray-500 text-xs mt-1">
                                Delivery performance overview
                            </p>

                        </div>

                        <div class="chart-container-small">
                            <canvas id="deliveryMonitoringChart"></canvas>
                        </div>

                    </div>

                </div>

            </section>

            <!-- QUICK ACTIONS -->
            <section class="glass rounded-2xl p-6 mb-9">

                <div class="mb-5">

                    <h2 class="font-semibold text-lg">
                        Quick Actions
                    </h2>

                    <p class="text-gray-500 text-xs mt-1">
                        Frequently used management tools
                    </p>

                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">

                    <!-- SHIPMENTS -->
                    <a href="{{ route('shipments.index') }}"
                       class="action-card bg-burgundy-900/80 border
                              border-burgundy-700/40 hover:border-burgundy-400/60
                              rounded-xl p-4">

                        <span class="text-burgundy-300 text-xl">▤</span>

                        <p class="font-medium text-sm mt-3">
                            View Shipments
                        </p>

                        <p class="text-gray-500 text-xs mt-1">
                            Browse shipment records
                        </p>

                    </a>

                    <!-- TRACKING -->
                    <a href="{{ route('tracking.index') }}"
                       class="action-card bg-burgundy-900/80 border
                              border-burgundy-700/40 hover:border-burgundy-400/60
                              rounded-xl p-4">

                        <span class="text-burgundy-300 text-xl">⌕</span>

                        <p class="font-medium text-sm mt-3">
                            Track Shipment
                        </p>

                        <p class="text-gray-500 text-xs mt-1">
                            Search tracking number
                        </p>

                    </a>

                    <!-- GLOBAL MAP -->
                    <a href="{{ route('map.index') }}"
                       class="action-card bg-burgundy-900/80 border
                              border-burgundy-700/40 hover:border-burgundy-400/60
                              rounded-xl p-4">

                        <span class="text-burgundy-300 text-xl">◎</span>

                        <p class="font-medium text-sm mt-3">
                            Global Map
                        </p>

                        <p class="text-gray-500 text-xs mt-1">
                            Explore logistics locations
                        </p>

                    </a>

                    <!-- EXCEPTIONS -->
                    <a href="{{ route('exceptions.index') }}"
                       class="action-card bg-burgundy-900/80 border
                              border-burgundy-700/40 hover:border-burgundy-400/60
                              rounded-xl p-4">

                        <span class="text-burgundy-300 text-xl">⚑</span>

                        <p class="font-medium text-sm mt-3">
                            Exceptions
                        </p>

                        <p class="text-gray-500 text-xs mt-1">
                            Review shipment issues
                        </p>

                    </a>

                    <!-- CREATE SHIPMENT -->
                    @if($canManageLogistics)

                        <a href="{{ route('shipments.create') }}"
                           class="action-card bg-burgundy-900/80 border
                                  border-burgundy-700/40 hover:border-burgundy-400/60
                                  rounded-xl p-4">

                            <span class="text-burgundy-300 text-xl">＋</span>

                            <p class="font-medium text-sm mt-3">
                                Create Shipment
                            </p>

                            <p class="text-gray-500 text-xs mt-1">
                                Register a new shipment
                            </p>

                        </a>

                        <!-- CARRIERS -->
                        <a href="{{ route('carriers.index') }}"
                           class="action-card bg-burgundy-900/80 border
                                  border-burgundy-700/40 hover:border-burgundy-400/60
                                  rounded-xl p-4">

                            <span class="text-burgundy-300 text-xl">◇</span>

                            <p class="font-medium text-sm mt-3">
                                Carriers
                            </p>

                            <p class="text-gray-500 text-xs mt-1">
                                View shipping partners
                            </p>

                        </a>

                        <!-- LOCATIONS -->
                        <a href="{{ route('locations.index') }}"
                           class="action-card bg-burgundy-900/80 border
                                  border-burgundy-700/40 hover:border-burgundy-400/60
                                  rounded-xl p-4">

                            <span class="text-burgundy-300 text-xl">⌖</span>

                            <p class="font-medium text-sm mt-3">
                                Locations
                            </p>

                            <p class="text-gray-500 text-xs mt-1">
                                View logistics locations
                            </p>

                        </a>

                    @endif

                    <!-- ADMIN ONLY -->
                    @if($isAdmin)

                        <a href="{{ route('users.index') }}"
                           class="action-card bg-burgundy-900/80 border
                                  border-burgundy-700/40 hover:border-burgundy-400/60
                                  rounded-xl p-4">

                            <span class="text-burgundy-300 text-xl">♙</span>

                            <p class="font-medium text-sm mt-3">
                                User Management
                            </p>

                            <p class="text-gray-500 text-xs mt-1">
                                Manage platform accounts
                            </p>

                        </a>

                        <a href="{{ route('audit-logs.index') }}"
                           class="action-card bg-burgundy-900/80 border
                                  border-burgundy-700/40 hover:border-burgundy-400/60
                                  rounded-xl p-4">

                            <span class="text-burgundy-300 text-xl">≡</span>

                            <p class="font-medium text-sm mt-3">
                                Audit Logs
                            </p>

                            <p class="text-gray-500 text-xs mt-1">
                                Review system activities
                            </p>

                        </a>

                    @endif

                    <!-- NOTIFICATIONS -->
                    <a href="{{ route('notifications.index') }}"
                       class="action-card bg-burgundy-900/80 border
                              border-burgundy-700/40 hover:border-burgundy-400/60
                              rounded-xl p-4">

                        <span class="text-burgundy-300 text-xl">♧</span>

                        <p class="font-medium text-sm mt-3">
                            Notifications
                        </p>

                        <p class="text-gray-500 text-xs mt-1">
                            {{ $unreadCount }} unread notifications
                        </p>

                    </a>

                </div>

            </section>

            <!-- RECENT SHIPMENTS -->
            <section class="glass rounded-2xl overflow-hidden">

                <div class="p-6 flex flex-col sm:flex-row
                            sm:items-center justify-between gap-3
                            border-b border-burgundy-700/30">

                    <div>

                        <h2 class="font-semibold text-lg">
                            Recent Shipments
                        </h2>

                        <p class="text-gray-500 text-xs mt-1">
                            Latest shipment activities
                        </p>

                    </div>

                    <a href="{{ route('shipments.index') }}"
                       class="text-burgundy-300 hover:text-white
                              text-xs font-semibold transition">
                        View All Shipments →
                    </a>

                </div>

                <div class="overflow-x-auto custom-scroll">

                    <table class="w-full text-left text-sm whitespace-nowrap">

                        <thead class="bg-burgundy-900/70 text-gray-500
                                      text-[10px] uppercase tracking-wider">

                            <tr>
                                <th class="px-6 py-4">Tracking Number</th>
                                <th class="px-6 py-4">Carrier</th>
                                <th class="px-6 py-4">Origin</th>
                                <th class="px-6 py-4">Destination</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Action</th>
                            </tr>

                        </thead>

                        <tbody class="divide-y divide-burgundy-700/20">

                            @forelse($recentShipments as $shipment)

                                <tr class="hover:bg-burgundy-700/10 transition">

                                    <td class="px-6 py-5 font-semibold text-burgundy-300">
                                        {{ $shipment->tracking_number }}
                                    </td>

                                    <td class="px-6 py-5 text-gray-300">
                                        {{ $shipment->carrier->name ?? 'N/A' }}
                                    </td>

                                    <td class="px-6 py-5 text-gray-400">
                                        {{ $shipment->originLocation->city ?? 'N/A' }}
                                    </td>

                                    <td class="px-6 py-5 text-gray-400">
                                        {{ $shipment->destinationLocation->city ?? 'N/A' }}
                                    </td>

                                    <td class="px-6 py-5">

                                        @php
                                            $statusColor = match($shipment->status) {
                                                'DELIVERED' => 'bg-green-500/10 text-green-400 border-green-500/20',
                                                'IN_TRANSIT' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                                'PICKED_UP' => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
                                                'BOOKED' => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
                                                default => 'bg-burgundy-500/10 text-burgundy-300 border-burgundy-500/20',
                                            };
                                        @endphp

                                        <span class="inline-flex px-3 py-1.5
                                                     rounded-full text-[10px]
                                                     font-semibold border {{ $statusColor }}">
                                            {{ str_replace('_', ' ', $shipment->status) }}
                                        </span>

                                    </td>

                                    <td class="px-6 py-5">

                                        <a href="{{ route('shipments.show', $shipment) }}"
                                           class="text-burgundy-300 hover:text-white
                                                  font-medium text-xs">
                                            Details →
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6"
                                        class="px-6 py-12 text-center text-gray-500">
                                        No shipments available yet.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>

            <!-- FOOTER -->
            <footer class="py-8 text-center text-[10px]
                           text-gray-600 tracking-wider">
                CARGOTRACE © {{ date('Y') }}.
                GLOBAL SHIPMENT VISIBILITY PLATFORM.
            </footer>

        </div>

    </main>

</div>

<!-- MOBILE SIDEBAR SCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const openButton = document.getElementById('openSidebar');
    const closeButton = document.getElementById('closeSidebar');

    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    openButton?.addEventListener('click', openSidebar);
    closeButton?.addEventListener('click', closeSidebar);
    overlay?.addEventListener('click', closeSidebar);

});
</script>

<!-- WEATHER SEARCH AND PAGINATION -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const cards = Array.from(
        document.querySelectorAll('.weather-pagination-item')
    );

    const search = document.getElementById('weatherSearch');
    const previous = document.getElementById('weatherPrev');
    const next = document.getElementById('weatherNext');
    const pageInfo = document.getElementById('weatherPageInfo');
    const pageNumber = document.getElementById('weatherPageNumber');
    const empty = document.getElementById('weatherEmpty');
    const pagination = document.getElementById('weatherPagination');
    const total = document.getElementById('weatherTotal');

    if (!search || !previous || !next || !total) {
        return;
    }

    const perPage = 6;
    let currentPage = 1;
    let filteredCards = [...cards];

    function renderWeather() {

        const totalItems = filteredCards.length;
        const totalPages = Math.ceil(totalItems / perPage);

        if (currentPage > totalPages) {
            currentPage = Math.max(1, totalPages);
        }

        cards.forEach(card => {
            card.classList.add('hidden');
        });

        const start = (currentPage - 1) * perPage;
        const end = start + perPage;

        filteredCards.slice(start, end).forEach(card => {
            card.classList.remove('hidden');
        });

        total.textContent = totalItems;

        empty.classList.toggle('hidden', totalItems !== 0);
        pagination.classList.toggle('hidden', totalItems === 0);

        if (totalItems === 0) {

            pageInfo.textContent = 'No locations available';
            pageNumber.textContent = '0 / 0';

        } else {

            pageInfo.textContent =
                `Showing ${start + 1}-${Math.min(end, totalItems)} of ${totalItems} locations`;

            pageNumber.textContent =
                `${currentPage} / ${totalPages}`;

        }

        previous.disabled = currentPage <= 1;
        next.disabled = currentPage >= totalPages;

    }

    search.addEventListener('input', function () {

        const keyword = this.value.toLowerCase().trim();

        filteredCards = cards.filter(card => {
            return card.dataset.search.includes(keyword);
        });

        currentPage = 1;
        renderWeather();

    });

    previous.addEventListener('click', function () {

        if (currentPage > 1) {
            currentPage--;
            renderWeather();
        }

    });

    next.addEventListener('click', function () {

        const totalPages = Math.ceil(filteredCards.length / perPage);

        if (currentPage < totalPages) {
            currentPage++;
            renderWeather();
        }

    });

    renderWeather();

});
</script>

<!-- CHART CONFIGURATION -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const chartTextColor = '#A99AA1';
    const chartGridColor = 'rgba(168, 50, 85, 0.12)';

    Chart.defaults.color = chartTextColor;
    Chart.defaults.font.family =
        'Inter, ui-sans-serif, system-ui, sans-serif';

    // SHIPMENT PERFORMANCE
    const trendCanvas = document.getElementById('shipmentTrendChart');

    if (trendCanvas) {

        new Chart(trendCanvas, {
            type: 'line',

            data: {
                labels: @json($shipmentTrendLabels),

                datasets: [{
                    label: 'Shipments',
                    data: @json($shipmentTrendData),
                    borderColor: '#D47791',
                    backgroundColor: 'rgba(168, 50, 85, 0.18)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#D47791',
                    pointBorderColor: '#27121B',
                    pointBorderWidth: 2
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    intersect: false,
                    mode: 'index'
                },

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#1E0D15',
                        borderColor: '#842443',
                        borderWidth: 1,
                        padding: 12,
                        titleColor: '#FFFFFF',
                        bodyColor: '#D47791'
                    }
                },

                scales: {
                    x: {
                        grid: {
                            display: false
                        },

                        ticks: {
                            color: chartTextColor
                        }
                    },

                    y: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0,
                            color: chartTextColor
                        },

                        grid: {
                            color: chartGridColor
                        }
                    }
                }
            }
        });

    }

    // SHIPMENT STATUS
    const statusCanvas = document.getElementById('shipmentStatusChart');

    if (statusCanvas) {

        new Chart(statusCanvas, {
            type: 'doughnut',

            data: {
                labels: @json($shipmentStatusLabels),

                datasets: [{
                    data: @json($shipmentStatusData),

                    backgroundColor: [
                        '#A83255',
                        '#D47791',
                        '#842443',
                        '#641C35',
                        '#4C9B78'
                    ],

                    borderColor: '#27121B',
                    borderWidth: 4,
                    hoverOffset: 8
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',

                plugins: {
                    legend: {
                        position: 'bottom',

                        labels: {
                            color: chartTextColor,
                            padding: 16,
                            usePointStyle: true,
                            pointStyle: 'circle',

                            font: {
                                size: 10
                            }
                        }
                    },

                    tooltip: {
                        backgroundColor: '#1E0D15',
                        borderColor: '#842443',
                        borderWidth: 1,
                        padding: 12
                    }
                }
            }
        });

    }

    // DELIVERY MONITORING
    const deliveryCanvas =
        document.getElementById('deliveryMonitoringChart');

    if (deliveryCanvas) {

        new Chart(deliveryCanvas, {
            type: 'bar',

            data: {
                labels: @json($deliveryMonitoringLabels),

                datasets: [{
                    label: 'Shipments',
                    data: @json($deliveryMonitoringData),

                    backgroundColor: [
                        'rgba(76, 155, 120, 0.85)',
                        'rgba(212, 119, 145, 0.85)',
                        'rgba(234, 135, 65, 0.85)'
                    ],

                    borderRadius: 8,
                    borderSkipped: false,
                    maxBarThickness: 55
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#1E0D15',
                        borderColor: '#842443',
                        borderWidth: 1,
                        padding: 12
                    }
                },

                scales: {
                    x: {
                        grid: {
                            display: false
                        },

                        ticks: {
                            color: chartTextColor
                        }
                    },

                    y: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0,
                            color: chartTextColor
                        },

                        grid: {
                            color: chartGridColor
                        }
                    }
                }
            }
        });

    }

});
</script>

</body>
</html>

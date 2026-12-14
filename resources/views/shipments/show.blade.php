<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipment Details | CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>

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

        .sidebar {
            height: 100vh;
            height: 100dvh;
            overflow: hidden;
        }

        .sidebar-menu {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
            scrollbar-width: thin;
            scrollbar-color: #641C35 #1E0D15;
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: #641C35;
            border-radius: 10px;
        }

        .info-card {
            transition: border-color .2s, transform .2s;
        }

        .info-card:hover {
            border-color: rgba(168, 50, 85, .45);
        }

        .form-input {
            width: 100%;
            background: #1E0D15;
            border: 1px solid rgba(168, 50, 85, .3);
            border-radius: 10px;
            padding: 12px 14px;
            color: white;
            outline: none;
            transition: .2s;
        }

        .form-input:focus {
            border-color: #A83255;
            box-shadow: 0 0 0 2px rgba(168, 50, 85, .15);
        }

        .form-input option {
            background: #1E0D15;
        }

        .timeline-line {
            border-left: 2px solid rgba(168, 50, 85, .35);
        }

        #sidebarOverlay {
            display: none;
        }

        #sidebarOverlay.active {
            display: block;
        }
    </style>
</head>

<body class="min-h-screen text-white">

@php
    $user = auth()->user();
    $role = $user->role;

    $unreadCount = $unreadNotifications
        ?? $user->unreadNotifications()->count();

    $isAdmin = $role === 'administrator';
    $canManageLogistics = in_array($role, ['administrator', 'operator']);

    $statusStyles = [
        'CREATED' => 'bg-burgundy-500/10 text-burgundy-300 border-burgundy-500/20',
        'BOOKED' => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
        'PICKED_UP' => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
        'IN_TRANSIT' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
        'DELIVERED' => 'bg-green-500/10 text-green-400 border-green-500/20',
    ];

    $currentStatusStyle = $statusStyles[$shipment->status]
        ?? 'bg-gray-500/10 text-gray-400 border-gray-500/20';

    $nextStatuses = [
        'CREATED' => 'BOOKED',
        'BOOKED' => 'PICKED_UP',
        'PICKED_UP' => 'IN_TRANSIT',
        'IN_TRANSIT' => 'DELIVERED',
    ];
@endphp

<div id="sidebarOverlay"
     onclick="closeSidebar()"
     class="fixed inset-0 bg-black/70 z-40 lg:hidden">
</div>

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside id="sidebar"
           class="sidebar fixed top-0 bottom-0 left-0 z-50 w-72 lg:w-64
                  flex flex-col bg-burgundy-900 border-r border-burgundy-700/40
                  transform -translate-x-full lg:translate-x-0 transition-transform duration-300">

        <div class="px-7 py-7 border-b border-burgundy-700/30 shrink-0">

            <div class="flex items-center justify-between">
                <a href="{{ route('dashboard') }}"
                   class="text-2xl font-bold tracking-tight">
                    Cargo<span class="text-burgundy-400">Trace</span>
                </a>

                <button onclick="closeSidebar()"
                        class="lg:hidden text-gray-400 hover:text-white text-2xl">
                    &times;
                </button>
            </div>

            <p class="text-xs text-gray-500 mt-2 tracking-widest uppercase">
                Logistics Platform
            </p>
        </div>

        <div class="sidebar-menu px-5 py-6">

            <p class="text-[10px] font-semibold text-gray-500 tracking-[2px] uppercase px-3 mb-3">
                Main Menu
            </p>

            <nav class="space-y-1">

                <a href="{{ route('dashboard') }}" class="nav-link">
                    <span>▦</span>
                    Dashboard
                </a>

                <a href="{{ route('shipments.index') }}" class="nav-link nav-active">
                    <span>▤</span>
                    Shipments
                </a>

                <a href="{{ route('tracking.index') }}" class="nav-link">
                    <span>⌕</span>
                    Public Tracking
                </a>

                <a href="{{ route('map.index') }}" class="nav-link">
                    <span>◎</span>
                    Global Map
                </a>

                <a href="{{ route('exceptions.index') }}" class="nav-link">
                    <span>⚑</span>
                    Exceptions
                </a>

                <a href="{{ route('notifications.index') }}"
                   class="nav-link justify-between">

                    <span class="flex items-center gap-3">
                        <span>♧</span>
                        Notifications
                    </span>

                    @if($unreadCount > 0)
                        <span class="min-w-5 h-5 px-1 rounded-full bg-red-500 text-white text-[10px] font-bold flex items-center justify-center">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </a>

            </nav>

            @if($canManageLogistics)

                <p class="text-[10px] font-semibold text-gray-500 tracking-[2px] uppercase px-3 mt-9 mb-3">
                    Logistics Management
                </p>

                <nav class="space-y-1">

                    <a href="{{ route('carriers.index') }}" class="nav-link">
                        <span>◇</span>
                        Carriers
                    </a>

                    <a href="{{ route('locations.index') }}" class="nav-link">
                        <span>⌖</span>
                        Locations
                    </a>

                </nav>

            @endif

            @if($isAdmin)

                <p class="text-[10px] font-semibold text-gray-500 tracking-[2px] uppercase px-3 mt-9 mb-3">
                    Administration
                </p>

                <nav class="space-y-1">

                    <a href="{{ route('users.index') }}" class="nav-link">
                        <span>♙</span>
                        User Management
                    </a>

                    <a href="{{ route('audit-logs.index') }}" class="nav-link">
                        <span>≡</span>
                        Audit Logs
                    </a>

                </nav>

            @endif

        </div>

        <!-- USER PROFILE -->
        <div class="p-5 border-t border-burgundy-700/30 shrink-0">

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
                        class="w-full text-left px-4 py-2.5 rounded-lg text-sm text-gray-400 hover:bg-red-500/10 hover:text-red-400 transition">
                    ↪ Sign Out
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 lg:ml-64 min-w-0">

        <!-- HEADER -->
        <header class="min-h-20 px-5 md:px-9 py-4 flex items-center justify-between gap-4 border-b border-burgundy-700/30 bg-burgundy-900/70">

            <div class="flex items-center gap-3 min-w-0">

                <button onclick="openSidebar()"
                        class="lg:hidden w-10 h-10 rounded-xl bg-burgundy-800 border border-burgundy-700/40 flex items-center justify-center text-xl shrink-0">
                    ☰
                </button>

                <div class="min-w-0">
                    <p class="text-xs text-gray-500">
                        Workspace / Shipments / Details
                    </p>

                    <h2 class="font-semibold text-lg mt-1">
                        Shipment Details
                    </h2>
                </div>

            </div>

            <div class="flex items-center gap-3">

                <x-notification-bell />

                <div class="hidden sm:block text-right">
                    <p class="text-sm font-medium">{{ $user->name }}</p>

                    <p class="text-[11px] text-burgundy-300 capitalize">
                        {{ $role }}
                    </p>
                </div>

                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-burgundy-500 to-burgundy-700 flex items-center justify-center font-bold shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

            </div>

        </header>

        <!-- PAGE CONTENT -->
        <div class="p-5 md:p-9 max-w-[1500px] mx-auto">

            <!-- ALERTS -->
            @if(session('success'))
                <div class="bg-green-900/30 border border-green-700/40 text-green-300 rounded-xl p-4 mb-6 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-900/30 border border-red-700/40 text-red-300 rounded-xl p-4 mb-6 text-sm">
                    <p class="font-semibold mb-2">Please check the following errors:</p>

                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- PAGE TITLE -->
            <section class="mb-9">

                <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-5">

                    <div>
                        <p class="text-burgundy-300 text-xs font-semibold tracking-[3px] uppercase">
                            Shipment Details
                        </p>

                        <h1 class="text-3xl md:text-4xl font-bold mt-3 tracking-tight">
                            Shipment Overview
                        </h1>

                        <div class="flex flex-wrap items-center gap-3 mt-4">

                            <span class="text-gray-400 text-sm">
                                Tracking Number:
                            </span>

                            <span class="text-burgundy-300 font-semibold text-sm">
                                {{ $shipment->tracking_number }}
                            </span>

                            <span class="inline-flex px-3 py-1 rounded-full text-[10px] font-semibold border {{ $currentStatusStyle }}">
                                {{ str_replace('_', ' ', $shipment->status) }}
                            </span>

                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3">

                        <a href="{{ route('shipments.index') }}"
                           class="px-5 py-3 rounded-xl border border-burgundy-700/50 text-gray-300 hover:bg-burgundy-800 text-sm transition">
                            ← Back to Shipments
                        </a>

                        @if(in_array($role, ['administrator', 'operator']))

                            <a href="{{ route('shipments.edit', $shipment) }}"
                               class="bg-burgundy-600 hover:bg-burgundy-500 px-5 py-3 rounded-xl text-sm font-semibold transition">
                                Edit Shipment
                            </a>

                            <form action="{{ route('shipments.destroy', $shipment) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this shipment?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="bg-red-600/90 hover:bg-red-500 px-5 py-3 rounded-xl text-sm font-semibold transition">
                                    Delete
                                </button>

                            </form>

                        @endif

                    </div>

                </div>

            </section>

            <!-- SHIPMENT STATUS -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-9">

                <div class="glass rounded-2xl p-6 md:col-span-2">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-gray-400 text-xs">
                                Current Shipment Status
                            </p>

                            <h2 class="text-2xl font-bold mt-3">
                                {{ str_replace('_', ' ', $shipment->status) }}
                            </h2>

                            <p class="text-gray-500 text-xs mt-3">
                                Created {{ $shipment->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center text-2xl">
                            ▤
                        </div>

                    </div>

                </div>

                <div class="glass rounded-2xl p-6">

                    <p class="text-gray-400 text-xs">
                        Shipment Weight
                    </p>

                    <h2 class="text-3xl font-bold mt-5">
                        {{ number_format($shipment->weight, 2) }}
                        <span class="text-base text-gray-400">kg</span>
                    </h2>

                    <p class="text-gray-500 text-xs mt-2">
                        Total shipment weight
                    </p>

                </div>

            </section>

            <!-- SHIPPING INFORMATION -->
            <section class="mb-9">

                <div class="mb-5">
                    <h2 class="font-semibold text-lg">
                        Shipment Information
                    </h2>

                    <p class="text-gray-500 text-xs mt-1">
                        Shipping details, route and recipient information
                    </p>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">

                    <!-- SHIPPING INFORMATION -->
                    <div class="glass info-card rounded-2xl p-6">

                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center">
                                ◇
                            </div>

                            <div>
                                <h3 class="font-semibold">
                                    Shipping Information
                                </h3>

                                <p class="text-gray-500 text-xs mt-1">
                                    Carrier and delivery route
                                </p>
                            </div>
                        </div>

                        <div class="space-y-5 text-sm">

                            <div>
                                <p class="text-gray-500 text-xs">Carrier</p>

                                <p class="text-white mt-1 font-medium">
                                    {{ $shipment->carrier->name ?? 'N/A' }}
                                </p>
                            </div>

                            <div class="border-t border-burgundy-700/30 pt-4">
                                <p class="text-gray-500 text-xs">Origin</p>

                                <p class="text-white mt-1 font-medium">
                                    {{ $shipment->originLocation->name ?? 'N/A' }}
                                </p>

                                <p class="text-gray-400 text-xs mt-1">
                                    {{ $shipment->originLocation->city ?? '' }}
                                    {{ $shipment->originLocation->country ?? '' }}
                                </p>
                            </div>

                            <div class="border-t border-burgundy-700/30 pt-4">
                                <p class="text-gray-500 text-xs">Destination</p>

                                <p class="text-white mt-1 font-medium">
                                    {{ $shipment->destinationLocation->name ?? 'N/A' }}
                                </p>

                                <p class="text-gray-400 text-xs mt-1">
                                    {{ $shipment->destinationLocation->city ?? '' }}
                                    {{ $shipment->destinationLocation->country ?? '' }}
                                </p>
                            </div>

                            <div class="border-t border-burgundy-700/30 pt-4">
                                <p class="text-gray-500 text-xs">Shipping Cost</p>

                                <p class="text-burgundy-300 mt-1 font-semibold">
                                    {{ $shipment->currency_code ?? 'IDR' }}
                                    {{ number_format($shipment->shipping_cost, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="border-t border-burgundy-700/30 pt-4">
                                <p class="text-gray-500 text-xs">Estimated Delivery</p>

                                <p class="text-white mt-1">
                                    {{ $shipment->estimated_delivery_at?->format('d M Y, H:i') ?? 'Not specified' }}
                                </p>
                            </div>

                            <div class="border-t border-burgundy-700/30 pt-4">
                                <p class="text-gray-500 text-xs">Actual Delivery</p>

                                <p class="text-white mt-1">
                                    {{ $shipment->actual_delivery_at?->format('d M Y, H:i') ?? 'Not delivered yet' }}
                                </p>
                            </div>

                        </div>

                    </div>

                    <!-- RECIPIENT INFORMATION -->
                    <div class="glass info-card rounded-2xl p-6">

                        <div class="flex items-center gap-3 mb-6">

                            <div class="w-10 h-10 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center">
                                ♙
                            </div>

                            <div>
                                <h3 class="font-semibold">
                                    Recipient Information
                                </h3>

                                <p class="text-gray-500 text-xs mt-1">
                                    Delivery recipient details
                                </p>
                            </div>

                        </div>

                        <div class="space-y-5 text-sm">

                            <div>
                                <p class="text-gray-500 text-xs">Recipient Name</p>

                                <p class="text-white mt-1 font-medium">
                                    {{ $shipment->recipient_name }}
                                </p>
                            </div>

                            <div class="border-t border-burgundy-700/30 pt-4">
                                <p class="text-gray-500 text-xs">Phone Number</p>

                                <p class="text-white mt-1">
                                    {{ $shipment->recipient_phone ?? 'Not provided' }}
                                </p>
                            </div>

                            <div class="border-t border-burgundy-700/30 pt-4">
                                <p class="text-gray-500 text-xs">Delivery Address</p>

                                <p class="text-white mt-1 leading-relaxed">
                                    {{ $shipment->recipient_address ?? 'Not provided' }}
                                </p>
                            </div>

                            <div class="border-t border-burgundy-700/30 pt-4">
                                <p class="text-gray-500 text-xs">Additional Notes</p>

                                <p class="text-gray-300 mt-1 leading-relaxed">
                                    {{ $shipment->notes ?? 'No additional notes' }}
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

            </section>

            @if(in_array($role, ['administrator', 'operator']))

                <!-- UPDATE TRACKING STATUS -->
                <section class="glass rounded-2xl p-6 mb-9">

                    <div class="flex items-center gap-3 mb-2">

                        <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center">
                            ➜
                        </div>

                        <div>
                            <h2 class="text-lg font-semibold">
                                Update Tracking Status
                            </h2>

                            <p class="text-gray-500 text-xs mt-1">
                                Record the latest shipment progress and location
                            </p>
                        </div>

                    </div>

                    @if($shipment->status !== 'DELIVERED')

                        <form action="{{ route('shipments.tracking.store', $shipment) }}"
                              method="POST"
                              class="space-y-5 mt-6">

                            @csrf

                            <div>
                                <label class="block text-gray-300 text-xs font-medium mb-2">
                                    New Status
                                </label>

                                <select name="status" required class="form-input">
                                    @if(isset($nextStatuses[$shipment->status]))
                                        <option value="{{ $nextStatuses[$shipment->status] }}">
                                            {{ str_replace('_', ' ', $nextStatuses[$shipment->status]) }}
                                        </option>
                                    @endif
                                </select>
                            </div>

                            <div>
                                <label class="block text-gray-300 text-xs font-medium mb-2">
                                    Current Location
                                </label>

                                <select name="location_id" required class="form-input">
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}">
                                            {{ $location->name }} - {{ $location->country }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-gray-300 text-xs font-medium mb-2">
                                    Tracking Description
                                </label>

                                <textarea name="description"
                                          rows="3"
                                          required
                                          placeholder="Describe the latest shipment progress..."
                                          class="form-input resize-y"></textarea>
                            </div>

                            <button type="submit"
                                    class="bg-burgundy-600 hover:bg-burgundy-500 px-6 py-3 rounded-xl font-semibold text-sm transition">
                                Update Tracking
                            </button>

                        </form>

                    @else

                        <div class="mt-6 bg-green-500/10 border border-green-500/20 rounded-xl p-4">
                            <p class="text-green-400 text-sm">
                                ✓ This shipment has been successfully delivered.
                            </p>
                        </div>

                    @endif

                </section>

                <!-- REPORT SHIPMENT EXCEPTION -->
                <section class="glass rounded-2xl p-6 mb-9">

                    <div class="flex items-center gap-3 mb-2">

                        <div class="w-10 h-10 rounded-xl bg-red-500/10 text-red-400 flex items-center justify-center">
                            ⚑
                        </div>

                        <div>
                            <h2 class="text-lg font-semibold">
                                Report Shipment Exception
                            </h2>

                            <p class="text-gray-500 text-xs mt-1">
                                Report problems or unexpected shipment events
                            </p>
                        </div>

                    </div>

                    <form action="{{ route('exceptions.store', $shipment) }}"
                          method="POST"
                          class="space-y-5 mt-6">

                        @csrf

                        <div>
                            <label class="block text-gray-300 text-xs font-medium mb-2">
                                Exception Type
                            </label>

                            <select name="exception_type" required class="form-input">
                                <option value="">Select exception type</option>
                                <option value="Shipment Delay">Shipment Delay</option>
                                <option value="Damaged Package">Damaged Package</option>
                                <option value="Address Issue">Address Issue</option>
                                <option value="Failed Delivery">Failed Delivery</option>
                                <option value="Lost Shipment">Lost Shipment</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-300 text-xs font-medium mb-2">
                                Severity
                            </label>

                            <select name="severity" required class="form-input">
                                <option value="LOW">Low</option>
                                <option value="MEDIUM" selected>Medium</option>
                                <option value="HIGH">High</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-300 text-xs font-medium mb-2">
                                Description
                            </label>

                            <textarea name="description"
                                      rows="3"
                                      required
                                      maxlength="1000"
                                      placeholder="Describe the shipment problem..."
                                      class="form-input resize-y"></textarea>
                        </div>

                        <button type="submit"
                                class="bg-red-600 hover:bg-red-500 px-6 py-3 rounded-xl font-semibold text-sm transition">
                            Report Exception
                        </button>

                    </form>

                </section>

            @endif

            <!-- REPORTED EXCEPTIONS -->
            <section class="glass rounded-2xl p-6 mb-9">

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">

                    <div>
                        <h2 class="text-lg font-semibold">
                            Reported Exceptions
                        </h2>

                        <p class="text-gray-500 text-xs mt-1">
                            Issues associated with this shipment
                        </p>
                    </div>

                    <a href="{{ route('exceptions.index') }}"
                       class="text-burgundy-300 hover:text-white text-xs font-semibold transition">
                        View All Exceptions →
                    </a>

                </div>

                @forelse($shipment->exceptions as $exception)

                    <div class="border border-burgundy-700/30 bg-burgundy-900/40 rounded-xl p-5 mb-4 last:mb-0">

                        <div class="flex flex-col md:flex-row md:justify-between gap-4">

                            <div class="min-w-0">

                                <h3 class="font-semibold text-red-400">
                                    {{ $exception->exception_type }}
                                </h3>

                                <p class="text-gray-300 text-sm mt-2 leading-relaxed">
                                    {{ $exception->description }}
                                </p>

                                <p class="text-gray-500 text-xs mt-3">
                                    Reported:
                                    {{ $exception->reported_at?->format('d M Y, H:i') ?? 'N/A' }}
                                </p>

                            </div>

                            <div class="flex flex-wrap md:flex-col gap-2 md:items-end text-xs">

                                <span class="px-3 py-1.5 rounded-full bg-orange-500/10 text-orange-400 border border-orange-500/20">
                                    Severity: {{ $exception->severity }}
                                </span>

                                <span class="px-3 py-1.5 rounded-full bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                    Status: {{ $exception->status }}
                                </span>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="text-center py-10">

                        <div class="w-12 h-12 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center mx-auto text-xl">
                            ⚑
                        </div>

                        <p class="text-gray-400 text-sm mt-3">
                            No exceptions reported for this shipment.
                        </p>

                    </div>

                @endforelse

            </section>

            <!-- TRACKING HISTORY -->
            <section class="glass rounded-2xl p-6">

                <div class="mb-8">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center">
                            ◷
                        </div>

                        <div>
                            <h2 class="text-lg font-semibold">
                                Tracking History
                            </h2>

                            <p class="text-gray-500 text-xs mt-1">
                                Complete shipment movement timeline
                            </p>
                        </div>

                    </div>

                </div>

                @forelse($shipment->trackingEvents as $event)

                    <div class="relative timeline-line ml-3 pl-7 pb-8 last:pb-0">

                        <div class="absolute w-4 h-4 bg-burgundy-400 border-4 border-burgundy-800 rounded-full -left-[9px] top-0"></div>

                        <div class="bg-burgundy-900/50 border border-burgundy-700/30 rounded-xl p-5">

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                                <div>
                                    <span class="inline-flex px-3 py-1.5 rounded-full text-[10px] font-semibold border {{ $statusStyles[$event->status] ?? 'bg-gray-500/10 text-gray-400 border-gray-500/20' }}">
                                        {{ str_replace('_', ' ', $event->status) }}
                                    </span>
                                </div>

                                <p class="text-gray-500 text-xs">
                                    {{ $event->event_time->format('d M Y, H:i') }}
                                </p>

                            </div>

                            <p class="text-gray-300 text-sm mt-4 leading-relaxed">
                                {{ $event->description }}
                            </p>

                            @if($event->location)

                                <div class="flex items-center gap-2 mt-4 text-burgundy-300 text-xs">
                                    <span>◎</span>

                                    <span>
                                        {{ $event->location->name }},
                                        {{ $event->location->country }}
                                    </span>
                                </div>

                            @endif

                        </div>

                    </div>

                @empty

                    <div class="text-center py-12">

                        <div class="w-14 h-14 rounded-2xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center mx-auto text-2xl">
                            ◷
                        </div>

                        <p class="font-semibold text-sm mt-4">
                            No Tracking History
                        </p>

                        <p class="text-gray-500 text-xs mt-2">
                            No tracking events have been recorded yet.
                        </p>

                    </div>

                @endforelse

            </section>

            <footer class="py-8 text-center text-[10px] text-gray-600 tracking-wider">
                CARGOTRACE © {{ date('Y') }}. GLOBAL SHIPMENT VISIBILITY PLATFORM.
            </footer>

        </div>

    </main>

</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.add('active');
        document.body.classList.add('overflow-hidden');
    }

    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.remove('active');
        document.body.classList.remove('overflow-hidden');
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });
</script>

</body>
</html>

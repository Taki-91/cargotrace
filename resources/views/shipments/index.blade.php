<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipments | CargoTrace</title>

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

        .stat-card {
            transition: transform .2s, border-color .2s;
        }

        .stat-card:hover {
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

        .filter-input {
            width: 100%;
            background: #160B10;
            border: 1px solid #3D1727;
            border-radius: 10px;
            padding: 12px 14px;
            color: #fff;
            font-size: 13px;
            outline: none;
            transition: .2s;
        }

        .filter-input:focus {
            border-color: #A83255;
            box-shadow: 0 0 0 2px rgba(168, 50, 85, .12);
        }

        .filter-input::placeholder {
            color: #74616A;
        }

        .filter-input option {
            background: #27121B;
            color: white;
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
    </style>
</head>

<body class="min-h-screen text-white">

@php
    $user = auth()->user();
    $role = $user->role;

    $isAdmin = $role === 'administrator';
    $canViewLogistics = in_array($role, ['administrator', 'operator']);

    $unreadCount = $unreadNotifications ?? $user->unreadNotifications()->count();

    $statusStyles = [
        'CREATED' => 'bg-burgundy-500/10 text-burgundy-300 border-burgundy-500/20',
        'BOOKED' => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
        'PICKED_UP' => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
        'IN_TRANSIT' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
        'DELIVERED' => 'bg-green-500/10 text-green-400 border-green-500/20',
    ];
@endphp

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="sidebar hidden lg:flex w-64 flex-col fixed top-0 bottom-0 left-0 bg-burgundy-900 border-r border-burgundy-700/40 z-40">

        <div class="px-7 py-7 border-b border-burgundy-700/30 shrink-0">
            <a href="{{ route('dashboard') }}" class="text-2xl font-bold tracking-tight">
                Cargo<span class="text-burgundy-400">Trace</span>
            </a>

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

                <a href="{{ route('notifications.index') }}" class="nav-link justify-between">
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

            @if($canViewLogistics)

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
        <header class="h-20 px-5 md:px-9 flex items-center justify-between border-b border-burgundy-700/30 bg-burgundy-900/70">

            <div>
                <p class="text-xs text-gray-500">Workspace / Management</p>
                <h2 class="font-semibold text-lg mt-1">Shipments</h2>
            </div>

            <div class="flex items-center gap-4">

                <x-notification-bell />

                <div class="hidden sm:block text-right">
                    <p class="text-sm font-medium">{{ $user->name }}</p>
                    <p class="text-[11px] text-burgundy-300 capitalize">
                        {{ $role }}
                    </p>
                </div>

                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-burgundy-500 to-burgundy-700 flex items-center justify-center font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <form action="{{ route('logout') }}" method="POST" class="lg:hidden">
                    @csrf
                    <button type="submit" class="text-xs text-red-400">
                        Logout
                    </button>
                </form>

            </div>

        </header>

        <!-- PAGE CONTENT -->
        <div class="p-5 md:p-9 max-w-[1500px] mx-auto">

            <!-- TITLE -->
            <section class="mb-9">

                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">

                    <div>
                        <p class="text-burgundy-300 text-xs font-semibold tracking-[3px] uppercase">
                            Logistics Operations
                        </p>

                        <h1 class="text-3xl md:text-4xl font-bold mt-3 tracking-tight">
                            Shipment Management
                        </h1>

                        <p class="text-gray-500 text-sm mt-3">
                            Manage and monitor all shipment activities.
                        </p>
                    </div>

                    @if($canViewLogistics)
                        <a href="{{ route('shipments.create') }}"
                            class="inline-flex items-center justify-center gap-2 bg-burgundy-600 hover:bg-burgundy-500 px-5 py-3 rounded-xl text-sm font-semibold transition shadow-lg shadow-burgundy-950/40">
                            <span class="text-lg">+</span>
                            Create Shipment
                        </a>
                    @endif

                </div>

            </section>

            @if(session('success'))
                <div class="bg-green-900/30 border border-green-700/40 text-green-300 rounded-xl p-4 mb-6 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- STATISTICS -->
            <section class="mb-9">

                <div class="mb-5">
                    <h2 class="font-semibold text-lg">Shipment Overview</h2>
                    <p class="text-gray-500 text-xs mt-1">
                        Current shipment records
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

                    <div class="glass stat-card rounded-2xl p-5">
                        <div class="flex justify-between items-center">
                            <p class="text-gray-400 text-xs">Total Shipments</p>
                            <span class="w-9 h-9 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center">▤</span>
                        </div>

                        <h3 class="text-3xl font-bold mt-5">
                            {{ $shipments->total() }}
                        </h3>

                        <p class="text-gray-500 text-xs mt-2">
                            Matching shipment records
                        </p>
                    </div>

                    <div class="glass stat-card rounded-2xl p-5">
                        <div class="flex justify-between items-center">
                            <p class="text-gray-400 text-xs">Displayed Records</p>
                            <span class="w-9 h-9 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center">◷</span>
                        </div>

                        <h3 class="text-3xl font-bold mt-5">
                            {{ $shipments->count() }}
                        </h3>

                        <p class="text-gray-500 text-xs mt-2">
                            Records on this page
                        </p>
                    </div>

                    <div class="glass stat-card rounded-2xl p-5">
                        <div class="flex justify-between items-center">
                            <p class="text-gray-400 text-xs">Current Page</p>
                            <span class="w-9 h-9 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center">▦</span>
                        </div>

                        <h3 class="text-3xl font-bold mt-5">
                            {{ $shipments->currentPage() }}
                        </h3>

                        <p class="text-gray-500 text-xs mt-2">
                            Of {{ $shipments->lastPage() }} pages
                        </p>
                    </div>

                </div>

            </section>

            <!-- SHIPMENT TABLE -->
            <section class="glass rounded-2xl overflow-hidden">

                <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-burgundy-700/30">

                    <div>
                        <h2 class="font-semibold text-lg">Shipment Records</h2>
                        <p class="text-gray-500 text-xs mt-1">
                            Overview of registered shipment activities
                        </p>
                    </div>

                    <span class="text-[10px] tracking-wider uppercase text-burgundy-300 border border-burgundy-600/40 px-3 py-1.5 rounded-full">
                        {{ $shipments->total() }} Records
                    </span>

                </div>

                <!-- SEARCH & FILTER -->
                <div class="p-6 border-b border-burgundy-700/30 bg-burgundy-900/20">

                    <div class="mb-4">
                        <h3 class="text-sm font-semibold">Search & Filter</h3>
                        <p class="text-xs text-gray-500 mt-1">
                            Find shipments by tracking number, recipient, status, or carrier.
                        </p>
                    </div>

                    <form action="{{ route('shipments.index') }}" method="GET">

                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

                            <div class="xl:col-span-2">
                                <label class="block text-xs text-gray-400 mb-2">
                                    Search Shipment
                                </label>

                                <input
                                    type="text"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Tracking number or recipient name..."
                                    class="filter-input"
                                >
                            </div>

                            <div>
                                <label class="block text-xs text-gray-400 mb-2">
                                    Shipment Status
                                </label>

                                <select name="status" class="filter-input">
                                    <option value="">All Statuses</option>

                                    <option value="CREATED" {{ request('status') === 'CREATED' ? 'selected' : '' }}>Created</option>
                                    <option value="BOOKED" {{ request('status') === 'BOOKED' ? 'selected' : '' }}>Booked</option>
                                    <option value="PICKED_UP" {{ request('status') === 'PICKED_UP' ? 'selected' : '' }}>Picked Up</option>
                                    <option value="IN_TRANSIT" {{ request('status') === 'IN_TRANSIT' ? 'selected' : '' }}>In Transit</option>
                                    <option value="DELIVERED" {{ request('status') === 'DELIVERED' ? 'selected' : '' }}>Delivered</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs text-gray-400 mb-2">
                                    Carrier
                                </label>

                                <select name="carrier_id" class="filter-input">
                                    <option value="">All Carriers</option>

                                    @foreach($carriers as $carrier)
                                        <option
                                            value="{{ $carrier->id }}"
                                            {{ (string) request('carrier_id') === (string) $carrier->id ? 'selected' : '' }}
                                        >
                                            {{ $carrier->name }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                        </div>

                        <div class="flex flex-wrap items-center gap-3 mt-5">

                            <button type="submit"
                                class="bg-burgundy-600 hover:bg-burgundy-500 px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                                Search Shipments
                            </button>

                            <a href="{{ route('shipments.index') }}"
                                class="bg-burgundy-800 hover:bg-burgundy-700 border border-burgundy-700 px-5 py-2.5 rounded-lg text-sm text-gray-300 transition">
                                Reset Filter
                            </a>

                            @if(request()->filled('search') || request()->filled('status') || request()->filled('carrier_id'))
                                <span class="text-xs text-burgundy-300">
                                    Active filters applied
                                </span>
                            @endif

                        </div>

                    </form>

                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto custom-scroll">

                    <table class="w-full text-left text-sm whitespace-nowrap">

                        <thead class="bg-burgundy-900/70 text-gray-500 text-[10px] uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4">Tracking Number</th>
                                <th class="px-6 py-4">Carrier</th>
                                <th class="px-6 py-4">Origin</th>
                                <th class="px-6 py-4">Destination</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-burgundy-700/20">

                            @forelse($shipments as $shipment)

                                <tr class="hover:bg-burgundy-700/10 transition">

                                    <td class="px-6 py-5">
                                        <p class="font-semibold text-burgundy-300">
                                            {{ $shipment->tracking_number }}
                                        </p>

                                        <p class="text-[10px] text-gray-600 mt-1">
                                            Shipment #{{ $shipment->id }}
                                        </p>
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
                                        <span class="inline-flex px-3 py-1.5 rounded-full text-[10px] font-semibold border {{ $statusStyles[$shipment->status] ?? 'bg-gray-500/10 text-gray-400 border-gray-500/20' }}">
                                            {{ str_replace('_', ' ', $shipment->status) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-5 text-right">
                                        <a href="{{ route('shipments.show', $shipment) }}"
                                            class="text-burgundy-300 hover:text-white font-medium text-xs transition">
                                            View Details →
                                        </a>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">

                                        <div class="w-14 h-14 rounded-2xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center mx-auto text-2xl">
                                            ▤
                                        </div>

                                        <p class="font-semibold text-sm mt-4">
                                            No Shipments Found
                                        </p>

                                        <p class="text-gray-500 text-xs mt-2">
                                            No shipment records match your search or filter.
                                        </p>

                                        <a href="{{ route('shipments.index') }}"
                                            class="inline-block mt-4 text-xs text-burgundy-300 hover:text-white">
                                            Clear all filters
                                        </a>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- PAGINATION -->
                <div class="p-6 border-t border-burgundy-700/30">
                    {{ $shipments->links() }}
                </div>

            </section>

            <footer class="py-8 text-center text-[10px] text-gray-600 tracking-wider">
                CARGOTRACE © {{ date('Y') }}. GLOBAL SHIPMENT VISIBILITY PLATFORM.
            </footer>

        </div>

    </main>

</div>

</body>
</html>

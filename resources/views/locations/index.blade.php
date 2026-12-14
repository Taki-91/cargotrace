<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Location Management | CargoTrace</title>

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
            font-family: Inter, sans-serif;
            background: #160B10;
        }

        .glass {
            background: rgba(39, 18, 27, .88);
            border: 1px solid rgba(168, 50, 85, .18);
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
            background: rgba(100, 28, 53, .25);
            color: white;
        }

        .nav-active {
            background: linear-gradient(100deg, #641C35, #842443);
            color: white;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-thumb {
            background: #641C35;
            border-radius: 10px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination svg {
            width: 16px;
            height: 16px;
        }

        .pagination p {
            color: #A99AA1;
            font-size: 12px;
        }

        .pagination span,
        .pagination a {
            color: #D6C8CE;
        }

        .pagination a:hover {
            color: white;
        }
    </style>
</head>

<body class="min-h-screen text-white">

@php
    $user = auth()->user();
    $role = $user->role;

    $isAdmin = $role === 'administrator';
    $canViewLogistics = in_array($role, ['administrator', 'operator']);
@endphp

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="hidden lg:flex w-64 flex-col fixed inset-y-0 left-0 bg-burgundy-900 border-r border-burgundy-700/40 z-30">

        <div class="h-20 flex items-center px-7 border-b border-burgundy-700/40">
            <div>
                <h1 class="text-xl font-bold tracking-wide">
                    Cargo<span class="text-burgundy-400">Trace</span>
                </h1>
                <p class="text-[10px] text-gray-500 tracking-widest uppercase mt-1">
                    Logistics Platform
                </p>
            </div>
        </div>

        <div class="flex-1 px-4 py-6 overflow-y-auto">

            <p class="text-[10px] uppercase tracking-widest text-gray-500 font-semibold px-3 mb-3">
                Main Menu
            </p>

            <nav class="space-y-1">

                <a href="{{ route('dashboard') }}" class="nav-link">
                    <span>▦</span>
                    Dashboard
                </a>

                <a href="{{ route('shipments.index') }}" class="nav-link">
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

                <a href="{{ route('notifications.index') }}" class="nav-link">
                    <span>♧</span>
                    Notifications
                </a>

            </nav>

            @if($canViewLogistics)

                <p class="text-[10px] uppercase tracking-widest text-gray-500 font-semibold px-3 mt-8 mb-3">
                    Logistics Management
                </p>

                <nav class="space-y-1">

                    <a href="{{ route('carriers.index') }}" class="nav-link">
                        <span>◇</span>
                        Carriers
                    </a>

                    <a href="{{ route('locations.index') }}" class="nav-link nav-active">
                        <span>⌖</span>
                        Locations
                    </a>

                </nav>

            @endif

            @if($isAdmin)

                <p class="text-[10px] uppercase tracking-widest text-gray-500 font-semibold px-3 mt-8 mb-3">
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

        <!-- PROFILE -->
        <div class="p-4 border-t border-burgundy-700/40">

            <div class="flex items-center gap-3 mb-4 px-2">

                <div class="w-9 h-9 rounded-full bg-burgundy-600 flex items-center justify-center font-bold text-sm">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <p class="text-sm font-medium truncate">
                        {{ $user->name }}
                    </p>

                    <p class="text-[10px] text-gray-500 capitalize">
                        {{ $role }}
                    </p>
                </div>

            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="w-full text-left text-xs text-gray-400 hover:text-white px-3 py-2 rounded-lg hover:bg-burgundy-800 transition">
                    ↪ Sign Out
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <div class="flex-1 lg:ml-64 min-w-0">

        <!-- TOPBAR -->
        <header class="h-20 bg-burgundy-900/80 border-b border-burgundy-700/30 flex items-center justify-between px-5 md:px-8 sticky top-0 z-20 backdrop-blur-xl">

            <div>
                <p class="text-xs text-gray-500">
                    CargoTrace / Logistics Management / Locations
                </p>

                <h2 class="text-sm font-semibold mt-1">
                    Location Management
                </h2>
            </div>

            <div class="flex items-center gap-4">

                <a href="{{ route('notifications.index') }}"
                   class="text-gray-400 hover:text-white transition text-lg">
                    ♧
                </a>

                <div class="hidden sm:flex items-center gap-2">

                    <div class="w-8 h-8 rounded-full bg-burgundy-600 flex items-center justify-center text-xs font-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <span class="text-xs text-gray-300">
                        {{ $user->name }}
                    </span>

                </div>

            </div>

        </header>

        <!-- PAGE -->
        <main class="p-5 md:p-8 max-w-7xl mx-auto">

            <!-- PAGE HEADING -->
            <div class="flex flex-col md:flex-row justify-between md:items-center gap-4 mb-8">

                <div>

                    <p class="text-burgundy-300 text-[11px] font-semibold tracking-[2px] uppercase">
                        Global Logistics Network
                    </p>

                    <h1 class="text-2xl md:text-3xl font-bold mt-2">
                        Location Management
                    </h1>

                    <p class="text-gray-500 text-sm mt-2">
                        Manage airports, seaports, warehouses, and distribution centers worldwide.
                    </p>

                </div>

                @if($isAdmin)
                    <a href="{{ route('locations.create') }}"
                       class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-burgundy-600 to-burgundy-500 hover:from-burgundy-500 hover:to-burgundy-400 px-5 py-3 rounded-lg text-xs font-semibold shadow-lg shadow-burgundy-950/40 transition">
                        + Add Location
                    </a>
                @else
                    <span class="inline-flex items-center gap-2 border border-burgundy-700/50 bg-burgundy-900/50 px-4 py-3 rounded-lg text-xs text-gray-400">
                        <span>◉</span>
                        Read Only Access
                    </span>
                @endif

            </div>

            <!-- ALERTS -->
            @if(session('success'))
                <div class="bg-green-950/30 border border-green-800/50 text-green-300 rounded-xl p-4 mb-6 text-sm">
                    <div class="flex items-center gap-2">
                        <span>✓</span>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-950/30 border border-red-800/50 text-red-300 rounded-xl p-4 mb-6 text-sm">
                    <div class="flex items-center gap-2">
                        <span>⚠</span>
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            <!-- STATISTICS -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

                <div class="glass rounded-xl p-5">

                    <div class="flex items-center justify-between">
                        <p class="text-xs text-gray-400">Total Locations</p>
                        <span class="text-burgundy-300 text-lg">⌖</span>
                    </div>

                    <h3 class="text-2xl font-bold mt-3 tabular-nums">
                        {{ $locations->total() }}
                    </h3>

                    <p class="text-[11px] text-gray-500 mt-1">
                        Registered network locations
                    </p>

                </div>

                <div class="glass rounded-xl p-5">

                    <div class="flex items-center justify-between">
                        <p class="text-xs text-gray-400">Current Page</p>
                        <span class="text-burgundy-300 text-lg">▤</span>
                    </div>

                    <h3 class="text-2xl font-bold mt-3 tabular-nums">
                        {{ $locations->count() }}
                    </h3>

                    <p class="text-[11px] text-gray-500 mt-1">
                        Locations displayed
                    </p>

                </div>

                <div class="glass rounded-xl p-5">

                    <div class="flex items-center justify-between">
                        <p class="text-xs text-gray-400">Page Information</p>
                        <span class="text-burgundy-300 text-lg">◷</span>
                    </div>

                    <h3 class="text-2xl font-bold mt-3 tabular-nums">
                        {{ $locations->currentPage() }}
                        <span class="text-sm text-gray-500 font-normal">
                            / {{ $locations->lastPage() }}
                        </span>
                    </h3>

                    <p class="text-[11px] text-gray-500 mt-1">
                        Current pagination
                    </p>

                </div>

            </div>

            <!-- LOCATION TABLE -->
            <section class="glass rounded-2xl overflow-hidden">

                <div class="p-5 md:p-6 border-b border-burgundy-700/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">

                    <div>
                        <h2 class="font-semibold text-base">
                            Registered Locations
                        </h2>

                        <p class="text-gray-500 text-xs mt-1">
                            {{ $locations->total() }} locations registered in the network.
                        </p>
                    </div>

                    <div class="text-[11px] text-gray-500">
                        Page {{ $locations->currentPage() }} of {{ $locations->lastPage() }}
                    </div>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-left text-sm min-w-[850px]">

                        <thead class="bg-burgundy-900/70 text-gray-400 text-[11px] uppercase tracking-wider">

                            <tr>
                                <th class="px-6 py-4 font-semibold">Location Name</th>
                                <th class="px-6 py-4 font-semibold">City</th>
                                <th class="px-6 py-4 font-semibold">State / Province</th>
                                <th class="px-6 py-4 font-semibold">Country</th>
                                <th class="px-6 py-4 font-semibold">Coordinates</th>
                                <th class="px-6 py-4 font-semibold">Actions</th>
                            </tr>

                        </thead>

                        <tbody class="divide-y divide-burgundy-700/30">

                            @forelse($locations as $location)

                                <tr class="hover:bg-burgundy-800/30 transition">

                                    <td class="px-6 py-4">

                                        <div class="flex items-center gap-3">

                                            <div class="w-9 h-9 rounded-lg bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center">
                                                ⌖
                                            </div>

                                            <span class="font-semibold text-white">
                                                {{ $location->name }}
                                            </span>

                                        </div>

                                    </td>

                                    <td class="px-6 py-4 text-gray-300">
                                        {{ $location->city }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-400">
                                        {{ $location->state ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-300">
                                        {{ $location->country }}
                                    </td>

                                    <td class="px-6 py-4">

                                        @if($location->latitude !== null && $location->longitude !== null)

                                            <div class="text-burgundy-300 text-xs font-mono whitespace-nowrap">
                                                {{ $location->latitude }},
                                                {{ $location->longitude }}
                                            </div>

                                        @else

                                            <span class="text-gray-600 text-xs">
                                                Not set
                                            </span>

                                        @endif

                                    </td>

                                    <td class="px-6 py-4">

                                        @if($isAdmin)

                                            <div class="flex items-center gap-3">

                                                <a href="{{ route('locations.edit', $location) }}"
                                                   class="text-burgundy-300 hover:text-white text-xs font-medium transition">
                                                    Edit
                                                </a>

                                                <form action="{{ route('locations.destroy', $location) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Delete this location?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="text-red-400 hover:text-red-300 text-xs font-medium transition">
                                                        Delete
                                                    </button>

                                                </form>

                                            </div>

                                        @else

                                            <span class="text-gray-500 text-xs">
                                                View Only
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">

                                        <div class="text-3xl text-gray-600 mb-3">
                                            ⌖
                                        </div>

                                        <p class="text-gray-300 text-sm font-medium">
                                            No locations registered
                                        </p>

                                        <p class="text-gray-500 text-xs mt-2">
                                            Add a location to start building your logistics network.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- PAGINATION -->
                <div class="p-5 md:p-6 border-t border-burgundy-700/40 pagination">
                    {{ $locations->links() }}
                </div>

            </section>

            <footer class="text-center text-[10px] text-gray-600 py-8">
                CargoTrace Logistics Platform · Location Management
            </footer>

        </main>

    </div>

</div>

</body>
</html>

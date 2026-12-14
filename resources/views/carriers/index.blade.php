<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrier Management | CargoTrace</title>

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

        .stat-card {
            background: linear-gradient(145deg, rgba(61, 23, 39, .8), rgba(39, 18, 27, .9));
            border: 1px solid rgba(168, 50, 85, .18);
        }

        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-thumb {
            background: #641C35;
            border-radius: 10px;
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
@endphp

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="sidebar hidden lg:flex w-64 flex-col fixed inset-y-0 left-0 bg-burgundy-900 border-r border-burgundy-700/40 z-30">

        <div class="h-20 flex items-center px-7 border-b border-burgundy-700/40 shrink-0">
            <div>
                <h1 class="text-xl font-bold tracking-wide">
                    Cargo<span class="text-burgundy-400">Trace</span>
                </h1>
                <p class="text-[10px] text-gray-500 tracking-widest uppercase mt-1">
                    Logistics Platform
                </p>
            </div>
        </div>

        <div class="sidebar-menu px-4 py-6">

            <p class="text-[10px] uppercase tracking-widest text-gray-500 font-semibold px-3 mb-3">
                Main Menu
            </p>

            <nav class="space-y-1">

                <a href="{{ route('dashboard') }}" class="nav-link">
                    <span>▦</span> Dashboard
                </a>

                <a href="{{ route('shipments.index') }}" class="nav-link">
                    <span>▤</span> Shipments
                </a>

                <a href="{{ route('tracking.index') }}" class="nav-link">
                    <span>⌕</span> Public Tracking
                </a>

                <a href="{{ route('map.index') }}" class="nav-link">
                    <span>◎</span> Global Map
                </a>

                <a href="{{ route('exceptions.index') }}" class="nav-link">
                    <span>⚑</span> Exceptions
                </a>

                <a href="{{ route('notifications.index') }}" class="nav-link justify-between">
                    <span class="flex items-center gap-3">
                        <span>♧</span> Notifications
                    </span>

                    @if($unreadCount > 0)
                        <span class="min-w-5 h-5 px-1 rounded-full bg-red-500 text-white text-[10px] font-bold flex items-center justify-center">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </a>

            </nav>

            @if($canViewLogistics)

                <p class="text-[10px] uppercase tracking-widest text-gray-500 font-semibold px-3 mt-8 mb-3">
                    Logistics Management
                </p>

                <nav class="space-y-1">

                    <a href="{{ route('carriers.index') }}" class="nav-link nav-active">
                        <span>◇</span> Carriers
                    </a>

                    <a href="{{ route('locations.index') }}" class="nav-link">
                        <span>⌖</span> Locations
                    </a>

                </nav>

            @endif

            @if($isAdmin)

                <p class="text-[10px] uppercase tracking-widest text-gray-500 font-semibold px-3 mt-8 mb-3">
                    Administration
                </p>

                <nav class="space-y-1">

                    <a href="{{ route('users.index') }}" class="nav-link">
                        <span>♙</span> User Management
                    </a>

                    <a href="{{ route('audit-logs.index') }}" class="nav-link">
                        <span>≡</span> Audit Logs
                    </a>

                </nav>

            @endif

        </div>

        <!-- PROFILE -->
        <div class="p-4 border-t border-burgundy-700/40 shrink-0">

            <div class="flex items-center gap-3 mb-4 px-2">

                <div class="w-9 h-9 rounded-full bg-burgundy-600 flex items-center justify-center font-bold text-sm">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <p class="text-sm font-medium truncate">{{ $user->name }}</p>
                    <p class="text-[10px] text-gray-500 capitalize">{{ $role }}</p>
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
                    CargoTrace / Logistics Management / Carriers
                </p>
                <h2 class="text-sm font-semibold mt-1">
                    Carrier Management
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
                    <span class="text-xs text-gray-300">{{ $user->name }}</span>
                </div>

            </div>

        </header>

        <!-- PAGE -->
        <main class="p-5 md:p-8 max-w-7xl mx-auto">

            <!-- PAGE HEADING -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">

                <div>
                    <p class="text-burgundy-300 text-[11px] font-semibold tracking-[2px] uppercase">
                        Logistics Management
                    </p>

                    <h1 class="text-2xl md:text-3xl font-bold mt-2">
                        Carrier Management
                    </h1>

                    <p class="text-gray-500 text-sm mt-2">
                        Manage your shipping and logistics partners.
                    </p>
                </div>

                @if($isAdmin)
                    <a href="{{ route('carriers.create') }}"
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg bg-gradient-to-r from-burgundy-600 to-burgundy-500 hover:from-burgundy-500 hover:to-burgundy-400 text-white text-xs font-semibold shadow-lg shadow-burgundy-950/40 transition">
                        + Add Carrier
                    </a>
                @endif

            </div>

            <!-- ALERTS -->
            @if(session('success'))
                <div class="bg-green-950/30 border border-green-800/50 text-green-300 rounded-xl p-4 mb-6 text-sm">
                    <span class="font-semibold">Success:</span>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-950/30 border border-red-800/50 text-red-300 rounded-xl p-4 mb-6 text-sm">
                    <span class="font-semibold">Error:</span>
                    {{ session('error') }}
                </div>
            @endif

            <!-- STATISTICS -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-7">

                <div class="stat-card rounded-xl p-5">
                    <p class="text-xs text-gray-400">Total Carriers</p>
                    <h3 class="text-2xl font-bold mt-3 tabular-nums">
                        {{ \App\Models\Carrier::count() }}
                    </h3>
                    <p class="text-[11px] text-gray-500 mt-2">
                        Registered logistics partners
                    </p>
                </div>

                <div class="stat-card rounded-xl p-5">
                    <p class="text-xs text-gray-400">Active Carriers</p>
                    <h3 class="text-2xl font-bold mt-3 text-green-400 tabular-nums">
                        {{ \App\Models\Carrier::where('is_active', true)->count() }}
                    </h3>
                    <p class="text-[11px] text-gray-500 mt-2">
                        Currently active partners
                    </p>
                </div>

                <div class="stat-card rounded-xl p-5">
                    <p class="text-xs text-gray-400">Inactive Carriers</p>
                    <h3 class="text-2xl font-bold mt-3 text-red-400 tabular-nums">
                        {{ \App\Models\Carrier::where('is_active', false)->count() }}
                    </h3>
                    <p class="text-[11px] text-gray-500 mt-2">
                        Currently inactive partners
                    </p>
                </div>

            </div>

            <!-- SEARCH & FILTER -->
            <section class="glass rounded-2xl p-5 md:p-6 mb-7">

                <div class="mb-5">
                    <h2 class="font-semibold text-sm">Search & Filter</h2>
                    <p class="text-[11px] text-gray-500 mt-1">
                        Find carriers by name, code, or operational status.
                    </p>
                </div>

                <form action="{{ route('carriers.index') }}" method="GET"
                      class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <div>
                        <label class="block text-xs text-gray-400 mb-2">
                            Carrier Name or Code
                        </label>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search carrier..."
                            class="w-full bg-burgundy-950 border border-burgundy-700/60 rounded-lg px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-burgundy-400">
                    </div>

                    <div>
                        <label class="block text-xs text-gray-400 mb-2">
                            Operational Status
                        </label>

                        <select
                            name="status"
                            class="w-full bg-burgundy-950 border border-burgundy-700/60 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-burgundy-400">

                            <option value="">All Statuses</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="flex items-end gap-2">

                        <button type="submit"
                            class="flex-1 bg-gradient-to-r from-burgundy-600 to-burgundy-500 hover:from-burgundy-500 hover:to-burgundy-400 rounded-lg py-3 text-xs font-semibold transition">
                            Search Carriers
                        </button>

                        <a href="{{ route('carriers.index') }}"
                           class="px-4 py-3 rounded-lg bg-burgundy-800 hover:bg-burgundy-700 text-xs text-gray-300 transition">
                            Reset
                        </a>

                    </div>

                </form>

                @if(request()->filled('search') || request()->filled('status'))
                    <div class="mt-4 text-[11px] text-burgundy-300">
                        Active filters:
                        @if(request()->filled('search'))
                            Search "{{ request('search') }}"
                        @endif
                        @if(request()->filled('status'))
                            · {{ request('status') === '1' ? 'Active' : 'Inactive' }}
                        @endif
                    </div>
                @endif

            </section>

            <!-- CARRIER TABLE -->
            <section class="glass rounded-2xl overflow-hidden">

                <div class="p-5 md:p-6 border-b border-burgundy-700/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">

                    <div>
                        <h2 class="font-semibold text-sm">Registered Carriers</h2>
                        <p class="text-[11px] text-gray-500 mt-1">
                            Overview of available shipping partners.
                        </p>
                    </div>

                    <span class="text-[11px] text-gray-400 bg-burgundy-800 px-3 py-2 rounded-lg">
                        {{ $carriers->total() }} carrier records
                    </span>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-left text-sm min-w-[850px]">

                        <thead class="bg-burgundy-900/70 text-gray-400 text-[10px] uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Carrier</th>
                                <th class="px-6 py-4 font-semibold">Code</th>
                                <th class="px-6 py-4 font-semibold">Service Type</th>
                                <th class="px-6 py-4 font-semibold">Contact</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-burgundy-700/30">

                            @forelse($carriers as $carrier)

                                <tr class="hover:bg-burgundy-800/30 transition">

                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">

                                            <div class="w-9 h-9 rounded-lg bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center font-bold">
                                                {{ strtoupper(substr($carrier->name, 0, 1)) }}
                                            </div>

                                            <div>
                                                <p class="font-semibold text-white text-xs">
                                                    {{ $carrier->name }}
                                                </p>
                                                <p class="text-[10px] text-gray-500 mt-1">
                                                    Logistics Partner
                                                </p>
                                            </div>

                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="text-burgundy-300 text-xs font-semibold tracking-wide">
                                            {{ $carrier->code }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-gray-300 text-xs">
                                        {{ $carrier->service_type ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="text-gray-300 text-xs">
                                            {{ $carrier->contact_email ?? $carrier->phone ?? '-' }}
                                        </p>

                                        @if($carrier->contact_email && $carrier->phone)
                                            <p class="text-[10px] text-gray-500 mt-1">
                                                {{ $carrier->phone }}
                                            </p>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">

                                        @if($carrier->is_active)
                                            <span class="inline-flex items-center gap-1.5 bg-green-950/40 border border-green-800/40 text-green-400 px-3 py-1.5 rounded-full text-[10px] font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                                                ACTIVE
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 bg-red-950/40 border border-red-800/40 text-red-400 px-3 py-1.5 rounded-full text-[10px] font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
                                                INACTIVE
                                            </span>
                                        @endif

                                    </td>

                                    <td class="px-6 py-4">

                                        @if($isAdmin)
                                            <div class="flex items-center justify-end gap-4">

                                                <a href="{{ route('carriers.edit', $carrier) }}"
                                                   class="text-burgundy-300 hover:text-white text-xs font-medium transition">
                                                    Edit
                                                </a>

                                                <form action="{{ route('carriers.destroy', $carrier) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Delete this carrier?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="text-red-400 hover:text-red-300 text-xs font-medium transition">
                                                        Delete
                                                    </button>
                                                </form>

                                            </div>
                                        @else
                                            <div class="text-right text-xs text-gray-500">
                                                View Only
                                            </div>
                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <div class="text-3xl text-gray-600 mb-3">◇</div>

                                        <p class="text-gray-300 text-sm font-medium">
                                            No carriers found
                                        </p>

                                        <p class="text-gray-500 text-xs mt-2">
                                            Try changing your search or filter.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- PAGINATION -->
                <div class="p-5 md:p-6 border-t border-burgundy-700/40">
                    {{ $carriers->links() }}
                </div>

            </section>

            <footer class="text-center text-[10px] text-gray-600 py-8">
                CargoTrace Logistics Platform · Carrier Management
            </footer>

        </main>

    </div>

</div>

</body>
</html>

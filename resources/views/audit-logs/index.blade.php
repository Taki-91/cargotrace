<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Logs | CargoTrace</title>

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
    </style>
</head>

<body class="min-h-screen text-white">

@php
    $user = auth()->user();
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

                <a href="{{ route('notifications.index') }}" class="nav-link">
                    <span>♧</span> Notifications
                </a>
            </nav>

            @if($user->role === 'administrator')
                <p class="text-[10px] uppercase tracking-widest text-gray-500 font-semibold px-3 mt-8 mb-3">
                    Administration
                </p>

                <nav class="space-y-1">
                    <a href="{{ route('carriers.index') }}" class="nav-link">
                        <span>◇</span> Carriers
                    </a>

                    <a href="{{ route('locations.index') }}" class="nav-link">
                        <span>⌖</span> Locations
                    </a>

                    <a href="{{ route('users.index') }}" class="nav-link">
                        <span>♙</span> User Management
                    </a>

                    <a href="{{ route('audit-logs.index') }}" class="nav-link nav-active">
                        <span>≡</span> Audit Logs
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
                    <p class="text-sm font-medium truncate">{{ $user->name }}</p>
                    <p class="text-[10px] text-gray-500 capitalize">{{ $user->role }}</p>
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
                    CargoTrace / Administration / Audit Logs
                </p>
                <h2 class="text-sm font-semibold mt-1">
                    System Activity Monitoring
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
            <div class="mb-8">
                <p class="text-burgundy-300 text-[11px] font-semibold tracking-[2px] uppercase">
                    Security & Monitoring
                </p>

                <h1 class="text-2xl md:text-3xl font-bold mt-2">
                    Audit Logs
                </h1>

                <p class="text-gray-500 text-sm mt-2">
                    Monitor user activities and track system changes.
                </p>
            </div>

            <!-- STATISTICS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-7">

                <div class="stat-card rounded-xl p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-xs text-gray-400">Total Recorded Activities</p>
                        <span class="text-burgundy-300 text-lg">≡</span>
                    </div>

                    <h3 class="text-2xl font-bold mt-3 tabular-nums">
                        {{ number_format($totalLogs) }}
                    </h3>

                    <p class="text-[11px] text-gray-500 mt-2">
                        All recorded system activities
                    </p>
                </div>

                <div class="stat-card rounded-xl p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-xs text-gray-400">Displayed Activities</p>
                        <span class="text-burgundy-300 text-lg">▤</span>
                    </div>

                    <h3 class="text-2xl font-bold mt-3 tabular-nums">
                        {{ $logs->total() }}
                    </h3>

                    <p class="text-[11px] text-gray-500 mt-2">
                        Activities matching current filters
                    </p>
                </div>

            </div>

            <!-- SEARCH & FILTER -->
            <section class="glass rounded-2xl p-5 md:p-6 mb-7">

                <div class="mb-5">
                    <h2 class="font-semibold text-sm">Search & Filter</h2>
                    <p class="text-[11px] text-gray-500 mt-1">
                        Search activities by user, description, action, or entity.
                    </p>
                </div>

                <form method="GET" action="{{ route('audit-logs.index') }}"
                      class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

                    <div>
                        <label class="block text-xs text-gray-400 mb-2">
                            Search Activity
                        </label>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="User, email, description..."
                            class="w-full bg-burgundy-950 border border-burgundy-700/60 rounded-lg px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-burgundy-400">
                    </div>

                    <div>
                        <label class="block text-xs text-gray-400 mb-2">
                            Action Type
                        </label>

                        <select name="action"
                            class="w-full bg-burgundy-950 border border-burgundy-700/60 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-burgundy-400">

                            <option value="">All Actions</option>
                            <option value="CREATE" {{ request('action') === 'CREATE' ? 'selected' : '' }}>CREATE</option>
                            <option value="UPDATE" {{ request('action') === 'UPDATE' ? 'selected' : '' }}>UPDATE</option>
                            <option value="DELETE" {{ request('action') === 'DELETE' ? 'selected' : '' }}>DELETE</option>
                            <option value="UPDATE_STATUS" {{ request('action') === 'UPDATE_STATUS' ? 'selected' : '' }}>UPDATE STATUS</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs text-gray-400 mb-2">
                            Entity Type
                        </label>

                        <select name="entity_type"
                            class="w-full bg-burgundy-950 border border-burgundy-700/60 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-burgundy-400">

                            <option value="">All Entity Types</option>
                            <option value="Shipment" {{ request('entity_type') === 'Shipment' ? 'selected' : '' }}>Shipment</option>
                            <option value="Carrier" {{ request('entity_type') === 'Carrier' ? 'selected' : '' }}>Carrier</option>
                            <option value="Location" {{ request('entity_type') === 'Location' ? 'selected' : '' }}>Location</option>
                            <option value="User" {{ request('entity_type') === 'User' ? 'selected' : '' }}>User</option>
                        </select>
                    </div>

                    <div class="flex items-end gap-2">
                        <button type="submit"
                            class="flex-1 bg-gradient-to-r from-burgundy-600 to-burgundy-500 hover:from-burgundy-500 hover:to-burgundy-400 rounded-lg py-3 text-xs font-semibold transition">
                            Apply Filters
                        </button>

                        <a href="{{ route('audit-logs.index') }}"
                           class="px-4 py-3 rounded-lg bg-burgundy-800 hover:bg-burgundy-700 text-xs text-gray-300 transition">
                            Reset
                        </a>
                    </div>

                </form>

                @if(request()->filled('search') || request()->filled('action') || request()->filled('entity_type'))
                    <div class="mt-4 text-[11px] text-burgundy-300">
                        Active filters:
                        @if(request()->filled('search'))
                            Search "{{ request('search') }}"
                        @endif

                        @if(request()->filled('action'))
                            · Action: {{ request('action') }}
                        @endif

                        @if(request()->filled('entity_type'))
                            · Entity: {{ request('entity_type') }}
                        @endif
                    </div>
                @endif

            </section>

            <!-- ACTIVITY HISTORY -->
            <section class="glass rounded-2xl overflow-hidden">

                <div class="p-5 md:p-6 border-b border-burgundy-700/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">

                    <div>
                        <h2 class="font-semibold text-sm">Activity History</h2>
                        <p class="text-[11px] text-gray-500 mt-1">
                            Latest recorded activities appear first.
                        </p>
                    </div>

                    <span class="text-[11px] text-gray-400 bg-burgundy-800 px-3 py-2 rounded-lg">
                        {{ $logs->total() }} records found
                    </span>

                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm min-w-[1000px]">

                        <thead class="bg-burgundy-900/70 text-gray-400 text-[10px] uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4 font-semibold">User</th>
                                <th class="px-6 py-4 font-semibold">Action</th>
                                <th class="px-6 py-4 font-semibold">Entity</th>
                                <th class="px-6 py-4 font-semibold">Description</th>
                                <th class="px-6 py-4 font-semibold">IP Address</th>
                                <th class="px-6 py-4 font-semibold">Date</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-burgundy-700/30">

                            @forelse($logs as $log)
                                <tr class="hover:bg-burgundy-800/30 transition">

                                    <td class="px-6 py-4">
                                        <div class="font-medium text-white text-xs">
                                            {{ $log->user->name ?? 'Deleted User' }}
                                        </div>

                                        <div class="text-[10px] text-gray-500 mt-1">
                                            {{ $log->user->email ?? 'N/A' }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        @php
                                            $colors = [
                                                'CREATE' => 'bg-green-950/40 border-green-800/40 text-green-400',
                                                'UPDATE' => 'bg-blue-950/40 border-blue-800/40 text-blue-400',
                                                'DELETE' => 'bg-red-950/40 border-red-800/40 text-red-400',
                                                'UPDATE_STATUS' => 'bg-burgundy-600/20 border-burgundy-500/40 text-burgundy-300',
                                            ];

                                            $color = $colors[$log->action] ?? 'bg-burgundy-800 border-burgundy-700 text-gray-300';
                                        @endphp

                                        <span class="inline-flex px-3 py-1.5 rounded-full border text-[10px] font-semibold {{ $color }}">
                                            {{ $log->action }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-gray-300 text-xs">
                                        {{ $log->entity_type ?? 'N/A' }}

                                        @if($log->entity_id)
                                            <span class="text-gray-500">
                                                #{{ $log->entity_id }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-gray-300 text-xs max-w-xs">
                                        <p class="truncate max-w-xs" title="{{ $log->description }}">
                                            {{ $log->description ?? 'No description' }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 text-gray-400 text-xs">
                                        {{ $log->ip_address ?? 'N/A' }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-400 text-xs whitespace-nowrap">
                                        {{ $log->created_at?->format('d M Y, H:i') }}
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <div class="text-3xl text-gray-600 mb-3">≡</div>

                                        <p class="text-gray-300 text-sm font-medium">
                                            No activity records found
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
                    {{ $logs->links() }}
                </div>

            </section>

            <footer class="text-center text-[10px] text-gray-600 py-8">
                CargoTrace Logistics Platform · Audit Logs
            </footer>

        </main>
    </div>
</div>

</body>
</html>

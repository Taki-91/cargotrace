<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipment Exceptions | CargoTrace</title>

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

        .status-badge,
        .severity-badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .3px;
        }

        .form-select,
        .form-input {
            background: #1E0D15;
            border: 1px solid #4A2635;
            border-radius: 8px;
            padding: 10px 12px;
            color: white;
            font-size: 11px;
            outline: none;
            width: 100%;
        }

        .form-select:focus,
        .form-input:focus {
            border-color: #A83255;
        }

        .form-input::placeholder {
            color: #6B5861;
        }

        .form-select option {
            background: #1E0D15;
            color: white;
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
    $role = $user->role;

    $isAdmin = $role === 'administrator';
    $canViewLogistics = in_array($role, ['administrator', 'operator']);

    $unreadCount = $unreadCount
        ?? $unreadNotifications
        ?? $user->unreadNotifications()->count();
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

                <a href="{{ route('exceptions.index') }}" class="nav-link nav-active">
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

                <p class="text-[10px] uppercase tracking-widest text-gray-500 font-semibold px-3 mt-8 mb-3">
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
                    CargoTrace / Operations / Exceptions
                </p>

                <h2 class="text-sm font-semibold mt-1">
                    Shipment Exceptions
                </h2>
            </div>

            <div class="flex items-center gap-4">

                <x-notification-bell />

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

            <div class="mb-8">

                <p class="text-red-400 text-[11px] font-semibold tracking-[2px] uppercase">
                    Shipment Monitoring
                </p>

                <h1 class="text-2xl md:text-3xl font-bold mt-2">
                    Shipment Exceptions
                </h1>

                <p class="text-gray-500 text-sm mt-2">
                    Monitor and manage shipment problems across the logistics network.
                </p>

            </div>

            <!-- SUCCESS MESSAGE -->
            @if(session('success'))
                <div class="bg-green-950/40 border border-green-800/50 text-green-300 rounded-xl p-4 mb-6 flex items-center gap-3">
                    <span class="text-lg">✓</span>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            @endif

            <!-- ERROR MESSAGE -->
            @if(session('error'))
                <div class="bg-red-950/40 border border-red-800/50 text-red-300 rounded-xl p-4 mb-6 flex items-center gap-3">
                    <span class="text-lg">⚠</span>
                    <p class="text-sm">{{ session('error') }}</p>
                </div>
            @endif

            <!-- VALIDATION ERRORS -->
            @if($errors->any())
                <div class="bg-red-950/40 border border-red-800/50 text-red-300 rounded-xl p-4 mb-6">
                    <p class="text-sm font-semibold mb-2">Please check your input:</p>

                    @foreach($errors->all() as $error)
                        <p class="text-xs">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- EXCEPTION SUMMARY -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

                <div class="glass rounded-xl p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-xs text-gray-400">Total Exceptions</p>
                        <span class="text-burgundy-300">⚑</span>
                    </div>

                    <h3 class="text-2xl font-bold mt-3">
                        {{ $exceptions->total() }}
                    </h3>

                    <p class="text-[10px] text-gray-500 mt-1">
                        Matching exception records
                    </p>
                </div>

                <div class="glass rounded-xl p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-xs text-gray-400">Current Page</p>
                        <span class="text-burgundy-300">▤</span>
                    </div>

                    <h3 class="text-2xl font-bold mt-3">
                        {{ $exceptions->count() }}
                    </h3>

                    <p class="text-[10px] text-gray-500 mt-1">
                        Exceptions displayed
                    </p>
                </div>

                <div class="glass rounded-xl p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-xs text-gray-400">Page Navigation</p>
                        <span class="text-burgundy-300">↔</span>
                    </div>

                    <h3 class="text-2xl font-bold mt-3">
                        {{ $exceptions->currentPage() }}
                        <span class="text-sm text-gray-500 font-normal">
                            / {{ $exceptions->lastPage() }}
                        </span>
                    </h3>

                    <p class="text-[10px] text-gray-500 mt-1">
                        Current pagination
                    </p>
                </div>

            </div>

            <!-- EXCEPTIONS TABLE -->
            <section class="glass rounded-2xl overflow-hidden">

                <div class="p-5 md:p-6 border-b border-burgundy-700/40">

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">

                        <div>
                            <h2 class="font-semibold text-sm">
                                Exception Records
                            </h2>

                            <p class="text-xs text-gray-500 mt-1">
                                Review reported issues and update their progress.
                            </p>
                        </div>

                        <div class="text-[10px] text-gray-500">
                            {{ $exceptions->total() }} records found
                        </div>

                    </div>

                    <!-- SEARCH AND FILTER -->
                    <form action="{{ route('exceptions.index') }}"
                          method="GET"
                          class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3">

                        <div>
                            <label class="block text-[10px] text-gray-400 mb-2 uppercase tracking-wider">
                                Search
                            </label>

                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Tracking number or exception..."
                                class="form-input"
                            >
                        </div>

                        <div>
                            <label class="block text-[10px] text-gray-400 mb-2 uppercase tracking-wider">
                                Severity
                            </label>

                            <select name="severity" class="form-select">
                                <option value="">All Severity</option>
                                <option value="LOW" @selected(request('severity') === 'LOW')>Low</option>
                                <option value="MEDIUM" @selected(request('severity') === 'MEDIUM')>Medium</option>
                                <option value="HIGH" @selected(request('severity') === 'HIGH')>High</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] text-gray-400 mb-2 uppercase tracking-wider">
                                Status
                            </label>

                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="OPEN" @selected(request('status') === 'OPEN')>Open</option>
                                <option value="INVESTIGATING" @selected(request('status') === 'INVESTIGATING')>Investigating</option>
                                <option value="RESOLVED" @selected(request('status') === 'RESOLVED')>Resolved</option>
                            </select>
                        </div>

                        <div class="flex items-end gap-2">

                            <button type="submit"
                                    class="flex-1 px-4 py-2.5 rounded-lg bg-burgundy-600 hover:bg-burgundy-500 text-white text-xs font-semibold transition">
                                Search
                            </button>

                            <a href="{{ route('exceptions.index') }}"
                               class="px-4 py-2.5 rounded-lg border border-burgundy-700 text-gray-400 hover:text-white hover:bg-burgundy-800 text-xs transition">
                                Reset
                            </a>

                        </div>

                    </form>

                    <!-- ACTIVE FILTERS -->
                    @if(request()->hasAny(['search', 'severity', 'status']))

                        <div class="mt-4 flex flex-wrap items-center gap-2">

                            <span class="text-[10px] text-gray-500">
                                Active filters:
                            </span>

                            @if(request('search'))
                                <span class="text-[10px] px-2 py-1 rounded-md bg-burgundy-700/50 text-burgundy-300">
                                    Search: {{ request('search') }}
                                </span>
                            @endif

                            @if(request('severity'))
                                <span class="text-[10px] px-2 py-1 rounded-md bg-burgundy-700/50 text-burgundy-300">
                                    Severity: {{ request('severity') }}
                                </span>
                            @endif

                            @if(request('status'))
                                <span class="text-[10px] px-2 py-1 rounded-md bg-burgundy-700/50 text-burgundy-300">
                                    Status: {{ request('status') }}
                                </span>
                            @endif

                        </div>

                    @endif

                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">

                    <table class="w-full text-left text-sm min-w-[900px]">

                        <thead class="bg-burgundy-900/60 text-gray-500 text-[10px] uppercase tracking-wider">
                            <tr>
                                <th class="py-4 px-6 font-semibold">Tracking Number</th>
                                <th class="py-4 px-4 font-semibold">Exception Details</th>
                                <th class="py-4 px-4 font-semibold">Severity</th>
                                <th class="py-4 px-4 font-semibold">Reported At</th>
                                <th class="py-4 px-4 font-semibold">Status</th>
                                <th class="py-4 px-6 font-semibold">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-burgundy-700/30">

                            @forelse($exceptions as $exception)

                                <tr class="hover:bg-burgundy-900/30 transition">

                                    <td class="py-5 px-6">
                                        <span class="text-burgundy-300 font-semibold text-xs">
                                            {{ $exception->shipment->tracking_number }}
                                        </span>
                                    </td>

                                    <td class="py-5 px-4 max-w-xs">
                                        <p class="font-medium text-gray-200 text-xs">
                                            {{ $exception->exception_type }}
                                        </p>

                                        <p class="text-gray-500 text-[11px] mt-1 leading-relaxed">
                                            {{ $exception->description }}
                                        </p>
                                    </td>

                                    <td class="py-5 px-4">

                                        @if($exception->severity === 'HIGH')
                                            <span class="severity-badge bg-red-500/10 text-red-400 border border-red-500/20">
                                                ● HIGH
                                            </span>
                                        @elseif($exception->severity === 'MEDIUM')
                                            <span class="severity-badge bg-yellow-500/10 text-yellow-400 border border-yellow-500/20">
                                                ● MEDIUM
                                            </span>
                                        @else
                                            <span class="severity-badge bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                                ● LOW
                                            </span>
                                        @endif

                                    </td>

                                    <td class="py-5 px-4 text-gray-400 text-xs whitespace-nowrap">
                                        {{ $exception->reported_at->format('d M Y, H:i') }}
                                    </td>

                                    <td class="py-5 px-4">

                                        @if($exception->status === 'OPEN')
                                            <span class="status-badge bg-red-500/10 text-red-400 border border-red-500/20">
                                                OPEN
                                            </span>
                                        @elseif($exception->status === 'INVESTIGATING')
                                            <span class="status-badge bg-yellow-500/10 text-yellow-400 border border-yellow-500/20">
                                                INVESTIGATING
                                            </span>
                                        @else
                                            <span class="status-badge bg-green-500/10 text-green-400 border border-green-500/20">
                                                RESOLVED
                                            </span>
                                        @endif

                                    </td>

                                    <td class="py-5 px-6">

                                        @if(in_array($role, ['administrator', 'operator']))

                                            <form action="{{ route('exceptions.update', $exception) }}"
                                                  method="POST"
                                                  class="flex items-center gap-2">

                                                @csrf
                                                @method('PUT')

                                                <select name="status" class="form-select">
                                                    <option value="OPEN" @selected($exception->status === 'OPEN')>OPEN</option>
                                                    <option value="INVESTIGATING" @selected($exception->status === 'INVESTIGATING')>INVESTIGATING</option>
                                                    <option value="RESOLVED" @selected($exception->status === 'RESOLVED')>RESOLVED</option>
                                                </select>

                                                <button type="submit"
                                                        class="px-3 py-2 rounded-lg bg-burgundy-600 hover:bg-burgundy-500 text-white text-[11px] font-semibold transition">
                                                    Update
                                                </button>

                                            </form>

                                        @else

                                            <span class="text-[11px] text-gray-600">
                                                View only
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="py-16 text-center">

                                        <div class="flex flex-col items-center">

                                            <div class="w-14 h-14 rounded-2xl bg-burgundy-600/10 flex items-center justify-center text-2xl text-burgundy-300 mb-4">
                                                ⚑
                                            </div>

                                            <p class="text-sm font-medium text-gray-300">
                                                No Shipment Exceptions
                                            </p>

                                            <p class="text-xs text-gray-500 mt-2">
                                                No exceptions match your search or filter.
                                            </p>

                                        </div>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- PAGINATION -->
                <div class="p-5 md:p-6 border-t border-burgundy-700/30">
                    {{ $exceptions->links() }}
                </div>

            </section>

            <footer class="text-center text-[10px] text-gray-600 py-8">
                CargoTrace Logistics Platform · Shipment Monitoring
            </footer>

        </main>

    </div>

</div>

</body>
</html>

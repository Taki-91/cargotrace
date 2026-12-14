<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications | CargoTrace</title>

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
            background: #27121B;
            color: white;
        }

        .nav-active {
            background: linear-gradient(100deg, #641C35, #842443);
            color: white;
        }

        .custom-input {
            background: #1E0D15;
            border: 1px solid #3D1727;
            color: white;
            outline: none;
        }

        .custom-input:focus {
            border-color: #A83255;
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

    $unreadCount = $unreadNotifications
        ?? $user->unreadNotifications()->count();
@endphp

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="sidebar hidden lg:flex w-64 flex-col fixed top-0 bottom-0 left-0 bg-burgundy-900 border-r border-burgundy-700/50 z-30">

        <div class="shrink-0 px-6 py-7 border-b border-burgundy-700/40">
            <a href="{{ route('dashboard') }}" class="text-2xl font-bold tracking-wide">
                Cargo<span class="text-burgundy-300">Trace</span>
            </a>

            <p class="text-xs text-slate-400 mt-1">
                Logistics Platform
            </p>
        </div>

        <nav class="sidebar-menu px-4 py-6">

            <p class="text-[10px] uppercase tracking-widest text-slate-500 px-3 mb-3">
                Main Menu
            </p>

            <div class="space-y-2">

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

                <a href="{{ route('notifications.index') }}"
                   class="nav-link nav-active justify-between">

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

            </div>

            @if($canViewLogistics)

                <div class="pt-7">

                    <p class="text-[10px] uppercase tracking-widest text-slate-500 px-3 mb-3">
                        Logistics Management
                    </p>

                    <div class="space-y-2">

                        <a href="{{ route('carriers.index') }}" class="nav-link">
                            <span>◇</span>
                            Carriers
                        </a>

                        <a href="{{ route('locations.index') }}" class="nav-link">
                            <span>⌖</span>
                            Locations
                        </a>

                    </div>

                </div>

            @endif

            @if($isAdmin)

                <div class="pt-7">

                    <p class="text-[10px] uppercase tracking-widest text-slate-500 px-3 mb-3">
                        Administration
                    </p>

                    <div class="space-y-2">

                        <a href="{{ route('users.index') }}" class="nav-link">
                            <span>♙</span>
                            User Management
                        </a>

                        <a href="{{ route('audit-logs.index') }}" class="nav-link">
                            <span>≡</span>
                            Audit Logs
                        </a>

                    </div>

                </div>

            @endif

        </nav>

        <!-- PROFILE -->
        <div class="shrink-0 p-4 border-t border-burgundy-700/40 bg-burgundy-900">

            <div class="flex items-center gap-3 px-2">

                <div class="w-10 h-10 shrink-0 rounded-full bg-burgundy-600 flex items-center justify-center font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold truncate">
                        {{ $user->name }}
                    </p>

                    <p class="text-xs text-slate-400 capitalize">
                        {{ $role }}
                    </p>
                </div>

            </div>

            <form action="{{ route('logout') }}" method="POST" class="mt-4">
                @csrf

                <button type="submit"
                    class="w-full text-left text-sm text-slate-400 hover:text-white px-3 py-2 rounded-lg hover:bg-burgundy-800">
                    ↪ Logout
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 lg:ml-64 min-w-0">

        <!-- HEADER -->
        <header class="h-20 bg-burgundy-900/80 border-b border-burgundy-700/40 flex items-center justify-between px-6 lg:px-10">

            <div>
                <p class="text-xs text-slate-500">
                    CargoTrace / Main Menu
                </p>

                <h2 class="text-lg font-semibold">
                    Notification Center
                </h2>
            </div>

            <div class="flex items-center gap-4">

                <x-notification-bell />

                <div class="hidden sm:block text-right">
                    <p class="text-sm font-semibold">
                        {{ $user->name }}
                    </p>

                    <p class="text-xs text-slate-500 capitalize">
                        {{ $role }}
                    </p>
                </div>

                <div class="w-10 h-10 rounded-full bg-burgundy-600 flex items-center justify-center font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

            </div>

        </header>

        <!-- PAGE CONTENT -->
        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-9">

            <!-- PAGE TITLE -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-5 mb-8">

                <div>
                    <p class="text-xs uppercase tracking-widest text-burgundy-300 mb-2">
                        Communication Center
                    </p>

                    <h1 class="text-3xl font-bold">
                        Notifications
                    </h1>

                    <p class="text-sm text-slate-400 mt-2">
                        Monitor shipment updates, delivery progress and reported exceptions.
                    </p>
                </div>

                @if($unreadCount > 0)
                    <form action="{{ route('notifications.readAll') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <button type="submit"
                            class="bg-burgundy-600 hover:bg-burgundy-500 px-5 py-3 rounded-xl text-sm font-semibold transition">
                            ✓ Mark All as Read
                        </button>
                    </form>
                @endif

            </div>

            <!-- SUMMARY -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">

                <div class="glass rounded-2xl p-6">
                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-slate-400">
                                Total Notifications
                            </p>

                            <h3 class="text-3xl font-bold mt-2">
                                {{ $notifications->total() }}
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center text-2xl">
                            ♧
                        </div>

                    </div>
                </div>

                <div class="glass rounded-2xl p-6">
                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-slate-400">
                                Unread Notifications
                            </p>

                            <h3 class="text-3xl font-bold mt-2 text-burgundy-300">
                                {{ $unreadCount }}
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center text-2xl">
                            !
                        </div>

                    </div>
                </div>

            </div>

            <!-- ALERTS -->
            @if(session('success'))
                <div class="bg-emerald-900/30 border border-emerald-700/50 text-emerald-300 px-5 py-4 rounded-xl mb-6 text-sm">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-900/30 border border-red-700/50 text-red-300 px-5 py-4 rounded-xl mb-6 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- SEARCH AND FILTER -->
            <div class="glass rounded-2xl p-6 mb-8">

                <div class="flex items-center justify-between mb-5">

                    <div>
                        <h3 class="font-semibold">
                            Search & Filter
                        </h3>

                        <p class="text-xs text-slate-500 mt-1">
                            Find notifications by content or read status.
                        </p>
                    </div>

                    <span class="text-xs text-burgundy-300">
                        FILTERS
                    </span>

                </div>

                <form action="{{ route('notifications.index') }}" method="GET"
                    class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <div>
                        <label class="block text-xs text-slate-400 mb-2">
                            Search
                        </label>

                        <input type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search notification..."
                            class="custom-input w-full rounded-xl px-4 py-3 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs text-slate-400 mb-2">
                            Read Status
                        </label>

                        <select name="status"
                            class="custom-input w-full rounded-xl px-4 py-3 text-sm">

                            <option value="">All Notifications</option>

                            <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>
                                Unread
                            </option>

                            <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>
                                Read
                            </option>

                        </select>
                    </div>

                    <div class="flex items-end gap-2">

                        <button type="submit"
                            class="flex-1 bg-burgundy-600 hover:bg-burgundy-500 rounded-xl py-3 text-sm font-semibold transition">
                            Search
                        </button>

                        <a href="{{ route('notifications.index') }}"
                            class="px-5 py-3 rounded-xl bg-burgundy-800 hover:bg-burgundy-700 text-sm text-slate-300 transition">
                            Reset
                        </a>

                    </div>

                </form>

            </div>

            <!-- NOTIFICATION LIST HEADER -->
            <div class="flex items-center justify-between mb-5">

                <div>
                    <h3 class="text-lg font-semibold">
                        Notification History
                    </h3>

                    <p class="text-xs text-slate-500 mt-1">
                        Latest updates from your shipments.
                    </p>
                </div>

                <span class="text-xs text-slate-500">
                    {{ $notifications->count() }} shown
                </span>

            </div>

            <!-- NOTIFICATION LIST -->
            <div class="space-y-4">

                @forelse($notifications as $notification)

                    @php
                        $data = $notification->data;

                        $type = $data['type'] ?? 'general';

                        $isException = $type === 'shipment_exception';

                        $severity = $data['severity'] ?? 'MEDIUM';

                        $severityStyle = match($severity) {
                            'HIGH' => 'bg-red-500/15 text-red-400 border-red-500/30',
                            'MEDIUM' => 'bg-orange-500/15 text-orange-400 border-orange-500/30',
                            'LOW' => 'bg-yellow-500/15 text-yellow-400 border-yellow-500/30',
                            default => 'bg-gray-500/15 text-gray-400 border-gray-500/30',
                        };

                        $cardBorder = $notification->read_at
                            ? 'border-l-burgundy-700'
                            : ($isException ? 'border-l-red-500' : 'border-l-burgundy-400');
                    @endphp

                    <div class="glass rounded-2xl p-5 md:p-6 border-l-4 {{ $cardBorder }}">

                        <div class="flex flex-col md:flex-row md:items-start justify-between gap-5">

                            <div class="flex gap-4 min-w-0">

                                <div class="w-12 h-12 shrink-0 rounded-xl flex items-center justify-center text-xl
                                    {{ $isException
                                        ? 'bg-red-500/10 text-red-400'
                                        : 'bg-burgundy-600/20 text-burgundy-300' }}">

                                    {{ $isException ? '⚑' : '♧' }}

                                </div>

                                <div class="min-w-0 flex-1">

                                    <div class="flex items-center gap-3 flex-wrap">

                                        <h4 class="font-semibold text-white">
                                            {{ $data['title'] ?? 'Notification' }}
                                        </h4>

                                        @if(!$notification->read_at)
                                            <span class="text-[10px] font-bold tracking-wider bg-burgundy-500/20 text-burgundy-300 px-2.5 py-1 rounded-full">
                                                UNREAD
                                            </span>
                                        @else
                                            <span class="text-[10px] font-bold tracking-wider bg-slate-700/50 text-slate-400 px-2.5 py-1 rounded-full">
                                                READ
                                            </span>
                                        @endif

                                    </div>

                                    <p class="text-sm text-slate-400 mt-3 leading-relaxed">
                                        {{ $data['message'] ?? 'No message available.' }}
                                    </p>

                                    @if(isset($data['tracking_number']))

                                        <div class="mt-3 inline-flex flex-wrap items-center gap-2 bg-burgundy-900/70 border border-burgundy-700/50 rounded-lg px-3 py-2">

                                            <span class="text-xs text-slate-500">
                                                Tracking Number
                                            </span>

                                            <span class="text-xs font-semibold text-burgundy-300">
                                                {{ $data['tracking_number'] }}
                                            </span>

                                        </div>

                                    @endif

                                    @if($isException)

                                        <div class="mt-4 p-4 rounded-xl bg-red-500/5 border border-red-500/20">

                                            <div class="flex flex-wrap items-center gap-3 mb-3">

                                                <div>
                                                    <p class="text-[10px] uppercase tracking-wider text-slate-500 mb-1">
                                                        Exception Type
                                                    </p>

                                                    <p class="text-sm font-semibold text-red-400">
                                                        {{ $data['exception_type'] ?? 'Shipment Exception' }}
                                                    </p>
                                                </div>

                                                <span class="text-[10px] font-bold px-3 py-1.5 rounded-full border {{ $severityStyle }}">
                                                    {{ $severity }} SEVERITY
                                                </span>

                                            </div>

                                            <div class="border-t border-red-500/10 pt-3">

                                                <p class="text-[10px] uppercase tracking-wider text-slate-500 mb-2">
                                                    Problem Description
                                                </p>

                                                <p class="text-xs text-slate-300 leading-relaxed">
                                                    {{ $data['description'] ?? 'No additional description.' }}
                                                </p>

                                            </div>

                                        </div>

                                    @endif

                                    @if($type === 'shipment_status_updated' || $type === 'shipment_delivered')

                                        <div class="mt-4 flex flex-wrap items-center gap-2">

                                            @if(isset($data['old_status']))
                                                <span class="px-3 py-1.5 rounded-lg bg-slate-700/40 text-slate-400 text-[10px] font-semibold">
                                                    {{ str_replace('_', ' ', $data['old_status']) }}
                                                </span>

                                                <span class="text-burgundy-300">
                                                    →
                                                </span>
                                            @endif

                                            @if(isset($data['new_status']))
                                                <span class="px-3 py-1.5 rounded-lg bg-burgundy-500/15 text-burgundy-300 text-[10px] font-semibold">
                                                    {{ str_replace('_', ' ', $data['new_status']) }}
                                                </span>
                                            @endif

                                        </div>

                                    @endif

                                    <p class="text-xs text-slate-500 mt-4">
                                        {{ $notification->created_at->format('d M Y, H:i') }}
                                    </p>

                                    @if(isset($data['shipment_id']))

                                        <a href="{{ route('shipments.show', $data['shipment_id']) }}"
                                            class="inline-flex items-center gap-2 text-sm text-burgundy-300 hover:text-white mt-4 transition">

                                            View Shipment
                                            <span>→</span>

                                        </a>

                                    @endif

                                </div>

                            </div>

                            @if(!$notification->read_at)

                                <form action="{{ route('notifications.read', $notification->id) }}"
                                    method="POST"
                                    class="shrink-0">

                                    @csrf
                                    @method('PUT')

                                    <button type="submit"
                                        class="text-xs font-semibold text-burgundy-300 hover:text-white border border-burgundy-600/50 hover:bg-burgundy-600 px-4 py-2.5 rounded-lg transition">

                                        ✓ Mark as Read

                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>

                @empty

                    <div class="glass rounded-2xl p-12 text-center">

                        <div class="w-16 h-16 mx-auto rounded-2xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center text-3xl mb-5">
                            ♧
                        </div>

                        <h3 class="text-lg font-semibold">
                            No Notifications Found
                        </h3>

                        <p class="text-sm text-slate-500 mt-2">
                            Shipment updates and system notifications will appear here.
                        </p>

                        @if(request()->hasAny(['search', 'status']))

                            <a href="{{ route('notifications.index') }}"
                                class="inline-block mt-5 text-sm text-burgundy-300 hover:text-white">
                                Clear Filters
                            </a>

                        @endif

                    </div>

                @endforelse

            </div>

            <!-- PAGINATION -->
            <div class="mt-8">
                {{ $notifications->links() }}
            </div>

            <!-- FOOTER -->
            <footer class="py-8 text-center text-[10px] text-slate-600 tracking-wider">
                CARGOTRACE © {{ date('Y') }}. GLOBAL SHIPMENT VISIBILITY PLATFORM.
            </footer>

        </div>

    </main>

</div>

</body>
</html>

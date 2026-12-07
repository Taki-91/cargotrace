<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | CargoTrace</title>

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

        .custom-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .form-input {
            width: 100%;
            background: #160B10;
            border: 1px solid #3D1727;
            border-radius: 9px;
            padding: 11px 12px;
            color: white;
            font-size: 13px;
            outline: none;
            transition: .2s;
        }

        .form-input:focus {
            border-color: #A83255;
            box-shadow: 0 0 0 2px rgba(168, 50, 85, .12);
        }

        .form-input::placeholder {
            color: #74616A;
        }

        .form-input option {
            background: #27121B;
            color: white;
        }

        .pagination nav div p {
            color: #A99AA1;
        }

        .pagination nav span,
        .pagination nav a {
            background: #27121B !important;
            border-color: #3D1727 !important;
            color: #D47791 !important;
        }

        .pagination nav span[aria-current="page"] span {
            background: #842443 !important;
            color: white !important;
        }
    </style>
</head>

<body class="min-h-screen text-white">

@php
    $user = auth()->user();
    $role = $user->role;
    $unreadNotifications = $user->unreadNotifications()->count();
@endphp

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="hidden lg:flex w-64 flex-col fixed inset-y-0 left-0 bg-burgundy-900 border-r border-burgundy-700/40 z-40">

        <!-- BRAND -->
        <div class="px-7 py-7 border-b border-burgundy-700/30 shrink-0">
            <a href="{{ route('dashboard') }}" class="text-2xl font-bold tracking-tight">
                Cargo<span class="text-burgundy-400">Trace</span>
            </a>

            <p class="text-xs text-gray-500 mt-2 tracking-widest uppercase">
                Logistics Platform
            </p>
        </div>

        <!-- NAVIGATION -->
        <div class="px-5 py-6 flex-1 min-h-0 overflow-y-auto overflow-x-hidden custom-scroll">

            <p class="text-[10px] font-semibold text-gray-500 tracking-[2px] uppercase px-3 mb-3">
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

                    @if($unreadNotifications > 0)
                        <span class="ml-auto bg-burgundy-500 text-white text-[10px] px-2 py-1 rounded-full">
                            {{ $unreadNotifications }}
                        </span>
                    @endif
                </a>

            </nav>

            @if($role === 'administrator')

                <p class="text-[10px] font-semibold text-gray-500 tracking-[2px] uppercase px-3 mt-9 mb-3">
                    Administration
                </p>

                <nav class="space-y-1">

                    <a href="{{ route('carriers.index') }}" class="nav-link">
                        <span>◇</span> Carriers
                    </a>

                    <a href="{{ route('locations.index') }}" class="nav-link">
                        <span>⌖</span> Locations
                    </a>

                    <a href="{{ route('users.index') }}" class="nav-link nav-active">
                        <span>♙</span> User Management
                    </a>

                    <a href="{{ route('audit-logs.index') }}" class="nav-link">
                        <span>≡</span> Audit Logs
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
                <p class="text-xs text-gray-500">
                    Workspace / Administration
                </p>

                <h2 class="font-semibold text-lg mt-1">
                    User Management
                </h2>
            </div>

            <div class="flex items-center gap-3 md:gap-4">

                <a href="{{ route('notifications.index') }}"
                   class="relative w-10 h-10 rounded-xl glass flex items-center justify-center text-gray-300 hover:text-white">

                    ♧

                    @if($unreadNotifications > 0)
                        <span class="absolute -top-1 -right-1 min-w-4 h-4 px-1 bg-red-500 rounded-full text-[9px] flex items-center justify-center">
                            {{ $unreadNotifications }}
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

            <!-- PAGE TITLE -->
            <section class="mb-9">

                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">

                    <div>
                        <p class="text-burgundy-300 text-xs font-semibold tracking-[3px] uppercase">
                            System Administration
                        </p>

                        <h1 class="text-3xl md:text-4xl font-bold mt-3 tracking-tight">
                            User Management
                        </h1>

                        <p class="text-gray-500 text-sm mt-3">
                            Manage CargoTrace system users and access permissions.
                        </p>
                    </div>

                    <a href="{{ route('users.create') }}"
                       class="inline-flex items-center justify-center gap-2 bg-burgundy-600 hover:bg-burgundy-500 px-5 py-3 rounded-xl text-sm font-semibold transition shadow-lg shadow-burgundy-950/40">

                        <span class="text-lg">+</span>
                        Add New User

                    </a>

                </div>

            </section>

            <!-- ALERTS -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <!-- STATISTICS -->
            <section class="mb-9">

                <div class="mb-5">
                    <h2 class="font-semibold text-lg">
                        Account Overview
                    </h2>

                    <p class="text-gray-500 text-xs mt-1">
                        Current registered system accounts
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

                    <div class="glass stat-card rounded-2xl p-5">

                        <div class="flex justify-between items-center">
                            <p class="text-gray-400 text-xs">Total Users</p>

                            <span class="w-9 h-9 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center">
                                ♙
                            </span>
                        </div>

                        <h3 class="text-3xl font-bold mt-5">
                            {{ $users->total() }}
                        </h3>

                        <p class="text-gray-500 text-xs mt-2">
                            Matching accounts
                        </p>

                    </div>

                    <div class="glass stat-card rounded-2xl p-5">

                        <div class="flex justify-between items-center">
                            <p class="text-gray-400 text-xs">Administrators</p>

                            <span class="w-9 h-9 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center">
                                ◈
                            </span>
                        </div>

                        <h3 class="text-3xl font-bold mt-5 text-burgundy-300">
                            {{ \App\Models\User::where('role', 'administrator')->count() }}
                        </h3>

                        <p class="text-gray-500 text-xs mt-2">
                            Administrative accounts
                        </p>

                    </div>

                    <div class="glass stat-card rounded-2xl p-5">

                        <div class="flex justify-between items-center">
                            <p class="text-gray-400 text-xs">Operators & Customers</p>

                            <span class="w-9 h-9 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center">
                                ✓
                            </span>
                        </div>

                        <h3 class="text-3xl font-bold mt-5 text-emerald-400">
                            {{ \App\Models\User::whereIn('role', ['operator', 'customer'])->count() }}
                        </h3>

                        <p class="text-gray-500 text-xs mt-2">
                            Standard accounts
                        </p>

                    </div>

                </div>

            </section>

            <!-- USER MANAGEMENT TABLE -->
            <section class="glass rounded-2xl overflow-hidden">

                <!-- TABLE HEADER -->
                <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-burgundy-700/30">

                    <div>
                        <h2 class="font-semibold text-lg">
                            Registered Users
                        </h2>

                        <p class="text-gray-500 text-xs mt-1">
                            Manage user accounts and assigned roles.
                        </p>
                    </div>

                    <span class="text-[10px] tracking-wider uppercase text-burgundy-300 border border-burgundy-600/40 px-3 py-2 rounded-full">
                        {{ $users->total() }} Total Accounts
                    </span>

                </div>

                <!-- SEARCH AND FILTER -->
                <div class="p-6 border-b border-burgundy-700/30 bg-burgundy-900/30">

                    <div class="mb-5">
                        <h3 class="font-semibold text-sm">
                            Search & Filter
                        </h3>

                        <p class="text-gray-500 text-xs mt-1">
                            Find users by name, email, or account role.
                        </p>
                    </div>

                    <form action="{{ route('users.index') }}" method="GET">

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                            <div class="md:col-span-2">

                                <label class="block text-xs text-gray-400 mb-2">
                                    Search User
                                </label>

                                <input
                                    type="text"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Enter user name or email address..."
                                    class="form-input"
                                >

                            </div>

                            <div>

                                <label class="block text-xs text-gray-400 mb-2">
                                    Account Role
                                </label>

                                <select name="role" class="form-input">

                                    <option value="">All Roles</option>

                                    <option value="administrator" {{ request('role') === 'administrator' ? 'selected' : '' }}>
                                        Administrator
                                    </option>

                                    <option value="operator" {{ request('role') === 'operator' ? 'selected' : '' }}>
                                        Operator
                                    </option>

                                    <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>
                                        Customer
                                    </option>

                                </select>

                            </div>

                        </div>

                        <div class="flex flex-wrap items-center gap-3 mt-5">

                            <button type="submit"
                                    class="bg-burgundy-600 hover:bg-burgundy-500 px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                                Search Users
                            </button>

                            <a href="{{ route('users.index') }}"
                               class="bg-burgundy-800 hover:bg-burgundy-700 border border-burgundy-700 px-5 py-2.5 rounded-lg text-sm text-gray-300 transition">
                                Reset Filter
                            </a>

                            @if(request()->filled('search') || request()->filled('role'))
                                <span class="text-xs text-burgundy-300">
                                    Active filters applied
                                </span>
                            @endif

                        </div>

                    </form>

                </div>

                <!-- USER TABLE -->
                <div class="overflow-x-auto custom-scroll">

                    <table class="w-full text-left text-sm whitespace-nowrap">

                        <thead class="bg-burgundy-900/70 text-gray-500 text-[10px] uppercase tracking-wider">

                            <tr>
                                <th class="px-6 py-4">User</th>
                                <th class="px-6 py-4">Email Address</th>
                                <th class="px-6 py-4">Phone</th>
                                <th class="px-6 py-4">Role</th>
                                <th class="px-6 py-4">Registered</th>
                                <th class="px-6 py-4">Actions</th>
                            </tr>

                        </thead>

                        <tbody class="divide-y divide-burgundy-700/20">

                            @forelse($users as $item)

                                <tr class="hover:bg-burgundy-700/10 transition">

                                    <!-- USER -->
                                    <td class="px-6 py-5">

                                        <div class="flex items-center gap-3">

                                            <div class="w-9 h-9 rounded-xl bg-burgundy-700 flex items-center justify-center text-sm font-bold text-burgundy-200">
                                                {{ strtoupper(substr($item->name, 0, 1)) }}
                                            </div>

                                            <span class="font-medium text-white">
                                                {{ $item->name }}
                                            </span>

                                        </div>

                                    </td>

                                    <!-- EMAIL -->
                                    <td class="px-6 py-5 text-gray-400">
                                        {{ $item->email }}
                                    </td>

                                    <!-- PHONE -->
                                    <td class="px-6 py-5 text-gray-400">
                                        {{ $item->phone ?? '-' }}
                                    </td>

                                    <!-- ROLE -->
                                    <td class="px-6 py-5">

                                        @if($item->role === 'administrator')

                                            <span class="inline-flex px-3 py-1.5 rounded-full text-[10px] font-semibold border bg-burgundy-500/10 text-burgundy-300 border-burgundy-500/20">
                                                Administrator
                                            </span>

                                        @elseif($item->role === 'operator')

                                            <span class="inline-flex px-3 py-1.5 rounded-full text-[10px] font-semibold border bg-amber-500/10 text-amber-400 border-amber-500/20">
                                                Operator
                                            </span>

                                        @else

                                            <span class="inline-flex px-3 py-1.5 rounded-full text-[10px] font-semibold border bg-emerald-500/10 text-emerald-400 border-emerald-500/20">
                                                Customer
                                            </span>

                                        @endif

                                    </td>

                                    <!-- REGISTERED DATE -->
                                    <td class="px-6 py-5 text-gray-400">
                                        {{ $item->created_at?->format('d M Y') ?? '-' }}
                                    </td>

                                    <!-- ACTIONS -->
                                    <td class="px-6 py-5">

                                        <div class="flex items-center gap-4">

                                            <a href="{{ route('users.edit', $item) }}"
                                               class="text-burgundy-300 hover:text-white transition font-medium">
                                                Edit
                                            </a>

                                            @if($item->id !== auth()->id())

                                                <form action="{{ route('users.destroy', $item) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this user?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="text-red-400 hover:text-red-300 transition font-medium">
                                                        Delete
                                                    </button>

                                                </form>

                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">

                                        <div class="text-4xl text-gray-600 mb-3">
                                            ♙
                                        </div>

                                        <p class="text-gray-300 font-medium">
                                            No users found
                                        </p>

                                        <p class="text-gray-500 text-xs mt-2">
                                            No user accounts match your search or filter.
                                        </p>

                                        <a href="{{ route('users.index') }}"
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
                <div class="p-6 border-t border-burgundy-700/30 pagination">
                    {{ $users->appends(request()->query())->links() }}
                </div>

            </section>

            <!-- FOOTER -->
            <footer class="py-8 text-center text-[10px] text-gray-600 tracking-wider">
                CARGOTRACE © {{ date('Y') }}. GLOBAL SHIPMENT VISIBILITY PLATFORM.
            </footer>

        </div>

    </main>

</div>

</body>
</html>

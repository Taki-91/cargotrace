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
                            300: '#D47791',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: Inter, sans-serif;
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
            background: rgba(168, 50, 85, .12);
            color: white;
        }

        .nav-active {
            background: linear-gradient(100deg, #641C35, #842443);
            color: white;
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
    </style>
</head>

<body class="min-h-screen bg-burgundy-950 text-white">

@php
    $role = auth()->user()->role;
@endphp

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="hidden lg:flex flex-col w-64 fixed inset-y-0 left-0 bg-burgundy-900 border-r border-burgundy-700/50">

        <div class="h-20 flex items-center px-6 border-b border-burgundy-700/50">
            <div>
                <h1 class="text-xl font-bold tracking-wide">CargoTrace</h1>
                <p class="text-xs text-burgundy-300 mt-1">Logistics Platform</p>
            </div>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2">

            <p class="text-[10px] uppercase tracking-widest text-slate-500 px-3 mb-3">
                Main Menu
            </p>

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

            @if($role === 'administrator')
                <p class="text-[10px] uppercase tracking-widest text-slate-500 px-3 pt-7 mb-3">
                    Administration
                </p>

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
            @endif

        </nav>

        <div class="p-5 border-t border-burgundy-700/50">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-burgundy-600 flex items-center justify-center font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <p class="text-sm font-semibold truncate">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-xs text-burgundy-300 capitalize">
                        {{ $role }}
                    </p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full text-left text-sm text-slate-400 hover:text-white transition">
                    ↪ Sign Out
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 lg:ml-64">

        <!-- HEADER -->
        <header class="h-20 border-b border-burgundy-700/40 flex items-center justify-between px-6 lg:px-10 bg-burgundy-950/90">

            <div>
                <p class="text-xs text-slate-500">Administration / Users</p>
                <h2 class="text-lg font-semibold">User Management</h2>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('notifications.index') }}"
                   class="text-slate-400 hover:text-white text-lg">
                    ♧
                </a>

                <div class="hidden sm:block text-right">
                    <p class="text-sm font-medium">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-burgundy-300 capitalize">{{ $role }}</p>
                </div>

                <div class="w-9 h-9 rounded-full bg-burgundy-600 flex items-center justify-center font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>

        </header>

        <div class="p-6 lg:p-10 max-w-7xl mx-auto">

            <!-- PAGE TITLE -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-8">

                <div>
                    <p class="text-sm text-burgundy-300 mb-2">System Administration</p>
                    <h1 class="text-3xl font-bold">User Management</h1>
                    <p class="text-slate-400 text-sm mt-2">
                        Manage CargoTrace system users and access permissions.
                    </p>
                </div>

                <a href="{{ route('users.create') }}"
                   class="inline-flex items-center justify-center gap-2 bg-burgundy-600 hover:bg-burgundy-500 px-5 py-3 rounded-xl text-sm font-semibold transition">
                    <span class="text-lg">+</span>
                    Add New User
                </a>

            </div>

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
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

                <div class="glass rounded-2xl p-6">
                    <p class="text-sm text-slate-400">Total Users</p>
                    <div class="flex items-end justify-between mt-3">
                        <h3 class="text-3xl font-bold tabular-nums">
                            {{ $users->total() }}
                        </h3>
                        <span class="text-xs text-burgundy-300">Matching Accounts</span>
                    </div>
                </div>

                <div class="glass rounded-2xl p-6">
                    <p class="text-sm text-slate-400">Administrators</p>
                    <div class="flex items-end justify-between mt-3">
                        <h3 class="text-3xl font-bold text-burgundy-300 tabular-nums">
                            {{ \App\Models\User::where('role', 'administrator')->count() }}
                        </h3>
                        <span class="text-xs text-slate-500">System Access</span>
                    </div>
                </div>

                <div class="glass rounded-2xl p-6">
                    <p class="text-sm text-slate-400">Operators & Customers</p>
                    <div class="flex items-end justify-between mt-3">
                        <h3 class="text-3xl font-bold text-emerald-400 tabular-nums">
                            {{ \App\Models\User::whereIn('role', ['operator', 'customer'])->count() }}
                        </h3>
                        <span class="text-xs text-slate-500">Standard Accounts</span>
                    </div>
                </div>

            </div>

            <!-- USER TABLE -->
            <div class="glass rounded-2xl overflow-hidden">

                <div class="p-6 border-b border-burgundy-700/40 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h3 class="font-semibold text-lg">Registered Users</h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Manage user accounts and their assigned roles.
                        </p>
                    </div>

                    <span class="text-xs text-burgundy-300 bg-burgundy-700/30 px-3 py-2 rounded-lg">
                        {{ $users->total() }} Total Accounts
                    </span>
                </div>

                <!-- SEARCH & FILTER -->
                <div class="p-6 border-b border-burgundy-700/40 bg-burgundy-900/20">

                    <div class="mb-4">
                        <h3 class="text-sm font-semibold">Search & Filter</h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Find users by name, email address, or account role.
                        </p>
                    </div>

                    <form action="{{ route('users.index') }}" method="GET">

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                            <!-- SEARCH -->
                            <div class="md:col-span-2">
                                <label class="block text-xs text-slate-400 mb-2">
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

                            <!-- ROLE FILTER -->
                            <div>
                                <label class="block text-xs text-slate-400 mb-2">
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

                        <!-- BUTTONS -->
                        <div class="flex flex-wrap items-center gap-3 mt-5">

                            <button type="submit"
                                    class="bg-burgundy-600 hover:bg-burgundy-500 px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                                Search Users
                            </button>

                            <a href="{{ route('users.index') }}"
                               class="bg-burgundy-800 hover:bg-burgundy-700 border border-burgundy-700 px-5 py-2.5 rounded-lg text-sm text-slate-300 transition">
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

                <!-- TABLE -->
                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-burgundy-900/80 text-slate-400 uppercase text-[11px] tracking-wider">
                            <tr>
                                <th class="px-6 py-4">User</th>
                                <th class="px-6 py-4">Email Address</th>
                                <th class="px-6 py-4">Phone</th>
                                <th class="px-6 py-4">Role</th>
                                <th class="px-6 py-4">Registered</th>
                                <th class="px-6 py-4">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-burgundy-700/30">

                            @forelse($users as $user)

                                <tr class="hover:bg-burgundy-800/40 transition">

                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full bg-burgundy-700 flex items-center justify-center text-sm font-bold text-burgundy-200">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>

                                            <span class="font-medium text-white">
                                                {{ $user->name }}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="px-6 py-5 text-slate-400">
                                        {{ $user->email }}
                                    </td>

                                    <td class="px-6 py-5 text-slate-400">
                                        {{ $user->phone ?? '-' }}
                                    </td>

                                    <td class="px-6 py-5">
                                        @if($user->role === 'administrator')
                                            <span class="bg-burgundy-500/20 text-burgundy-300 border border-burgundy-500/30 px-3 py-1.5 rounded-full text-xs">
                                                Administrator
                                            </span>
                                        @elseif($user->role === 'operator')
                                            <span class="bg-amber-500/10 text-amber-400 border border-amber-500/20 px-3 py-1.5 rounded-full text-xs">
                                                Operator
                                            </span>
                                        @else
                                            <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-3 py-1.5 rounded-full text-xs">
                                                Customer
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-5 text-slate-400">
                                        {{ $user->created_at->format('d M Y') }}
                                    </td>

                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-4">

                                            <a href="{{ route('users.edit', $user) }}"
                                               class="text-burgundy-300 hover:text-white transition font-medium">
                                                Edit
                                            </a>

                                            @if($user->id !== auth()->id())
                                                <form action="{{ route('users.destroy', $user) }}"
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
                                        <div class="text-4xl text-slate-600 mb-3">♙</div>
                                        <p class="text-slate-300 font-medium">No users found</p>
                                        <p class="text-slate-500 text-xs mt-2">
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
                <div class="p-6 border-t border-burgundy-700/40 pagination">
                    {{ $users->links() }}
                </div>

            </div>

            <p class="text-center text-xs text-slate-600 mt-8">
                CargoTrace Logistics Platform · User Administration
            </p>

        </div>

    </main>

</div>

</body>
</html>

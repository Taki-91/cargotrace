<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User | CargoTrace</title>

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
            border-radius: 10px;
            padding: 12px 14px;
            color: white;
            font-size: 14px;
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

        select option {
            background: #27121B;
            color: white;
        }

        /* SIDEBAR SCROLLBAR */
        .sidebar-menu {
            scrollbar-width: thin;
            scrollbar-color: #641C35 #1E0D15;
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-menu::-webkit-scrollbar-track {
            background: #1E0D15;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: #641C35;
            border-radius: 10px;
        }
    </style>
</head>

<body class="min-h-screen bg-burgundy-950 text-white">

@php
    $user = auth()->user();
    $role = $user->role;
    $isAdmin = $role === 'administrator';
    $canViewLogistics = in_array($role, ['administrator', 'operator']);
@endphp

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="hidden lg:flex flex-col w-64 fixed inset-y-0 left-0 bg-burgundy-900 border-r border-burgundy-700/50 overflow-hidden z-40">

        <!-- LOGO -->
        <div class="h-20 min-h-20 flex items-center px-6 border-b border-burgundy-700/50">
            <div>
                <h1 class="text-xl font-bold tracking-wide">CargoTrace</h1>
                <p class="text-xs text-burgundy-300 mt-1">Logistics Platform</p>
            </div>
        </div>

        <!-- NAVIGATION -->
        <nav class="sidebar-menu flex-1 min-h-0 overflow-y-auto overflow-x-hidden px-4 py-6 space-y-2">

            <p class="text-[10px] uppercase tracking-widest text-slate-500 px-3 mb-3">
                Main Menu
            </p>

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

            @if($canViewLogistics)
                <p class="text-[10px] uppercase tracking-widest text-slate-500 px-3 pt-7 mb-3">
                    Logistics Management
                </p>

                <a href="{{ route('carriers.index') }}" class="nav-link">
                    <span>◇</span>
                    Carriers
                </a>

                <a href="{{ route('locations.index') }}" class="nav-link">
                    <span>⌖</span>
                    Locations
                </a>
            @endif

            @if($isAdmin)
                <p class="text-[10px] uppercase tracking-widest text-slate-500 px-3 pt-7 mb-3">
                    Administration
                </p>

                <a href="{{ route('users.index') }}" class="nav-link nav-active">
                    <span>♙</span>
                    User Management
                </a>

                <a href="{{ route('audit-logs.index') }}" class="nav-link">
                    <span>≡</span>
                    Audit Logs
                </a>
            @endif

        </nav>

        <!-- USER PROFILE -->
        <div class="shrink-0 p-5 border-t border-burgundy-700/50 bg-burgundy-900">

            <div class="flex items-center gap-3 mb-4">

                <div class="w-10 h-10 rounded-full bg-burgundy-600 flex items-center justify-center font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <p class="text-sm font-semibold truncate">
                        {{ $user->name }}
                    </p>

                    <p class="text-xs text-burgundy-300 capitalize">
                        {{ $role }}
                    </p>
                </div>

            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="w-full text-left text-sm text-slate-400 hover:text-white transition">
                    ↪ Sign Out
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 lg:ml-64 min-w-0">

        <!-- HEADER -->
        <header class="h-20 border-b border-burgundy-700/40 flex items-center justify-between px-6 lg:px-10 bg-burgundy-950/90">

            <div>
                <p class="text-xs text-slate-500">
                    Administration / Users / Create
                </p>

                <h2 class="text-lg font-semibold">
                    Add New User
                </h2>
            </div>

            <div class="flex items-center gap-4">

                <a href="{{ route('notifications.index') }}"
                   class="text-slate-400 hover:text-white text-lg">
                    ♧
                </a>

                <div class="hidden sm:block text-right">
                    <p class="text-sm font-medium">
                        {{ $user->name }}
                    </p>

                    <p class="text-xs text-burgundy-300 capitalize">
                        {{ $role }}
                    </p>
                </div>

                <div class="w-9 h-9 rounded-full bg-burgundy-600 flex items-center justify-center font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

            </div>

        </header>

        <!-- PAGE CONTENT -->
        <div class="p-6 lg:p-10 max-w-5xl mx-auto">

            <!-- PAGE TITLE -->
            <div class="mb-8">

                <a href="{{ route('users.index') }}"
                   class="text-sm text-burgundy-300 hover:text-white transition">
                    ← Back to User Management
                </a>

                <div class="mt-6">
                    <p class="text-sm text-burgundy-300 mb-2">
                        System Administration
                    </p>

                    <h1 class="text-3xl font-bold">
                        Create New User
                    </h1>

                    <p class="text-sm text-slate-400 mt-2">
                        Register a new account and assign its system access role.
                    </p>
                </div>

            </div>

            <!-- FORM CARD -->
            <div class="glass rounded-2xl overflow-hidden">

                <!-- CARD HEADER -->
                <div class="p-6 lg:p-8 border-b border-burgundy-700/40">

                    <div class="flex items-center gap-4">

                        <div class="w-12 h-12 rounded-xl bg-burgundy-600/30 border border-burgundy-500/30 flex items-center justify-center text-2xl">
                            ♙
                        </div>

                        <div>
                            <h2 class="font-semibold text-lg">
                                Account Information
                            </h2>

                            <p class="text-xs text-slate-500 mt-1">
                                Complete the information below to create an account.
                            </p>
                        </div>

                    </div>

                </div>

                <!-- FORM -->
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf

                    <div class="p-6 lg:p-8 space-y-6">

                        <!-- PERSONAL INFORMATION -->
                        <div>

                            <h3 class="text-sm font-semibold text-burgundy-300 uppercase tracking-wider mb-5">
                                Personal Information
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                <!-- NAME -->
                                <div class="md:col-span-2">

                                    <label class="block text-sm font-medium mb-2">
                                        Full Name <span class="text-red-400">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ old('name') }}"
                                        placeholder="Enter full name"
                                        required
                                        class="form-input"
                                    >

                                    @error('name')
                                        <p class="text-red-400 text-xs mt-2">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                <!-- EMAIL -->
                                <div>

                                    <label class="block text-sm font-medium mb-2">
                                        Email Address <span class="text-red-400">*</span>
                                    </label>

                                    <input
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        placeholder="example@email.com"
                                        required
                                        class="form-input"
                                    >

                                    @error('email')
                                        <p class="text-red-400 text-xs mt-2">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                <!-- PHONE -->
                                <div>

                                    <label class="block text-sm font-medium mb-2">
                                        Phone Number
                                    </label>

                                    <input
                                        type="text"
                                        name="phone"
                                        value="{{ old('phone') }}"
                                        placeholder="Enter phone number"
                                        class="form-input"
                                    >

                                    @error('phone')
                                        <p class="text-red-400 text-xs mt-2">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                            </div>

                        </div>

                        <div class="border-t border-burgundy-700/40"></div>

                        <!-- ACCOUNT SECURITY -->
                        <div>

                            <h3 class="text-sm font-semibold text-burgundy-300 uppercase tracking-wider mb-5">
                                Account Security
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                <!-- PASSWORD -->
                                <div>

                                    <label class="block text-sm font-medium mb-2">
                                        Password <span class="text-red-400">*</span>
                                    </label>

                                    <input
                                        type="password"
                                        name="password"
                                        placeholder="Enter password"
                                        required
                                        class="form-input"
                                    >

                                    @error('password')
                                        <p class="text-red-400 text-xs mt-2">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                <!-- CONFIRM PASSWORD -->
                                <div>

                                    <label class="block text-sm font-medium mb-2">
                                        Confirm Password <span class="text-red-400">*</span>
                                    </label>

                                    <input
                                        type="password"
                                        name="password_confirmation"
                                        placeholder="Confirm password"
                                        required
                                        class="form-input"
                                    >

                                </div>

                            </div>

                        </div>

                        <div class="border-t border-burgundy-700/40"></div>

                        <!-- ROLE CONFIGURATION -->
                        <div>

                            <h3 class="text-sm font-semibold text-burgundy-300 uppercase tracking-wider mb-5">
                                Access Configuration
                            </h3>

                            <div>

                                <label class="block text-sm font-medium mb-2">
                                    User Role <span class="text-red-400">*</span>
                                </label>

                                <select name="role" required class="form-input">

                                    <option value="customer" {{ old('role') === 'customer' ? 'selected' : '' }}>
                                        Customer
                                    </option>

                                    <option value="operator" {{ old('role') === 'operator' ? 'selected' : '' }}>
                                        Logistics Operator
                                    </option>

                                    <option value="administrator" {{ old('role') === 'administrator' ? 'selected' : '' }}>
                                        Administrator
                                    </option>

                                </select>

                                @error('role')
                                    <p class="text-red-400 text-xs mt-2">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <p class="text-xs text-slate-500 mt-2">
                                    Select the access level that determines which features the user can access.
                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- FORM ACTIONS -->
                    <div class="px-6 lg:px-8 py-5 border-t border-burgundy-700/40 flex flex-col sm:flex-row justify-end gap-3">

                        <a href="{{ route('users.index') }}"
                           class="text-center bg-burgundy-800 hover:bg-burgundy-700 border border-burgundy-700 px-6 py-3 rounded-xl text-sm font-medium transition">
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="bg-burgundy-600 hover:bg-burgundy-500 px-6 py-3 rounded-xl text-sm font-semibold transition"
                        >
                            Create User
                        </button>

                    </div>

                </form>

            </div>

            <!-- FOOTER -->
            <p class="text-center text-xs text-slate-600 mt-8">
                CargoTrace Logistics Platform · User Administration
            </p>

        </div>

    </main>

</div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Location | CargoTrace</title>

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

        .form-input {
            width: 100%;
            background: #1E0D15;
            border: 1px solid #4A2635;
            border-radius: 9px;
            padding: 12px 14px;
            color: white;
            font-size: 13px;
            outline: none;
            transition: .2s;
        }

        .form-input:focus {
            border-color: #A83255;
            box-shadow: 0 0 0 2px rgba(168, 50, 85, .15);
        }

        .form-label {
            display: block;
            color: #D6C8CE;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 9px;
        }

        .section-title {
            font-size: 15px;
            font-weight: 600;
            color: white;
        }

        .section-description {
            color: #8F7C85;
            font-size: 12px;
            margin-top: 5px;
        }

        ::-webkit-scrollbar {
            width: 6px;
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

            @if($role === 'administrator')

                <p class="text-[10px] uppercase tracking-widest text-gray-500 font-semibold px-3 mt-8 mb-3">
                    Administration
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
                    CargoTrace / Administration / Locations / Edit
                </p>

                <h2 class="text-sm font-semibold mt-1">
                    Edit Location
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
        <main class="p-5 md:p-8 max-w-6xl mx-auto">

            <!-- PAGE HEADING -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">

                <div>
                    <p class="text-burgundy-300 text-[11px] font-semibold tracking-[2px] uppercase">
                        Global Logistics Network
                    </p>

                    <h1 class="text-2xl md:text-3xl font-bold mt-2">
                        Edit Location
                    </h1>

                    <p class="text-gray-500 text-sm mt-2">
                        Update the registered location information.
                    </p>
                </div>

                <a href="{{ route('locations.index') }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-burgundy-700 text-gray-300 text-xs hover:bg-burgundy-800 transition">
                    ← Back to Locations
                </a>

            </div>

            <!-- CURRENT LOCATION -->
            <div class="glass rounded-xl p-5 mb-6 flex items-center gap-4">

                <div class="w-11 h-11 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center text-xl">
                    ⌖
                </div>

                <div class="min-w-0">
                    <p class="text-[10px] uppercase tracking-widest text-gray-500">
                        Currently Editing
                    </p>

                    <h3 class="font-semibold text-sm mt-1 truncate">
                        {{ $location->name }}
                    </h3>

                    <p class="text-xs text-gray-500 mt-1">
                        {{ $location->city }}, {{ $location->country }}
                    </p>
                </div>

            </div>

            <!-- ERROR MESSAGES -->
            @if($errors->any())
                <div class="bg-red-950/40 border border-red-800/60 rounded-xl p-4 mb-6">

                    <div class="flex items-center gap-2 text-red-300 font-semibold text-sm mb-2">
                        <span>⚠</span>
                        Please check the following errors
                    </div>

                    <ul class="list-disc list-inside text-xs text-red-300/90 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            <!-- FORM -->
            <form action="{{ route('locations.update', $location) }}"
                  method="POST"
                  class="space-y-6">

                @csrf
                @method('PUT')

                <!-- LOCATION INFORMATION -->
                <section class="glass rounded-2xl overflow-hidden">

                    <div class="p-5 md:p-6 border-b border-burgundy-700/40 flex items-center gap-3">

                        <div class="w-10 h-10 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center text-lg">
                            ⌖
                        </div>

                        <div>
                            <h2 class="section-title">Location Information</h2>
                            <p class="section-description">
                                Update the name and address details of this location.
                            </p>
                        </div>

                    </div>

                    <div class="p-5 md:p-6">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="form-label">
                                    Location Name <span class="text-red-400">*</span>
                                </label>

                                <input type="text"
                                       name="name"
                                       value="{{ old('name', $location->name) }}"
                                       required
                                       class="form-input">
                            </div>

                            <div>
                                <label class="form-label">
                                    City <span class="text-red-400">*</span>
                                </label>

                                <input type="text"
                                       name="city"
                                       value="{{ old('city', $location->city) }}"
                                       required
                                       class="form-input">
                            </div>

                            <div>
                                <label class="form-label">State / Province</label>

                                <input type="text"
                                       name="state"
                                       value="{{ old('state', $location->state) }}"
                                       class="form-input">
                            </div>

                            <div>
                                <label class="form-label">
                                    Country <span class="text-red-400">*</span>
                                </label>

                                <input type="text"
                                       name="country"
                                       value="{{ old('country', $location->country) }}"
                                       required
                                       class="form-input">
                            </div>

                            <div>
                                <label class="form-label">Postal Code</label>

                                <input type="text"
                                       name="postal_code"
                                       value="{{ old('postal_code', $location->postal_code) }}"
                                       class="form-input">
                            </div>

                            <div>
                                <label class="form-label">Full Address</label>

                                <input type="text"
                                       name="address"
                                       value="{{ old('address', $location->address) }}"
                                       class="form-input">
                            </div>

                        </div>

                    </div>

                </section>

                <!-- GEOGRAPHIC COORDINATES -->
                <section class="glass rounded-2xl overflow-hidden">

                    <div class="p-5 md:p-6 border-b border-burgundy-700/40 flex items-center gap-3">

                        <div class="w-10 h-10 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center text-lg">
                            ◎
                        </div>

                        <div>
                            <h2 class="section-title">Geographic Coordinates</h2>
                            <p class="section-description">
                                Update the geographical position used by the global shipment map.
                            </p>
                        </div>

                    </div>

                    <div class="p-5 md:p-6">

                        <div class="bg-burgundy-900/50 border border-burgundy-700/30 rounded-xl p-4 mb-5">

                            <div class="flex items-start gap-3">
                                <span class="text-burgundy-300 text-lg">ⓘ</span>

                                <p class="text-xs text-gray-400 leading-relaxed">
                                    Coordinates determine where this location appears on the CargoTrace global map. Enter decimal coordinates for better accuracy.
                                </p>
                            </div>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="form-label">Latitude</label>

                                <input type="number"
                                       step="any"
                                       name="latitude"
                                       value="{{ old('latitude', $location->latitude) }}"
                                       class="form-input">
                            </div>

                            <div>
                                <label class="form-label">Longitude</label>

                                <input type="number"
                                       step="any"
                                       name="longitude"
                                       value="{{ old('longitude', $location->longitude) }}"
                                       class="form-input">
                            </div>

                        </div>

                    </div>

                </section>

                <!-- ACTIONS -->
                <div class="glass rounded-2xl p-5 flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-4">

                    <p class="text-[11px] text-gray-500">
                        <span class="text-red-400">*</span> Required fields
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3">

                        <a href="{{ route('locations.index') }}"
                           class="px-5 py-3 rounded-lg border border-burgundy-700 text-gray-300 text-xs font-medium text-center hover:bg-burgundy-800 transition">
                            Cancel
                        </a>

                        <button type="submit"
                                class="px-6 py-3 rounded-lg bg-gradient-to-r from-burgundy-600 to-burgundy-500 hover:from-burgundy-500 hover:to-burgundy-400 text-white text-xs font-semibold shadow-lg shadow-burgundy-950/40 transition">
                            Update Location
                        </button>

                    </div>

                </div>

            </form>

            <footer class="text-center text-[10px] text-gray-600 py-8">
                CargoTrace Logistics Platform · Location Management
            </footer>

        </main>

    </div>

</div>

</body>
</html>

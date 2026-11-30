<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Carrier | CargoTrace</title>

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

        .form-input option {
            background: #1E0D15;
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
                    <a href="{{ route('carriers.index') }}" class="nav-link nav-active">
                        <span>◇</span>
                        Carriers
                    </a>

                    <a href="{{ route('locations.index') }}" class="nav-link">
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
                    CargoTrace / Administration / Carriers / Edit
                </p>
                <h2 class="text-sm font-semibold mt-1">
                    Edit Carrier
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
        <main class="p-5 md:p-8 max-w-6xl mx-auto">

            <!-- PAGE HEADING -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">

                <div>
                    <p class="text-burgundy-300 text-[11px] font-semibold tracking-[2px] uppercase">
                        Logistics Management
                    </p>

                    <h1 class="text-2xl md:text-3xl font-bold mt-2">
                        Edit Carrier
                    </h1>

                    <p class="text-gray-500 text-sm mt-2">
                        Update information for
                        <span class="text-burgundy-300 font-medium">{{ $carrier->name }}</span>.
                    </p>
                </div>

                <a href="{{ route('carriers.index') }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-burgundy-700 text-gray-300 text-xs hover:bg-burgundy-800 transition">
                    ← Back to Carriers
                </a>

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
            <form action="{{ route('carriers.update', $carrier) }}"
                  method="POST"
                  class="space-y-6">

                @csrf
                @method('PUT')

                <!-- CARRIER INFORMATION -->
                <section class="glass rounded-2xl overflow-hidden">

                    <div class="p-5 md:p-6 border-b border-burgundy-700/40 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center text-lg">
                            ◇
                        </div>

                        <div>
                            <h2 class="section-title">Carrier Information</h2>
                            <p class="section-description">
                                Update the carrier's name and identification code.
                            </p>
                        </div>
                    </div>

                    <div class="p-5 md:p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="form-label">
                                    Carrier Name <span class="text-red-400">*</span>
                                </label>

                                <input type="text"
                                       name="name"
                                       value="{{ old('name', $carrier->name) }}"
                                       required
                                       class="form-input">
                            </div>

                            <div>
                                <label class="form-label">
                                    Carrier Code <span class="text-red-400">*</span>
                                </label>

                                <input type="text"
                                       name="code"
                                       value="{{ old('code', $carrier->code) }}"
                                       required
                                       class="form-input">
                            </div>

                        </div>
                    </div>

                </section>

                <!-- CONTACT INFORMATION -->
                <section class="glass rounded-2xl overflow-hidden">

                    <div class="p-5 md:p-6 border-b border-burgundy-700/40 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center text-lg">
                            ☎
                        </div>

                        <div>
                            <h2 class="section-title">Contact Information</h2>
                            <p class="section-description">
                                Update the carrier's contact details and website.
                            </p>
                        </div>
                    </div>

                    <div class="p-5 md:p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="form-label">Contact Email</label>

                                <input type="email"
                                       name="contact_email"
                                       value="{{ old('contact_email', $carrier->contact_email) }}"
                                       class="form-input">
                            </div>

                            <div>
                                <label class="form-label">Phone Number</label>

                                <input type="text"
                                       name="phone"
                                       value="{{ old('phone', $carrier->phone) }}"
                                       class="form-input">
                            </div>

                            <div class="md:col-span-2">
                                <label class="form-label">Website</label>

                                <input type="url"
                                       name="website"
                                       value="{{ old('website', $carrier->website) }}"
                                       class="form-input">
                            </div>

                        </div>
                    </div>

                </section>

                <!-- SERVICE CONFIGURATION -->
                <section class="glass rounded-2xl overflow-hidden">

                    <div class="p-5 md:p-6 border-b border-burgundy-700/40 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center text-lg">
                            ▤
                        </div>

                        <div>
                            <h2 class="section-title">Service Configuration</h2>
                            <p class="section-description">
                                Update the carrier's service category and availability.
                            </p>
                        </div>
                    </div>

                    <div class="p-5 md:p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="form-label">Service Type</label>

                                <select name="service_type" class="form-input">
                                    <option value="">Select Service</option>

                                    <option value="Air Freight"
                                        @selected(old('service_type', $carrier->service_type) === 'Air Freight')>
                                        Air Freight
                                    </option>

                                    <option value="Sea Freight"
                                        @selected(old('service_type', $carrier->service_type) === 'Sea Freight')>
                                        Sea Freight
                                    </option>

                                    <option value="Land Freight"
                                        @selected(old('service_type', $carrier->service_type) === 'Land Freight')>
                                        Land Freight
                                    </option>

                                    <option value="Express Delivery"
                                        @selected(old('service_type', $carrier->service_type) === 'Express Delivery')>
                                        Express Delivery
                                    </option>

                                    <option value="Multimodal"
                                        @selected(old('service_type', $carrier->service_type) === 'Multimodal')>
                                        Multimodal
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="form-label">
                                    Carrier Status <span class="text-red-400">*</span>
                                </label>

                                <select name="is_active" required class="form-input">
                                    <option value="1"
                                        @selected(old('is_active', (string) $carrier->is_active) == '1')>
                                        Active
                                    </option>

                                    <option value="0"
                                        @selected(old('is_active', (string) $carrier->is_active) == '0')>
                                        Inactive
                                    </option>
                                </select>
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

                        <a href="{{ route('carriers.index') }}"
                           class="px-5 py-3 rounded-lg border border-burgundy-700 text-gray-300 text-xs font-medium text-center hover:bg-burgundy-800 transition">
                            Cancel
                        </a>

                        <button type="submit"
                                class="px-6 py-3 rounded-lg bg-gradient-to-r from-burgundy-600 to-burgundy-500 hover:from-burgundy-500 hover:to-burgundy-400 text-white text-xs font-semibold shadow-lg shadow-burgundy-950/40 transition">
                            Update Carrier
                        </button>

                    </div>
                </div>

            </form>

            <footer class="text-center text-[10px] text-gray-600 py-8">
                CargoTrace Logistics Platform · Carrier Management
            </footer>

        </main>
    </div>
</div>

</body>
</html>

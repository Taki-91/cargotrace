<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Shipment | CargoTrace</title>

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
    $role = auth()->user()->role;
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
                    <span>▦</span>
                    Dashboard
                </a>

                <a href="{{ route('shipments.index') }}" class="nav-link nav-active">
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
                    CargoTrace / Shipments / Edit
                </p>
                <h2 class="text-sm font-semibold mt-1">
                    Edit Shipment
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
                        Shipment Management
                    </p>

                    <h1 class="text-2xl md:text-3xl font-bold mt-2">
                        Edit Shipment
                    </h1>

                    <p class="text-gray-500 text-sm mt-2">
                        Update shipment details and recipient information.
                    </p>
                </div>

                <a href="{{ route('shipments.show', $shipment) }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-burgundy-700 text-gray-300 text-xs hover:bg-burgundy-800 transition">
                    ← Back to Shipment Details
                </a>

            </div>

            <!-- ERROR MESSAGES -->
            @if ($errors->any())
                <div class="bg-red-950/40 border border-red-800/60 rounded-xl p-4 mb-6">
                    <div class="flex items-center gap-2 text-red-300 font-semibold text-sm mb-2">
                        <span>⚠</span>
                        Please check the following errors
                    </div>

                    <ul class="list-disc list-inside text-xs text-red-300/90 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORM -->
            <form action="{{ route('shipments.update', $shipment) }}"
                  method="POST"
                  class="space-y-6">

                @csrf
                @method('PUT')

                <!-- CUSTOMER INFORMATION -->
                <section class="glass rounded-2xl overflow-hidden">

                    <div class="p-5 md:p-6 border-b border-burgundy-700/40 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center text-lg">
                            ♙
                        </div>

                        <div>
                            <h2 class="section-title">Customer Information</h2>
                            <p class="section-description">Manage the customer assigned to this shipment.</p>
                        </div>
                    </div>

                    <div class="p-5 md:p-6">
                        <div class="max-w-xl">
                            <label class="form-label">
                                Shipment Owner <span class="text-red-400">*</span>
                            </label>

                            <select name="user_id" class="form-input" required>
                                <option value="">Select customer</option>

                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        @selected(old('user_id', $shipment->user_id) == $customer->id)>
                                        {{ $customer->name }} ({{ $customer->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                </section>

                <!-- SHIPPING INFORMATION -->
                <section class="glass rounded-2xl overflow-hidden">

                    <div class="p-5 md:p-6 border-b border-burgundy-700/40 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center text-lg">
                            ▤
                        </div>

                        <div>
                            <h2 class="section-title">Shipping Information</h2>
                            <p class="section-description">Update carrier, route, weight, and delivery estimate.</p>
                        </div>
                    </div>

                    <div class="p-5 md:p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="form-label">Carrier <span class="text-red-400">*</span></label>

                                <select name="carrier_id" class="form-input" required>
                                    @foreach ($carriers as $carrier)
                                        <option value="{{ $carrier->id }}"
                                            @selected(old('carrier_id', $shipment->carrier_id) == $carrier->id)>
                                            {{ $carrier->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="form-label">Weight (kg) <span class="text-red-400">*</span></label>

                                <input type="number"
                                       step="0.01"
                                       min="0.01"
                                       name="weight"
                                       value="{{ old('weight', $shipment->weight) }}"
                                       required
                                       class="form-input">
                            </div>

                            <div>
                                <label class="form-label">Origin <span class="text-red-400">*</span></label>

                                <select name="origin_location_id" class="form-input" required>
                                    @foreach ($locations as $location)
                                        <option value="{{ $location->id }}"
                                            @selected(old('origin_location_id', $shipment->origin_location_id) == $location->id)>
                                            {{ $location->name }} ({{ $location->city }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="form-label">Destination <span class="text-red-400">*</span></label>

                                <select name="destination_location_id" class="form-input" required>
                                    @foreach ($locations as $location)
                                        <option value="{{ $location->id }}"
                                            @selected(old('destination_location_id', $shipment->destination_location_id) == $location->id)>
                                            {{ $location->name }} ({{ $location->city }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="form-label">Shipping Cost (IDR) <span class="text-red-400">*</span></label>

                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       name="shipping_cost"
                                       value="{{ old('shipping_cost', $shipment->shipping_cost) }}"
                                       required
                                       class="form-input">
                            </div>

                            <div>
                                <label class="form-label">Estimated Delivery</label>

                                <input type="datetime-local"
                                       name="estimated_delivery_at"
                                       value="{{ old('estimated_delivery_at', $shipment->estimated_delivery_at?->format('Y-m-d\TH:i')) }}"
                                       class="form-input">
                            </div>

                        </div>
                    </div>

                </section>

                <!-- RECIPIENT INFORMATION -->
                <section class="glass rounded-2xl overflow-hidden">

                    <div class="p-5 md:p-6 border-b border-burgundy-700/40 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center text-lg">
                            ⌖
                        </div>

                        <div>
                            <h2 class="section-title">Recipient Information</h2>
                            <p class="section-description">Update recipient contact and delivery details.</p>
                        </div>
                    </div>

                    <div class="p-5 md:p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="form-label">Recipient Name <span class="text-red-400">*</span></label>

                                <input type="text"
                                       name="recipient_name"
                                       value="{{ old('recipient_name', $shipment->recipient_name) }}"
                                       required
                                       class="form-input">
                            </div>

                            <div>
                                <label class="form-label">Recipient Phone</label>

                                <input type="text"
                                       name="recipient_phone"
                                       value="{{ old('recipient_phone', $shipment->recipient_phone) }}"
                                       class="form-input">
                            </div>

                            <div class="md:col-span-2">
                                <label class="form-label">Recipient Address</label>

                                <textarea name="recipient_address"
                                          rows="3"
                                          class="form-input resize-y">{{ old('recipient_address', $shipment->recipient_address) }}</textarea>
                            </div>

                        </div>
                    </div>

                </section>

                <!-- ADDITIONAL NOTES -->
                <section class="glass rounded-2xl overflow-hidden">

                    <div class="p-5 md:p-6 border-b border-burgundy-700/40 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-burgundy-600/20 text-burgundy-300 flex items-center justify-center text-lg">
                            ≡
                        </div>

                        <div>
                            <h2 class="section-title">Additional Notes</h2>
                            <p class="section-description">Internal instructions or other shipment information.</p>
                        </div>
                    </div>

                    <div class="p-5 md:p-6">
                        <label class="form-label">Notes</label>

                        <textarea name="notes"
                                  rows="4"
                                  placeholder="Enter additional shipment instructions..."
                                  class="form-input resize-y">{{ old('notes', $shipment->notes) }}</textarea>
                    </div>

                </section>

                <!-- ACTIONS -->
                <div class="glass rounded-2xl p-5 flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-4">

                    <p class="text-[11px] text-gray-500">
                        Changes will be saved to this shipment.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3">

                        <a href="{{ route('shipments.show', $shipment) }}"
                           class="px-5 py-3 rounded-lg border border-burgundy-700 text-gray-300 text-xs font-medium text-center hover:bg-burgundy-800 transition">
                            Cancel
                        </a>

                        <button type="submit"
                                class="px-6 py-3 rounded-lg bg-gradient-to-r from-burgundy-600 to-burgundy-500 hover:from-burgundy-500 hover:to-burgundy-400 text-white text-xs font-semibold shadow-lg shadow-burgundy-950/40 transition">
                            Save Changes
                        </button>

                    </div>
                </div>

            </form>

            <footer class="text-center text-[10px] text-gray-600 py-8">
                CargoTrace Logistics Platform · Shipment Management
            </footer>

        </main>
    </div>
</div>

</body>
</html>

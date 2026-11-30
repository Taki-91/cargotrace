<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delayed Shipments | CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        burgundy: {
                            950: '#1a080d',
                            900: '#2b0d16',
                            800: '#421321',
                            700: '#5c1b2d',
                            600: '#7c263d',
                            500: '#a33750'
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="min-h-screen bg-burgundy-950 text-white">

    @php
        $unreadCount = $unreadCount ?? $unreadNotifications ?? 0;
    @endphp

    <nav class="bg-burgundy-900 border-b border-burgundy-800">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap justify-between items-center gap-4">

            <a href="{{ route('dashboard') }}" class="text-2xl font-bold tracking-wide">
                Cargo<span class="text-red-400">Trace</span>
            </a>

            <div class="flex items-center gap-5 text-sm">

                <a href="{{ route('dashboard') }}"
                   class="text-burgundy-200 hover:text-white transition">
                    Dashboard
                </a>

                <a href="{{ route('shipments.index') }}"
                   class="text-burgundy-200 hover:text-white transition">
                    Shipments
                </a>

                <span class="text-orange-400 font-semibold">
                    Delayed Shipments
                </span>

                <x-notification-bell />

                <div class="hidden sm:block border-l border-burgundy-700 pl-4">
                    <p class="text-white text-sm font-medium">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-burgundy-300 text-xs capitalize">
                        {{ auth()->user()->role }}
                    </p>
                </div>

            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-8">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-8">

            <div>
                <p class="text-orange-400 text-xs font-bold tracking-[0.2em]">
                    OPERATIONAL MONITORING
                </p>

                <h1 class="text-3xl font-bold mt-2">
                    Delayed Shipments
                </h1>

                <p class="text-burgundy-300 text-sm mt-2">
                    Monitor shipments that have passed their estimated delivery time.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center justify-center bg-burgundy-800 hover:bg-burgundy-700 border border-burgundy-700 px-5 py-3 rounded-xl text-sm transition">
                Back to Dashboard
            </a>

        </div>

        <!-- SUMMARY -->
        <div class="bg-burgundy-900 border border-orange-900/50 rounded-2xl p-6 mb-8">

            <div class="flex justify-between items-start gap-4">

                <div>
                    <p class="text-burgundy-300 text-sm">
                        Total Delayed Shipments
                    </p>

                    <h2 class="text-4xl font-bold text-orange-400 mt-3 tabular-nums">
                        {{ $shipments->total() }}
                    </h2>

                    <p class="text-burgundy-400 text-xs mt-3">
                        Shipments past estimated delivery and not yet delivered.
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-orange-500/10 border border-orange-500/20 flex items-center justify-center text-orange-400 text-2xl">
                    !
                </div>

            </div>
        </div>

        <!-- SHIPMENT TABLE -->
        <div class="bg-burgundy-900 border border-burgundy-800 rounded-2xl overflow-hidden">

            <div class="p-6 border-b border-burgundy-800">
                <h2 class="text-lg font-semibold">
                    Delayed Shipment List
                </h2>

                <p class="text-burgundy-300 text-sm mt-1">
                    Review shipment details and current delivery status.
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-burgundy-800/80 text-burgundy-200">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Tracking Number</th>
                            <th class="px-6 py-4 font-semibold">Carrier</th>
                            <th class="px-6 py-4 font-semibold">Origin</th>
                            <th class="px-6 py-4 font-semibold">Destination</th>
                            <th class="px-6 py-4 font-semibold">Estimated Delivery</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-burgundy-800">

                        @forelse($shipments as $shipment)

                            <tr class="hover:bg-burgundy-800/40 transition">

                                <td class="px-6 py-4 font-semibold text-red-300 whitespace-nowrap">
                                    {{ $shipment->tracking_number }}
                                </td>

                                <td class="px-6 py-4 text-burgundy-100">
                                    {{ $shipment->carrier->name ?? 'N/A' }}
                                </td>

                                <td class="px-6 py-4 text-burgundy-300">
                                    {{ $shipment->originLocation->city ?? 'N/A' }}
                                </td>

                                <td class="px-6 py-4 text-burgundy-300">
                                    {{ $shipment->destinationLocation->city ?? 'N/A' }}
                                </td>

                                <td class="px-6 py-4 text-orange-400 whitespace-nowrap">
                                    {{ $shipment->estimated_delivery_at?->format('d M Y, H:i') ?? 'Not available' }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-orange-500/10 text-orange-400 border border-orange-500/20">
                                        {{ str_replace('_', ' ', $shipment->status) }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <a href="{{ route('shipments.show', $shipment) }}"
                                       class="text-red-300 hover:text-red-200 font-medium whitespace-nowrap transition">
                                        View Details →
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">

                                    <div class="text-3xl mb-3">✓</div>

                                    <p class="text-white font-medium">
                                        No delayed shipments found
                                    </p>

                                    <p class="text-burgundy-400 text-sm mt-2">
                                        All monitored shipments are within their estimated delivery schedule.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="px-6 py-5 border-t border-burgundy-800">
                {{ $shipments->links() }}
            </div>

        </div>

        <footer class="text-center text-burgundy-500 text-xs mt-8">
            CargoTrace Shipment Monitoring System
        </footer>

    </main>

</body>
</html>

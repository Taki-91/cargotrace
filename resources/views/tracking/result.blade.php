<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Result | CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        burgundy: {
                            950: '#16090e',
                            900: '#210d14',
                            800: '#35121e',
                            700: '#501b2b',
                            600: '#76263d',
                            500: '#96344f'
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="min-h-screen bg-burgundy-950 text-slate-100">

    <!-- NAVBAR -->
    <nav class="border-b border-white/10 bg-burgundy-900/90 backdrop-blur">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-5 flex justify-between items-center">

            <a href="{{ route('tracking.index') }}"
               class="text-2xl font-bold tracking-tight">
                Cargo<span class="text-rose-400">Trace</span>
            </a>

            <a href="{{ route('tracking.index') }}"
               class="px-5 py-2.5 rounded-xl bg-burgundy-700 hover:bg-burgundy-600 text-sm font-semibold transition">
                ← Back to Tracking
            </a>

        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 lg:px-10 py-10 lg:py-14">

        <!-- PAGE HEADER -->
        <div class="mb-9">
            <p class="text-rose-400 text-xs font-bold tracking-[0.2em] uppercase">
                Shipment Tracking
            </p>

            <h1 class="text-3xl sm:text-4xl font-bold mt-3">
                Tracking Result
            </h1>

            <p class="text-slate-400 mt-3">
                Shipment information and delivery progress.
            </p>
        </div>

        <!-- TRACKING OVERVIEW -->
        <section class="bg-burgundy-900 border border-white/10 rounded-3xl p-6 sm:p-8 mb-6 shadow-xl shadow-black/10">

            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-7">

                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-widest font-semibold">
                        Tracking Number
                    </p>

                    <h2 class="text-2xl sm:text-3xl font-bold text-rose-400 mt-3 break-all">
                        {{ $shipment->tracking_number }}
                    </h2>

                    <p class="text-sm text-slate-500 mt-2">
                        CargoTrace Shipment Reference
                    </p>
                </div>

                <div class="lg:text-right">
                    <p class="text-xs text-slate-400 uppercase tracking-widest font-semibold">
                        Current Status
                    </p>

                    @php
                        $statusColors = [
                            'CREATED' => 'bg-slate-500/10 text-slate-300 border-slate-500/20',
                            'BOOKED' => 'bg-blue-500/10 text-blue-300 border-blue-500/20',
                            'PICKED_UP' => 'bg-purple-500/10 text-purple-300 border-purple-500/20',
                            'IN_TRANSIT' => 'bg-amber-500/10 text-amber-300 border-amber-500/20',
                            'DELIVERED' => 'bg-emerald-500/10 text-emerald-300 border-emerald-500/20',
                        ];

                        $statusClass = $statusColors[$shipment->status] ?? 'bg-slate-500/10 text-slate-300 border-slate-500/20';
                    @endphp

                    <span class="inline-flex items-center gap-2 mt-3 px-5 py-2.5 rounded-xl border text-sm font-bold {{ $statusClass }}">
                        <span class="w-2 h-2 rounded-full bg-current"></span>
                        {{ str_replace('_', ' ', $shipment->status) }}
                    </span>
                </div>

            </div>

        </section>

        <!-- ROUTE INFORMATION -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">

            <div class="bg-burgundy-900 border border-white/10 rounded-2xl p-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center text-xl">
                        ◎
                    </div>

                    <p class="text-xs font-bold text-slate-400 tracking-widest uppercase">
                        Shipment Origin
                    </p>
                </div>

                <h3 class="text-xl font-bold">
                    {{ $shipment->originLocation->name }}
                </h3>

                <p class="text-sm text-slate-400 mt-2">
                    {{ $shipment->originLocation->city }},
                    {{ $shipment->originLocation->country }}
                </p>

                <div class="mt-5 pt-4 border-t border-white/10">
                    <span class="text-xs text-slate-500">Departure Point</span>
                </div>
            </div>

            <div class="bg-burgundy-900 border border-white/10 rounded-2xl p-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-rose-500/10 text-rose-400 flex items-center justify-center text-xl">
                        ⌖
                    </div>

                    <p class="text-xs font-bold text-slate-400 tracking-widest uppercase">
                        Shipment Destination
                    </p>
                </div>

                <h3 class="text-xl font-bold">
                    {{ $shipment->destinationLocation->name }}
                </h3>

                <p class="text-sm text-slate-400 mt-2">
                    {{ $shipment->destinationLocation->city }},
                    {{ $shipment->destinationLocation->country }}
                </p>

                <div class="mt-5 pt-4 border-t border-white/10">
                    <span class="text-xs text-slate-500">Delivery Destination</span>
                </div>
            </div>

        </section>

        <!-- SHIPMENT INFORMATION -->
        <section class="bg-burgundy-900 border border-white/10 rounded-2xl p-6 sm:p-8 mb-6">

            <div class="flex items-center gap-3 mb-7">
                <div class="w-10 h-10 rounded-xl bg-rose-400/10 text-rose-300 flex items-center justify-center text-xl">
                    ◈
                </div>

                <div>
                    <h2 class="text-lg font-bold">
                        Shipment Information
                    </h2>

                    <p class="text-xs text-slate-500 mt-1">
                        General shipment details
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">

                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">
                        Carrier
                    </p>

                    <p class="font-semibold mt-2">
                        {{ $shipment->carrier->name }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">
                        Shipment Weight
                    </p>

                    <p class="font-semibold mt-2">
                        {{ number_format($shipment->weight, 2) }} kg
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">
                        Estimated Delivery
                    </p>

                    <p class="font-semibold mt-2">
                        {{ $shipment->estimated_delivery_at
                            ? $shipment->estimated_delivery_at->format('d M Y, H:i')
                            : 'Not available' }}
                    </p>
                </div>

            </div>

        </section>

        <!-- TRACKING TIMELINE -->
        <section class="bg-burgundy-900 border border-white/10 rounded-2xl p-6 sm:p-8">

            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 rounded-xl bg-rose-400/10 text-rose-300 flex items-center justify-center text-xl">
                    ◷
                </div>

                <div>
                    <h2 class="text-lg font-bold">
                        Tracking History
                    </h2>

                    <p class="text-xs text-slate-500 mt-1">
                        Recorded shipment activity and location updates
                    </p>
                </div>
            </div>

            @forelse($shipment->trackingEvents as $event)

                <div class="relative pl-9 pb-9 border-l border-rose-400/20 last:border-transparent last:pb-0">

                    <div class="absolute -left-[7px] top-1 w-3.5 h-3.5 rounded-full bg-rose-400 ring-4 ring-burgundy-800"></div>

                    <div class="bg-burgundy-950/70 border border-white/5 rounded-xl p-5">

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                            <h3 class="font-bold text-rose-300">
                                {{ str_replace('_', ' ', $event->status) }}
                            </h3>

                            <span class="text-xs text-slate-500">
                                {{ $event->event_time->format('d M Y, H:i') }}
                            </span>

                        </div>

                        <p class="text-sm text-slate-300 leading-relaxed mt-3">
                            {{ $event->description }}
                        </p>

                        @if($event->location)
                            <div class="flex items-start gap-2 mt-4 text-xs text-slate-500">
                                <span class="text-rose-400">⌖</span>

                                <span>
                                    {{ $event->location->name }},
                                    {{ $event->location->city }},
                                    {{ $event->location->country }}
                                </span>
                            </div>
                        @endif

                    </div>

                </div>

            @empty

                <div class="text-center py-12">
                    <div class="text-3xl text-slate-600 mb-4">◷</div>

                    <p class="font-semibold text-slate-300">
                        No Tracking History
                    </p>

                    <p class="text-sm text-slate-500 mt-2">
                        Tracking events have not been recorded for this shipment yet.
                    </p>
                </div>

            @endforelse

        </section>

        <!-- FOOTER -->
        <footer class="text-center mt-10 pb-5">
            <p class="text-sm font-bold">
                Cargo<span class="text-rose-400">Trace</span>
            </p>

            <p class="text-xs text-slate-600 mt-2">
                Global Shipment Visibility & Tracking Platform
            </p>
        </footer>

    </main>

</body>
</html>

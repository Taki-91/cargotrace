<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Tracking | CargoTrace</title>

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
        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-5 flex items-center justify-between">

            <a href="{{ route('tracking.index') }}"
               class="text-2xl font-bold tracking-tight">
                Cargo<span class="text-rose-400">Trace</span>
            </a>

            <div class="flex items-center gap-6">
                <a href="{{ route('tracking.index') }}"
                   class="hidden sm:block text-sm text-rose-300 font-medium">
                    Public Tracking
                </a>

                @auth
                    <a href="{{ route('dashboard') }}"
                       class="px-5 py-2.5 rounded-xl bg-burgundy-700 hover:bg-burgundy-600 text-sm font-semibold transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-5 py-2.5 rounded-xl bg-burgundy-700 hover:bg-burgundy-600 text-sm font-semibold transition">
                        Login
                    </a>
                @endauth
            </div>

        </div>
    </nav>

    <!-- HERO -->
    <main class="max-w-7xl mx-auto px-6 lg:px-10">

        <section class="py-20 lg:py-28">

            <div class="max-w-3xl mx-auto text-center">

                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-rose-400/20 bg-rose-400/5 text-rose-300 text-xs font-semibold tracking-widest uppercase">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    Global Shipment Visibility
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight leading-tight mt-7">
                    Track Your
                    <span class="text-rose-400">Shipment.</span>
                </h1>

                <p class="text-slate-400 text-base sm:text-lg leading-relaxed mt-6 max-w-2xl mx-auto">
                    Stay informed about your delivery. Enter your tracking number
                    to access shipment status and the latest tracking information.
                </p>

            </div>

            <!-- TRACKING FORM -->
            <div class="max-w-3xl mx-auto mt-12">

                <div class="bg-burgundy-900 border border-white/10 rounded-3xl p-6 sm:p-9 shadow-2xl shadow-black/20">

                    <div class="flex items-center gap-4 mb-7">
                        <div class="w-12 h-12 rounded-2xl bg-rose-400/10 border border-rose-400/20 flex items-center justify-center text-2xl">
                            <span>⌕</span>
                        </div>

                        <div>
                            <h2 class="text-lg font-bold">
                                Shipment Lookup
                            </h2>

                            <p class="text-sm text-slate-400 mt-1">
                                Enter your unique tracking number below.
                            </p>
                        </div>
                    </div>

                    @if(session('error'))
                        <div class="bg-red-500/10 border border-red-500/30 text-red-300 rounded-xl p-4 mb-6 text-sm">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="bg-red-500/10 border border-red-500/30 text-red-300 rounded-xl p-4 mb-6 text-sm">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('tracking.search') }}" method="POST">
                        @csrf

                        <label for="tracking_number"
                               class="block text-sm font-semibold text-slate-300 mb-3">
                            Tracking Number
                        </label>

                        <div class="flex flex-col sm:flex-row gap-3">

                            <input
                                type="text"
                                id="tracking_number"
                                name="tracking_number"
                                value="{{ old('tracking_number') }}"
                                placeholder="Example: CT-123456789"
                                required
                                autocomplete="off"
                                class="flex-1 min-w-0 bg-burgundy-950 border border-white/10 rounded-xl px-5 py-4 text-white placeholder:text-slate-600 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-400/10 transition"
                            >

                            <button
                                type="submit"
                                class="px-8 py-4 rounded-xl bg-rose-700 hover:bg-rose-600 text-white font-bold transition shadow-lg shadow-rose-950/30">
                                Track Shipment
                                <span class="ml-2">→</span>
                            </button>

                        </div>

                        <p class="text-xs text-slate-500 mt-4">
                            Make sure your tracking number is entered correctly.
                        </p>

                    </form>

                </div>

            </div>

        </section>

        <!-- INFORMATION CARDS -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-5 pb-20">

            <div class="bg-burgundy-900/70 border border-white/10 rounded-2xl p-6">
                <div class="w-11 h-11 rounded-xl bg-rose-400/10 flex items-center justify-center text-xl mb-5">
                    ◷
                </div>

                <h3 class="font-bold text-base">
                    Real-time Updates
                </h3>

                <p class="text-sm text-slate-400 leading-relaxed mt-2">
                    Check the latest recorded shipment status and delivery progress.
                </p>
            </div>

            <div class="bg-burgundy-900/70 border border-white/10 rounded-2xl p-6">
                <div class="w-11 h-11 rounded-xl bg-rose-400/10 flex items-center justify-center text-xl mb-5">
                    ◎
                </div>

                <h3 class="font-bold text-base">
                    Shipment Visibility
                </h3>

                <p class="text-sm text-slate-400 leading-relaxed mt-2">
                    View shipment origin, destination, carrier, and tracking timeline.
                </p>
            </div>

            <div class="bg-burgundy-900/70 border border-white/10 rounded-2xl p-6">
                <div class="w-11 h-11 rounded-xl bg-rose-400/10 flex items-center justify-center text-xl mb-5">
                    ◈
                </div>

                <h3 class="font-bold text-base">
                    Easy Access
                </h3>

                <p class="text-sm text-slate-400 leading-relaxed mt-2">
                    Track your shipment using its tracking number without signing in.
                </p>
            </div>

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="border-t border-white/10 bg-burgundy-900/60">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-7 flex flex-col sm:flex-row items-center justify-between gap-3">

            <p class="text-lg font-bold">
                Cargo<span class="text-rose-400">Trace</span>
            </p>

            <p class="text-xs text-slate-500 text-center">
                Global Shipment Visibility & Tracking Platform
            </p>

            <p class="text-xs text-slate-600">
                © {{ date('Y') }} CargoTrace
            </p>

        </div>
    </footer>

</body>
</html>

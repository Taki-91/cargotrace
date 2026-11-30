<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | CargoTrace</title>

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
            background:
                radial-gradient(circle at top left, rgba(132,36,67,.18), transparent 35%),
                #160B10;
        }

        .register-card {
            background: rgba(39,18,27,.92);
            border: 1px solid rgba(168,50,85,.25);
            box-shadow: 0 25px 80px rgba(0,0,0,.35);
        }

        .custom-input {
            background: #1E0D15;
            border: 1px solid #3D1727;
            color: white;
            outline: none;
            transition: .2s;
        }

        .custom-input:focus {
            border-color: #A83255;
            box-shadow: 0 0 0 3px rgba(168,50,85,.12);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-6 text-white">

    <div class="w-full max-w-md py-6">

        <!-- BRAND -->
        <div class="text-center mb-8">

            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-burgundy-600/20 border border-burgundy-500/30 mb-5">
                <span class="text-3xl font-bold text-burgundy-300">C</span>
            </div>

            <h1 class="text-3xl font-bold tracking-wide">
                Cargo<span class="text-burgundy-300">Trace</span>
            </h1>

            <p class="text-slate-400 text-xs tracking-widest uppercase mt-2">
                Global Shipment Visibility Platform
            </p>

        </div>

        <!-- REGISTER CARD -->
        <div class="register-card rounded-2xl p-8">

            <div class="mb-7">
                <p class="text-xs uppercase tracking-widest text-burgundy-300 mb-2">
                    Account Registration
                </p>

                <h2 class="text-2xl font-bold">
                    Create Account
                </h2>

                <p class="text-sm text-slate-400 mt-2">
                    Register to start tracking your shipments.
                </p>
            </div>

            <!-- ERROR MESSAGE -->
            @if ($errors->any())
                <div class="bg-red-900/30 border border-red-700/50 text-red-300 p-4 rounded-xl mb-6 text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- REGISTER FORM -->
            <form action="{{ route('register.post') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="block text-sm text-slate-300 mb-2">
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        autocomplete="name"
                        required
                        class="custom-input w-full rounded-xl px-4 py-3 text-sm"
                    >
                </div>

                <div class="mb-5">
                    <label class="block text-sm text-slate-300 mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email address"
                        autocomplete="email"
                        required
                        class="custom-input w-full rounded-xl px-4 py-3 text-sm"
                    >
                </div>

                <div class="mb-5">
                    <label class="block text-sm text-slate-300 mb-2">
                        Phone Number
                    </label>

                    <input
                        type="text"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="Enter your phone number"
                        autocomplete="tel"
                        class="custom-input w-full rounded-xl px-4 py-3 text-sm"
                    >
                </div>

                <div class="mb-5">
                    <label class="block text-sm text-slate-300 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Create a password"
                        autocomplete="new-password"
                        required
                        class="custom-input w-full rounded-xl px-4 py-3 text-sm"
                    >
                </div>

                <div class="mb-7">
                    <label class="block text-sm text-slate-300 mb-2">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="Confirm your password"
                        autocomplete="new-password"
                        required
                        class="custom-input w-full rounded-xl px-4 py-3 text-sm"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full bg-burgundy-600 hover:bg-burgundy-500 text-white font-semibold py-3.5 rounded-xl transition duration-200 shadow-lg shadow-burgundy-950/40"
                >
                    Create Account
                </button>

            </form>

            <div class="border-t border-burgundy-700/40 mt-7 pt-6">

                <p class="text-center text-sm text-slate-400">
                    Already have an account?

                    <a href="{{ route('login') }}"
                        class="text-burgundy-300 hover:text-white font-semibold transition">
                        Sign In
                    </a>
                </p>

            </div>

        </div>

        <!-- FOOTER -->
        <div class="text-center mt-7">
            <p class="text-xs text-slate-600">
                CargoTrace Logistics Platform
            </p>

            <p class="text-[10px] text-slate-700 mt-2">
                Secure Shipment Management System
            </p>
        </div>

    </div>

</body>
</html>

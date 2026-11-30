<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User | CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-950 text-slate-100 min-h-screen">

<div class="max-w-3xl mx-auto px-6 py-10">

    <div class="mb-8">
        <a href="{{ route('users.index') }}"
           class="text-cyan-400 hover:text-cyan-300 text-sm">
            ← Back to Users
        </a>

        <h1 class="text-3xl font-bold mt-4">Edit User</h1>
        <p class="text-slate-400 mt-2">
            Update user information and access permissions.
        </p>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-xl p-7">

        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-5">

                <div>
                    <label class="block text-sm mb-2">Full Name</label>
                    <input type="text" name="name"
                           value="{{ old('name', $user->name) }}"
                           required
                           class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-cyan-400">

                    @error('name')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm mb-2">Email Address</label>
                    <input type="email" name="email"
                           value="{{ old('email', $user->email) }}"
                           required
                           class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-cyan-400">

                    @error('email')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm mb-2">Phone Number</label>
                    <input type="text" name="phone"
                           value="{{ old('phone', $user->phone) }}"
                           class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-cyan-400">

                    @error('phone')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm mb-2">New Password</label>
                    <input type="password" name="password"
                           placeholder="Leave blank to keep current password"
                           class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-cyan-400">

                    @error('password')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm mb-2">Confirm New Password</label>
                    <input type="password" name="password_confirmation"
                           class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-cyan-400">
                </div>

                <div>
                    <label class="block text-sm mb-2">User Role</label>

                    <select name="role" required
                            class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-cyan-400">

                        <option value="customer" {{ old('role', $user->role) === 'customer' ? 'selected' : '' }}>
                            Customer
                        </option>

                        <option value="operator" {{ old('role', $user->role) === 'operator' ? 'selected' : '' }}>
                            Logistics Operator
                        </option>

                        <option value="administrator" {{ old('role', $user->role) === 'administrator' ? 'selected' : '' }}>
                            Administrator
                        </option>

                    </select>

                    @error('role')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="flex justify-end gap-3 mt-8">

                <a href="{{ route('users.index') }}"
                   class="bg-slate-800 hover:bg-slate-700 px-5 py-3 rounded-lg">
                    Cancel
                </a>

                <button type="submit"
                        class="bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-semibold px-5 py-3 rounded-lg">
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>

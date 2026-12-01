<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User | CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800 min-h-screen">

<div class="max-w-4xl mx-auto px-6 py-10">

    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('users.index') }}"
           class="inline-flex items-center text-sm text-gray-500 hover:text-blue-600 transition">
            ← Back to Users
        </a>

        <div class="mt-5">
            <h1 class="text-2xl font-bold text-gray-900">Edit User</h1>
            <p class="text-sm text-gray-500 mt-1">
                Update user information and access permissions.
            </p>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm">

        <div class="px-7 py-5 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">User Information</h2>
            <p class="text-sm text-gray-500 mt-1">
                Modify the account details below.
            </p>
        </div>

        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="p-7 space-y-6">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Full Name
                    </label>
                    <input type="text" name="name"
                           value="{{ old('name', $user->name) }}"
                           required
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('name')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Email Address
                    </label>
                    <input type="email" name="email"
                           value="{{ old('email', $user->email) }}"
                           required
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('email')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Phone Number
                    </label>
                    <input type="text" name="phone"
                           value="{{ old('phone', $user->phone) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('phone')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="border-t border-gray-100 pt-6">
                    <h3 class="font-semibold text-gray-800 mb-1">Password Settings</h3>
                    <p class="text-sm text-gray-500 mb-5">
                        Leave password fields blank to keep the current password.
                    </p>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                New Password
                            </label>
                            <input type="password" name="password"
                                   placeholder="Enter new password"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('password')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Confirm New Password
                            </label>
                            <input type="password" name="password_confirmation"
                                   placeholder="Confirm new password"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-6">
                    <h3 class="font-semibold text-gray-800 mb-1">Access Permissions</h3>
                    <p class="text-sm text-gray-500 mb-5">
                        Select the role assigned to this account.
                    </p>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        User Role
                    </label>

                    <select name="role" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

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
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 px-7 py-5 bg-gray-50 border-t border-gray-100 rounded-b-xl">

                <a href="{{ route('users.index') }}"
                   class="px-5 py-2.5 text-sm font-medium text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                    Cancel
                </a>

                <button type="submit"
                        class="px-5 py-2.5 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>

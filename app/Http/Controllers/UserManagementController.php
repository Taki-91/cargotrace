<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:100',
            'role' => 'nullable|in:administrator,operator,customer',
        ]);

        $query = User::query();

        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($validated['role'])) {
            $query->where('role', $validated['role']);
        }

        $users = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:administrator,operator,customer',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'entity_type' => 'User',
            'entity_id' => $user->id,
            'description' => "Created user: {$user->name} ({$user->email}), Role: {$user->role}",
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => 'nullable|string|max:30',
            'role' => 'required|in:administrator,operator,customer',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'entity_type' => 'User',
            'entity_id' => $user->id,
            'description' => "Updated user: {$user->name} ({$user->email}), Role: {$user->role}",
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'You cannot delete your own account.'
            );
        }

        if ($user->shipments()->exists()) {
            return back()->with(
                'error',
                'User cannot be deleted because they own existing shipments.'
            );
        }

        $userName = $user->name;
        $userEmail = $user->email;
        $userRole = $user->role;
        $userId = $user->id;

        $user->delete();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'entity_type' => 'User',
            'entity_id' => $userId,
            'description' => "Deleted user: {$userName} ({$userEmail}), Role: {$userRole}",
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User deleted successfully.');
    }
}

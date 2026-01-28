<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Admin cannot see superadmin
        if ($user->role === 'admin') {
            $users = User::where('role', '!=', 'superadmin')->orderBy('name')->get();
        } else {
            $users = User::orderBy('name')->get();
        }

        return view('user.index', compact('users'));
    }

    public function create()
    {
        $roles = $this->getAvailableRoles();
        return view('user.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,leader_kasir,kasir,manajer',
            'pin' => 'nullable|string|min:4|max:6',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);
        
        ActivityLog::log('create_user', $user, 'User created');

        return redirect()->route('user.index')
            ->with('success', 'User berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $user = User::findOrFail($id);
        
        // Admin cannot see superadmin
        if (auth()->user()->role === 'admin' && $user->role === 'superadmin') {
            abort(403, 'Unauthorized access');
        }

        return view('user.show', compact('user'));
    }

    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        
        // Admin cannot edit superadmin
        if (auth()->user()->role === 'admin' && $user->role === 'superadmin') {
            abort(403, 'Unauthorized access');
        }

        $roles = $this->getAvailableRoles();
        return view('user.edit', compact('user', 'roles'));
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        
        // Admin cannot update superadmin
        if (auth()->user()->role === 'admin' && $user->role === 'superadmin') {
            abort(403, 'Unauthorized access');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,leader_kasir,kasir,manajer',
            'pin' => 'nullable|string|min:4|max:6',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);
        
        ActivityLog::log('update_user', $user, 'User updated');

        return redirect()->route('user.index')
            ->with('success', 'User berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $currentUser = auth()->user();
        $user = User::findOrFail($id);

        // Only superadmin can soft delete
        if ($currentUser->role !== 'superadmin') {
            return redirect()->route('user.index')
                ->with('error', 'Anda tidak memiliki izin untuk menghapus user');
        }

        // Cannot delete yourself
        if ($user->id === $currentUser->id) {
            return redirect()->route('user.index')
                ->with('error', 'Tidak dapat menghapus akun sendiri');
        }

        $user->delete();
        
        ActivityLog::log('delete_user', $user, 'User deleted');

        return redirect()->route('user.index')
            ->with('success', 'User berhasil dihapus');
    }

    /**
     * Form ubah/generate PIN untuk user yang sedang login
     * (misalnya role leader_kasir).
     */
    public function editPin()
    {
        $user = auth()->user();

        return view('user.edit-pin', compact('user'));
    }

    /**
     * Simpan PIN baru untuk user yang sedang login.
     */
    public function updatePin(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'pin' => 'required|string|min:4|max:6|confirmed',
        ]);

        // Setter pin di model akan otomatis melakukan hash
        $user->pin = $validated['pin'];
        $user->save();

        ActivityLog::log('update_pin', $user, 'User PIN updated');

        return redirect()->route('dashboard')
            ->with('success', 'PIN berhasil diperbarui');
    }

    private function getAvailableRoles()
    {
        $user = auth()->user();
        
        if ($user->role === 'superadmin') {
            return [
                'admin' => 'Admin',
                'leader_kasir' => 'Leader Kasir',
                'kasir' => 'Kasir',
                'manajer' => 'Manajer',
            ];
        } else {
            return [
                'leader_kasir' => 'Leader Kasir',
                'kasir' => 'Kasir',
                'manajer' => 'Manajer',
            ];
        }
    }
}

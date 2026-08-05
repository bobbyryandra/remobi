<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        $query = User::orderBy('created_at', 'desc');

        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        if ($role = request('role')) {
            $query->where('role', $role);
        }
        if ($status = request('status')) {
            $query->where('status', $status);
        }

        $users = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => User::count(),
            'aktif' => User::where('status', 'aktif')->count(),
            'superadmin' => User::where('role', 'superadmin')->count(),
            'nonaktif' => User::where('status', 'nonaktif')->count(),
        ];
        return view('users.index', compact('users', 'stats'));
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
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:superadmin,admin,operator,cs',
            'phone' => 'nullable|string|max:30',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        unset($validated['password_confirmation']);

        User::create($validated);

        session()->flash('success', 'User berhasil ditambahkan.');
        return redirect()->route('users.index');
    }

    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return view('users.show', compact('user'));
    }

    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:superadmin,admin,operator,cs',
            'phone' => 'nullable|string|max:30',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }
        unset($validated['password_confirmation']);

        $user->update($validated);

        session()->flash('success', 'User berhasil diperbarui.');
        return redirect()->route('users.index');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        session()->flash('success', 'User berhasil dihapus.');
        return redirect()->route('users.index');
    }
}

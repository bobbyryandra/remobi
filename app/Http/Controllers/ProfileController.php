<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = User::first();
        return view('profile.show', compact('user'));
    }

    public function settings()
    {
        $user = User::first();
        return view('profile.settings', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = User::first();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
        ]);

        $user->update($validated);

        session()->flash('success', 'Profil berhasil diperbarui.');
        return redirect()->route('profile.settings');
    }

    public function updateAvatar(Request $request)
    {
        $user = User::first();

        $request->validate([
            'avatar' => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        // Hapus avatar lama
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Simpan avatar baru
        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar' => $path]);

        session()->flash('success', 'Foto profil berhasil diperbarui.');
        return redirect()->route('profile.settings');
    }

    public function removeAvatar()
    {
        $user = User::first();

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $user->update(['avatar' => null]);
        }

        session()->flash('success', 'Foto profil berhasil dihapus.');
        return redirect()->route('profile.settings');
    }

    public function updatePassword(Request $request)
    {
        $user = User::first();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!password_verify($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah.']);
        }

        $user->update(['password' => $validated['password']]);

        session()->flash('success', 'Password berhasil diubah.');
        return redirect()->route('profile.settings');
    }
}

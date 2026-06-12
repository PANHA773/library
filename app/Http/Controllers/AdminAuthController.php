<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminAuthController extends Controller
{
    private const ADMIN_EMAIL = 'panha@gmail.com';
    private const ADMIN_PASSWORD = '12345678';

    public function showLogin()
    {
        if (session('admin_authenticated')) {
            return redirect()->route('admin.index');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if ($credentials['email'] !== self::ADMIN_EMAIL || $credentials['password'] !== self::ADMIN_PASSWORD) {
            return back()->withErrors(['email' => 'Invalid admin credentials.'])->onlyInput('email');
        }

        session([
            'admin_authenticated' => true,
            'admin_name' => 'Panha',
            'admin_email' => self::ADMIN_EMAIL,
        ]);

        return redirect()->route('admin.index');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_authenticated', 'admin_name', 'admin_email']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $avatarPath = session('admin_avatar');

        if ($request->hasFile('avatar')) {
            if ($avatarPath && Storage::disk('public')->exists($avatarPath)) {
                Storage::disk('public')->delete($avatarPath);
            }

            $avatarPath = $request->file('avatar')->store('admin-avatars', 'public');
        }

        session([
            'admin_name' => $data['name'],
            'admin_email' => $data['email'],
            'admin_avatar' => $avatarPath,
        ]);

        return redirect()->route('admin.profile')->with('status', 'Profile updated successfully.');
    }
}

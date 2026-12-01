<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showLoginForm()
    {
        return $this->showLogin();
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function showRegisterForm()
    {
        return $this->showRegister();
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $guestRole = Role::firstOrCreate(['nama_role' => 'Guest']);

        $user = User::create([
            'role_id' => $guestRole->id,
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('guest.dashboard');
    }

    public function processRegister(Request $request)
    {
        if (! $request->filled('nama') && $request->filled('name')) {
            $request->merge(['nama' => $request->input('name')]);
        }

        return $this->register($request);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials)) {
            return back()
                ->with('error', 'Email atau password salah.')
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $role = Auth::user()->role->nama_role ?? null;

        if ($role === 'Admin') {
            return redirect()->intended(route('admin.dashboard'));
        }

        if ($role === 'Staff') {
            return redirect()->intended(route('staff.dashboard'));
        }

        if ($role === 'Guest') {
            return redirect()->intended(route('guest.dashboard'));
        }

        Auth::logout();

        return redirect()->route('login')->with('error', 'Role pengguna tidak dikenali.');
    }

    public function processLogin(Request $request)
    {
        return $this->login($request);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

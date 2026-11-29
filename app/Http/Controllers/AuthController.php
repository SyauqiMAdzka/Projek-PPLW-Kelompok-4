<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = [
            'email' => $request->email,
            'password' => $request->password
        ];

        if (Auth::attempt($credentials)) {

    $request->session()->regenerate();

    $role = Auth::user()->role->nama_role ?? null;

    if ($role == 'Admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($role == 'Staff') {
        return redirect()->route('staff.dashboard');
    }

    Auth::logout();

    return redirect()->route('login')
        ->with('error', 'Role pengguna tidak dikenali.');
}

        return back()->with('error', 'Email atau password salah.');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

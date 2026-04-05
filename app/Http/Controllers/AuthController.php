<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Sekolah;

class AuthController extends Controller
{
    // =========================
    // SHOW LOGIN
    // =========================
    public function showLogin()
    {
        return view('login');
    }

    // =========================
    // LOGIN PROCESS
    // =========================
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // ambil user
        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            // Login the user
            Auth::login($user);

            // mapping role
            $role = match ($user->id_role) {
                1 => 'superadmin',
                2 => 'admin',
                default => 'kasir',
            };

            // ambil sekolah (hanya kalau bukan superadmin)
            $sekolah = null;

            if ($user->id_role != 1) {
                $sekolah = Sekolah::where('id_sekolah', $user->id_sekolah)->first();
            }

            // =========================
            // SESSION FIXED
            // =========================
session([
    'id_user' => $user->id_user,
    'nama' => $user->username, // 🔥 TAMBAHKAN INI
    'role' => $role,
    'id_sekolah' => $user->id_role == 1 ? null : $user->id_sekolah,
    'nama_sekolah' => $user->id_role == 1
        ? 'ALL SEKOLAH'
        : ($sekolah->nama_sekolah ?? null)
]);

            // regenerate session (anti 419)
            $request->session()->regenerate();

            // redirect
            return match ($user->id_role) {
                1 => redirect('/dashboard'),
                2 => redirect('/admin/dashboard'),
                default => redirect('/cashier'),
            };
        }

        return back()->with('error', 'Username atau password salah');
    }

    // =========================
    // LOGOUT
    // =========================
    public function logout(Request $request)
    {
        Auth::logout();
        Session::flush();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

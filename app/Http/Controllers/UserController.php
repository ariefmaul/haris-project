<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Sekolah;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // =========================
    // INDEX
    // =========================
    public function index()
    {
        if (session('role') == 'superadmin') {

            $users = User::with(['sekolah', 'role'])->get();
            $sekolah = Sekolah::all(); // semua sekolah

        } else {

            $users = User::with(['sekolah', 'role'])
                ->where('id_sekolah', session('id_sekolah'))
                ->get();

            $sekolah = Sekolah::where('id_sekolah', session('id_sekolah'))->get(); // 🔥 ini punyamu
        }

        $role = Role::all();
        if (session('role') != 'superadmin') {

            return view('admin.users.index', compact('users', 'sekolah', 'role'));
        } else {
            return view('user.index', compact('users', 'sekolah', 'role'));
        }
    }

    // =========================
    // CREATE
    // =========================
    public function create()
    {
        $sekolah = Sekolah::all();
        $role = Role::all();

        return view('admin.users.create', compact('sekolah', 'role'));
    }

    // =========================
    // STORE
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'username' => 'required|unique:tb_user,username',
            'password' => 'required',
            'id_role' => 'required',
        ]);

        // admin gak boleh bikin superadmin
        if (session('role') != 'superadmin' && $request->id_role == 1) {
            return back()->with('error', 'Tidak boleh membuat superadmin');
        }

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'id_role' => $request->id_role,
            'id_sekolah' => session('role') == 'superadmin'
                ? $request->id_sekolah
                : session('id_sekolah'), // 🔥 beda perlakuan
        ]);

        return back()->with('success', 'User berhasil ditambah');
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $user = User::findOrFail($id);

        // 🔥 proteksi admin
        if (session('role') != 'superadmin' &&
            $user->id_sekolah != session('id_sekolah')) {
            abort(403);
        }

        $sekolah = Sekolah::all();
        $role = Role::all();

        return view('admin.users.edit', compact('user', 'sekolah', 'role'));
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // ❌ blok edit superadmin
        if ($user->id_role == 1) {
            abort(403);
        }

        // 🔥 proteksi admin
        if (session('role') != 'superadmin' &&
            $user->id_sekolah != session('id_sekolah')) {
            abort(403);
        }

        $user->nama_lengkap = $request->nama_lengkap;
        $user->username = $request->username;
        $user->id_role = $request->id_role;

        if ($request->password) {
            $user->password = bcrypt($request->password);
        }

        // 🔥 hanya superadmin bisa ubah sekolah
        if (session('role') == 'superadmin') {
            $user->id_sekolah = $request->id_sekolah;
        }

        $user->save();
        if (session('role') != 'superadmin') {
            return redirect('/admin/users')->with('success', 'User berhasil diupdate');
        } else {
            return redirect('/users')->with('success', 'User berhasil diupdate');
        }

    }

    // =========================
    // DELETE
    // =========================

    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // ❌ blok superadmin
        if ($user->id_role == 1) {
            abort(403);
        }

        // 🔥 proteksi admin
        if (session('role') != 'superadmin' &&
            $user->id_sekolah != session('id_sekolah')) {
            abort(403);
        }

        $user->delete();

        return back()->with('success', 'User berhasil dihapus');
    }
}

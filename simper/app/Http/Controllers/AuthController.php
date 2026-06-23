<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Ambil user
        $user = DB::table('users')
            ->where('username', $request->username)
            ->first();

        // Validasi login
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Username atau password salah');
        }

        /*
        |--------------------------------------------------
        | LOGIN ADMIN
        |--------------------------------------------------
        */
        if ($user->role === 'admin') {

            session([
                'user_id' => $user->id,
                'username' => $user->username,
                'role' => 'admin',
            ]);

            return redirect('/admin/dashboard');
        }

        /*
        |--------------------------------------------------
        | LOGIN SISWA
        |--------------------------------------------------
        */
        if ($user->role === 'siswa') {

            // 🔴 FIX: gunakan tabel siswas (BUKAN siswa)
            $siswa = DB::table('siswas')
                ->where('id_user', $user->id)
                ->first();

            if (!$siswa) {
                return back()->with('error', 'Data siswa tidak ditemukan');
            }

            session([
                'user_id' => $user->id,
                'username' => $user->username,
                'role' => 'siswa',
                'id_siswa' => $siswa->id_siswa,      // ⬅️ WAJIB untuk pinjam
                'nama_siswa' => $siswa->nama_lengkap,
            ]);

            return redirect('/siswa/dashboard');
        }

        // Fallback
        return back()->with('error', 'Role tidak valid');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}
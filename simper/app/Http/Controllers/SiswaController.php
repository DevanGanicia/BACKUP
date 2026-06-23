<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    // =========================
    // LIST + SEARCH SISWA
    // =========================
    public function index(Request $request)
    {
        $keyword = $request->search;

        $siswas = Siswa::when($keyword, function ($query) use ($keyword) {
            $query->where('nama_lengkap', 'like', "%{$keyword}%")
                ->orWhere('nis', 'like', "%{$keyword}%")
                ->orWhere('kelas_siswa', 'like', "%{$keyword}%");
        })
            ->orderBy('id_siswa', 'desc')
            ->get();

        return view('admin.siswa.index', compact('siswas', 'keyword'));
    }

    // =========================
    // FORM TAMBAH SISWA
    // =========================
    public function create()
    {
        return view('admin.siswa.create');
    }

    // =========================
    // SIMPAN SISWA + AUTO AKUN
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswas,nis|unique:users,username',
            'nama_lengkap' => 'required|string|max:255',
            'kelas_siswa' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string',
        ]);

        DB::beginTransaction();

        try {
            // 1. Buat akun user siswa
            $userId = DB::table('users')->insertGetId([
                'username' => $request->nis,
                'password' => Hash::make($request->nis), // password default = NIS
                'role' => 'siswa',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 2. Simpan data siswa
            Siswa::create([
                'id_user' => $userId,
                'nis' => $request->nis,
                'nama_lengkap' => $request->nama_lengkap,
                'kelas_siswa' => $request->kelas_siswa,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat' => $request->alamat,
            ]);

            DB::commit();

            return redirect('/admin/siswa')
                ->with('success', 'Data siswa berhasil ditambahkan');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan siswa');
        }
    }

    // =========================
    // FORM EDIT SISWA
    // =========================
    public function edit($id_siswa)
    {
        $siswa = Siswa::findOrFail($id_siswa);
        return view('admin.siswa.edit', compact('siswa'));
    }

    // =========================
    // UPDATE SISWA
    // =========================
    public function update(Request $request, $id_siswa)
    {
        $request->validate([
            'nis' => 'required|unique:siswas,nis,' . $id_siswa . ',id_siswa',
            'nama_lengkap' => 'required',
            'kelas_siswa' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required',
        ]);

        $siswa = Siswa::findOrFail($id_siswa);

        DB::transaction(function () use ($request, $siswa) {

            // update akun user
            DB::table('users')
                ->where('id', $siswa->id_user)
                ->update([
                    'username' => $request->nis,
                    'updated_at' => now(),
                ]);

            // update data siswa
            $siswa->update([
                'nis' => $request->nis,
                'nama_lengkap' => $request->nama_lengkap,
                'kelas_siswa' => $request->kelas_siswa,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat' => $request->alamat,
            ]);
        });

        return redirect('/admin/siswa')
            ->with('success', 'Data siswa berhasil diperbarui');
    }

    // =========================
    // HAPUS SISWA + AKUN
    // =========================
    public function destroy($id_siswa)
    {
        $siswa = Siswa::findOrFail($id_siswa);

        DB::transaction(function () use ($siswa) {

            DB::table('users')
                ->where('id', $siswa->id_user)
                ->delete();

            $siswa->delete();
        });

        return redirect('/admin/siswa')
            ->with('success', 'Data siswa berhasil dihapus');
    }
}
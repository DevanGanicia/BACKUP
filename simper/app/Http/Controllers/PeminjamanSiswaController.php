<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanSiswaController extends Controller
{
    // Dashboard siswa: daftar buku (tanpa tampilkan stok)
    // public function index()
    // {
    //     $bukus = Buku::all();

    //     return view('siswa.dashboard', compact('bukus'));
    // }

    public function index(Request $request)
    {
        $query = \App\Models\Buku::where('stok', '>', 0);

        // 🔍 PENCARIAN
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul_buku', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%");
            });
        }

        $bukus = $query->get();

        return view('siswa.dashboard', compact('bukus'));
    }


    // Aksi pinjam buku (TANPA mengurangi stok)
    public function pinjam($id_buku)
    {
        $id_siswa = session('id_siswa');

        if (!$id_siswa) {
            abort(403, 'Sesi siswa tidak ditemukan');
        }

        DB::transaction(function () use ($id_buku, $id_siswa) {
            Peminjaman::create([
                'id_siswa' => $id_siswa,
                'id_buku' => $id_buku,
                'tanggal_pinjam' => now(),
                'status_peminjaman' => 'menunggu', // ⬅️ admin yang konfirmasi
            ]);
        });

        return back()->with(
            'success',
            'Permintaan peminjaman berhasil dikirim dan menunggu konfirmasi admin'
        );
    }

    public function riwayat()
    {
        $id_siswa = session('id_siswa');

        if (!$id_siswa) {
            abort(403, 'Sesi siswa tidak ditemukan');
        }

        $peminjamans = Peminjaman::with('buku')
            ->where('id_siswa', $id_siswa)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('siswa.peminjaman.riwayat', compact('peminjamans'));
    }
}
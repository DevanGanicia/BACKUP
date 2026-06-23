<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanAdminController extends Controller
{
    /**
     * List semua peminjaman
     */
    public function index()
    {
        $peminjamans = Peminjaman::with(['siswa', 'buku'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    /**
     * APPROVE peminjaman
     * - set status dipinjam
     * - set tanggal kembali
     * - kurangi stok buku
     */
    public function approve($id)
    {
        DB::transaction(function () use ($id) {

            $peminjaman = Peminjaman::with('buku')->findOrFail($id);

            // ❌ Cegah approve ulang
            if ($peminjaman->status_peminjaman !== 'menunggu') {
                abort(400, 'Peminjaman sudah diproses');
            }

            // ❌ Cegah stok kosong
            if ($peminjaman->buku->stok <= 0) {
                abort(400, 'Stok buku habis');
            }

            // Update peminjaman
            $peminjaman->update([
                'status_peminjaman' => 'dipinjam',
                'tanggal_kembali' => now()->addDays(7), // ⏰ default 7 hari
            ]);

            // Kurangi stok buku
            $peminjaman->buku->decrement('stok');
        });

        return back()->with('success', 'Peminjaman berhasil disetujui');
    }

    /**
     * KEMBALIKAN buku
     * - set status dikembalikan
     * - tambah stok buku
     */
    public function kembalikan($id)
    {
        DB::transaction(function () use ($id) {

            $peminjaman = Peminjaman::with('buku')->findOrFail($id);

            // ❌ Hanya bisa kembalikan jika dipinjam / terlambat
            if (!in_array($peminjaman->status_peminjaman, ['dipinjam', 'terlambat'])) {
                abort(400, 'Buku tidak dalam status dipinjam');
            }

            // Update status
            $peminjaman->update([
                'status_peminjaman' => 'dikembalikan',
            ]);

            // Tambah stok buku
            $peminjaman->buku->increment('stok');
        });

        return back()->with('success', 'Buku berhasil dikembalikan');
    }
}
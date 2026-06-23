<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Siswa;
use App\Models\Peminjaman;

class DashboardAdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalBuku' => Buku::count(),
            'totalSiswa' => Siswa::count(),
            'dipinjam' => Peminjaman::whereIn('status_peminjaman', ['dipinjam', 'terlambat'])->count(),
            'terbaru' => Peminjaman::with(['siswa', 'buku'])
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
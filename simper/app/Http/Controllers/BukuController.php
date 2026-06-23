<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\StockOpname;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $bukus = Buku::when($search, function ($query, $search) {
            $query->where('isbn', 'like', "%{$search}%")
                ->orWhere('judul_buku', 'like', "%{$search}%")
                ->orWhere('penulis', 'like', "%{$search}%")
                ->orWhere('penerbit', 'like', "%{$search}%");
        })
            ->orderBy('id_buku', 'desc')
            ->get();

        return view('admin.buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('admin.buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'isbn' => 'required|unique:buku,isbn',
            'judul_buku' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4',
            'stok' => 'required|integer|min:0',
        ]);

        Buku::create([
            'isbn' => $request->isbn,
            'judul_buku' => $request->judul_buku,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok' => $request->stok,
        ]);

        return redirect('/admin/buku')
            ->with('success', 'Data buku berhasil ditambahkan');
    }

    public function edit($id_buku)
    {
        $buku = Buku::findOrFail($id_buku);
        return view('admin.buku.edit', compact('buku'));
    }

    public function update(Request $request, $id_buku)
    {
        $request->validate([
            'isbn' => 'required|unique:buku,isbn,' . $id_buku . ',id_buku',
            'judul_buku' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4',
            'stok' => 'required|integer|min:0',
        ]);

        $buku = Buku::findOrFail($id_buku);

        $buku->update([
            'isbn' => $request->isbn,
            'judul_buku' => $request->judul_buku,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok' => $request->stok,
        ]);

        return redirect('/admin/buku')
            ->with('success', 'Data buku berhasil diperbarui');
    }

    public function destroy($id_buku)
    {
        $buku = Buku::findOrFail($id_buku);

        DB::transaction(function () use ($buku) {
            $buku->delete();
        });

        return redirect('/admin/buku')
            ->with('success', 'Data buku berhasil dihapus');
    }

    public function stockOpname()
    {
        $bukus = Buku::all();
        return view('admin.buku.stock_opname', compact('bukus'));
    }

    public function storeStockOpname(Request $request)
    {
        $request->validate([
            'id_buku' => 'required',
            'stok_fisik' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $buku = Buku::findOrFail($request->id_buku);

        DB::transaction(function () use ($request, $buku) {

            $selisih = $request->stok_fisik - $buku->stok;

            StockOpname::create([
                'id_buku' => $buku->id_buku,
                'tanggal_opname' => now(),
                'stok_sistem' => $buku->stok,
                'stok_fisik' => $request->stok_fisik,
                'selisih' => $selisih,
                'keterangan' => $request->keterangan,
            ]);

            // update stok buku
            $buku->update([
                'stok' => $request->stok_fisik
            ]);
        });

        return redirect('/admin/buku')
            ->with('success', 'Stock opname berhasil disimpan');
    }

    public function detail($id_buku)
    {
        $buku = Buku::findOrFail($id_buku);

        $riwayat = StockOpname::where('id_buku', $id_buku)
            ->orderBy('tanggal_opname', 'desc')
            ->get();

        return view('admin.buku.detail', compact('buku', 'riwayat'));
    }


}
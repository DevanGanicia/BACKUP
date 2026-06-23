<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Manajemen Buku</title>
    <style>
    * {
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        margin: 0;
        background: #f4f6f8;
    }

    /* ===== LAYOUT ===== */
    .wrapper {
        display: flex;
        min-height: 100vh;
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
        width: 240px;
        background: linear-gradient(180deg, #0b9444, #0a6c34);
        color: white;
        padding: 20px;
    }

    .menu a {
        display: block;
        padding: 12px 14px;
        margin-bottom: 8px;
        border-radius: 8px;
        color: white;
        text-decoration: none;
    }

    .menu a.active,
    .menu a:hover {
        background: rgba(255, 255, 255, .2);
    }

    .logo-box {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid rgba(255, 255, 255, .25);
    }

    .logo-box img {
        width: 56px;
        height: 56px;
        object-fit: contain;
    }

    .logo-text h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
    }

    .logo-text p {
        margin: 2px 0;
        font-size: 12px;
        opacity: 0.9;
    }

    .logo-text span {
        font-size: 11px;
        opacity: 0.85;
    }

    /* ===== CONTENT ===== */
    .content {
        flex: 1;
        padding: 24px 30px;
        background: white;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .btn-add {
        background: #16a34a;
        color: white;
        border: none;
        padding: 10px 16px;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        font-weight: 600;
    }

    /* ===== TABLE ===== */
    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
    }

    thead {
        background: #e9f7ef;
    }

    th {
        padding: 14px 12px;
        font-size: 14px;
        font-weight: 600;
        color: #166534;
        text-align: left;
        white-space: nowrap;
    }

    td {
        padding: 14px 12px;
        font-size: 14px;
        border-bottom: 1px solid #eee;
        vertical-align: middle;
    }

    tbody tr:hover {
        background: #f9fafb;
    }

    /* ALIGNMENT KHUSUS */
    th:nth-child(1),
    td:nth-child(1),
    th:nth-child(6),
    td:nth-child(6),
    th:nth-child(7),
    td:nth-child(7),
    th:last-child,
    td:last-child {
        text-align: center;
    }

    /* ===== AKSI ===== */
    .aksi {
        display: flex;
        justify-content: center;
        gap: 12px;
    }

    .btn-icon {
        border: none;
        background: none;
        cursor: pointer;
        font-size: 16px;
        padding: 6px;
        border-radius: 6px;
    }

    .btn-icon:hover {
        background: #f3f4f6;
    }

    .btn-edit {
        color: #16a34a;
    }

    .btn-delete {
        color: #dc2626;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 16px;
    }
    </style>
</head>

<body>
    <div class="wrapper">
        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="logo-box"> <img src="{{ asset('images/logo.png') }}" alt="Logo">
                <div class="logo-text">
                    <h3>SIMPER</h3>
                    <p>Sistem Informasi Perpustakaan</p> <span>MA Islamiyah Senori</span>
                </div>
            </div>
            <div class="menu"> <a href="/admin/dashboard">🏠 Dasbor</a> <a href="/admin/peminjaman">📦 Peminjaman</a> <a
                    href="/admin/buku" class="active">📚 Buku</a> <a href="/admin/siswa">👥 Siswa</a> </div>
        </div> <!-- CONTENT -->
        <div class="content">
            @include('partials.navbar-admin')

            @if(session('success')) <div class="alert-success"> {{ session('success') }} </div> @endif
            <div class="header" style="display:flex;gap:10px;align-items:center;">
                <h2 style="flex:1;">📚 Manajemen Buku</h2> <a href="/admin/buku/stock-opname" class="btn-add"
                    style="background:#0d6efd;"> 📦 Stock Opname </a> <a href="/admin/buku/create" class="btn-add"> +
                    Tambah Buku </a>
            </div>
            <form method="GET" action="/admin/buku" style="margin-bottom:15px; display:flex; gap:8px;"> <input
                    type="text" name="search" placeholder="Cari buku (ISBN, judul, penulis, penerbit)..."
                    value="{{ request('search') }}"
                    style=" padding:8px 12px; border-radius:6px; border:1px solid #ccc; width:260px; "> <button
                    type="submit"
                    style=" padding:8px 14px; background:#198754; color:white; border:none; border-radius:6px; cursor:pointer; ">
                    Cari </button> @if(request('search')) <a href="/admin/buku"
                    style=" padding:8px 14px; background:#e5e7eb; color:#333; border-radius:6px; text-decoration:none; display:flex; align-items:center; ">
                    Reset </a> @endif </form>
            <table>
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th style="width:120px;">ISBN</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th style="width:80px;">Tahun</th>
                        <th style="width:70px;">Stok</th>
                        <th style="width:90px;">Aksi</th>
                    </tr>
                </thead>
                <tbody> @forelse($bukus as $i => $buku) <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $buku->isbn }}</td>
                        <td>{{ $buku->judul_buku }}</td>
                        <td>{{ $buku->penulis }}</td>
                        <td>{{ $buku->penerbit }}</td>
                        <td>{{ $buku->tahun_terbit }}</td>
                        <td>{{ $buku->stok }}</td>
                        <td class="aksi"> <a href="/admin/buku/{{ $buku->id_buku }}/edit"
                                class="btn-icon btn-edit">✏️</a> <a href="/admin/buku/{{ $buku->id_buku }}/detail"
                                class="btn-icon" style="color:#0d6efd;"> 📦 </a>
                            <form action="/admin/buku/{{ $buku->id_buku }}" method="POST"
                                onsubmit="return confirm('Yakin hapus buku?')"> @csrf @method('DELETE') <button
                                    class="btn-icon btn-delete">🗑️</button> </form>
                        </td>
                    </tr> @empty <tr>
                        <td colspan="8">Belum ada data buku</td>
                    </tr> @endforelse </tbody>
            </table>
        </div>
    </div>
</body>

</html>
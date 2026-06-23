<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>

    <style>
    * {
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        margin: 0;
        background: #f4f6f8;
    }

    .wrapper {
        display: flex;
        min-height: 100vh;
    }

    /* SIDEBAR */
    .sidebar {
        width: 250px;
        background: linear-gradient(180deg, #0b9444, #0a6c34);
        color: #fff;
        padding: 20px;
    }

    .logo {
        display: flex;
        gap: 12px;
        align-items: center;
        border-bottom: 1px solid rgba(255, 255, 255, .25);
        padding-bottom: 20px;
        margin-bottom: 30px;
    }

    .logo img {
        width: 50px;
    }

    .menu a {
        display: block;
        padding: 12px 14px;
        border-radius: 8px;
        margin-bottom: 8px;
        color: white;
        text-decoration: none;
    }

    .menu a.active,
    .menu a:hover {
        background: rgba(255, 255, 255, .2);
    }

    /* CONTENT */
    .content {
        flex: 1;
        padding: 24px 30px;
    }

    .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .card {
        background: white;
        padding: 18px;
        border-radius: 12px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, .05);
    }

    .card h4 {
        margin: 0;
        font-size: 14px;
        color: #555;
    }

    .card h2 {
        margin: 8px 0 0;
    }

    /* TABLE */
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 12px;
        overflow: hidden;
    }

    th,
    td {
        padding: 12px;
        font-size: 14px;
        border-bottom: 1px solid #eee;
    }

    th {
        background: #e9f7ef;
        color: #166534;
        text-align: left;
    }

    .badge {
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: bold;
    }

    .dipinjam {
        background: #dbeafe;
        color: #1e40af;
    }

    .dikembalikan {
        background: #dcfce7;
        color: #166534;
    }

    .terlambat {
        background: #fee2e2;
        color: #991b1b;
    }

    .menunggu {
        background: #fef3c7;
        color: #92400e;
    }
    </style>
</head>

<body>
    <div class="wrapper">

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="logo">
                <img src="{{ asset('images/logo.png') }}">
                <div>
                    <b>SIMPER</b>
                    <div style="font-size:12px;opacity:.9">Sistem Informasi Perpustakaan MA Islamiyah Senori</div>
                </div>
            </div>

            <div class="menu">
                <a href="/admin/dashboard" class="active">🏠 Dashboard</a>
                <a href="/admin/peminjaman">📦 Peminjaman</a>
                <a href="/admin/buku">📚 Buku</a>
                <a href="/admin/siswa">👥 Siswa</a>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="content">
            @include('partials.navbar-admin')


            <!-- <div class="topbar">
                <h2>Dashboard</h2>
                <div>👤 Halo Admin</div>
            </div> -->

            <!-- STAT CARDS -->
            <div class="cards">
                <div class="card">
                    <h4>Total Buku</h4>
                    <h2>{{ $totalBuku }}</h2>
                </div>
                <div class="card">
                    <h4>Total Siswa</h4>
                    <h2>{{ $totalSiswa }}</h2>
                </div>
                <div class="card">
                    <h4>Buku Dipinjam</h4>
                    <h2>{{ $dipinjam }}</h2>
                </div>
            </div>

            <!-- PEMINJAMAN TERBARU -->
            <h3>Peminjaman Terbaru</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nama Siswa</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($terbaru as $p)
                    <tr>
                        <td>{{ $p->siswa->nama_lengkap ?? '-' }}</td>
                        <td>{{ $p->buku->judul_buku ?? '-' }}</td>
                        <td>{{ $p->tanggal_pinjam }}</td>
                        <td>
                            <span class="badge {{ $p->status_peminjaman }}">
                                {{ ucfirst($p->status_peminjaman) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">Belum ada peminjaman</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</body>

</html>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa</title>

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

    /* ===== SIDEBAR (SAMA DENGAN RIWAYAT PEMINJAMAN) ===== */
    .sidebar {
        width: 240px;
        background: linear-gradient(180deg, #0b9444, #0a6c34);
        color: white;
        padding: 20px;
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

    /* ===== CONTENT ===== */
    .content {
        flex: 1;
        background: white;
        padding: 24px 30px;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    h2 {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* ===== SEARCH ===== */
    .search-box {
        margin-bottom: 16px;
    }

    .search-box input {
        padding: 8px 12px;
        border-radius: 6px;
        border: 1px solid #ccc;
        width: 300px;
    }

    .search-box button {
        padding: 8px 14px;
        background: #198754;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    /* ===== TABLE ===== */
    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: #e9f7ef;
    }

    th,
    td {
        padding: 12px;
        border-bottom: 1px solid #eee;
        font-size: 14px;
        text-align: left;
    }

    th {
        color: #166534;
    }

    tbody tr:hover {
        background: #f9fafb;
    }

    /* ===== BUTTON ===== */
    .btn-pinjam {
        background: #16a34a;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        cursor: pointer;
    }

    /* ===== ALERT ===== */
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

            <div class="logo-box">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Sekolah">
                <div class="logo-text">
                    <h3>SIMPER</h3>
                    <p>Sistem Informasi Perpustakaan</p>
                    <span>MA Islamiyah Senori</span>
                </div>
            </div>

            <div class="menu">
                <a href="/siswa/dashboard" class="active">
                    🏠 Dashboard
                </a>

                <a href="/siswa/peminjaman">
                    📄 Riwayat Peminjaman
                </a>
            </div>

        </div>

        <!-- CONTENT -->
        <div class="content">

            @include('partials.navbar-siswa')

            @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
            @endif

            <div class="header">
                <h2>📚 Daftar Buku Tersedia</h2>
            </div>

            <!-- SEARCH -->
            <form class="search-box" method="GET" action="/siswa/dashboard">
                <input type="text" name="search" placeholder="Cari buku (judul / penulis)"
                    value="{{ request('search') }}">
                <button type="submit">Cari</button>
            </form>


            <!-- TABLE -->
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($bukus as $i => $buku)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $buku->judul_buku }}</td>
                        <td>{{ $buku->penulis }}</td>
                        <td>{{ $buku->penerbit }}</td>
                        <td>
                            <form action="/siswa/pinjam/{{ $buku->id_buku }}" method="POST">
                                @csrf
                                <button class="btn-pinjam">Pinjam</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center;">
                            Buku tidak ditemukan
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>

        </div>
    </div>

</body>

</html>
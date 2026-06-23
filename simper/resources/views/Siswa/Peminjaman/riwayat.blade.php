<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Riwayat Peminjaman</title>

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

    /* ===== SIDEBAR (SAMA DENGAN ADMIN) ===== */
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

    h2 {
        margin-top: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* ===== TABLE ===== */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 16px;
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

    /* ===== BADGE STATUS ===== */
    .badge {
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: bold;
        display: inline-block;
    }

    .menunggu {
        background: #fef3c7;
        color: #92400e;
    }

    .dipinjam {
        background: #dbeafe;
        color: #1e40af;
    }

    .terlambat {
        background: #fee2e2;
        color: #991b1b;
    }

    .dikembalikan {
        background: #dcfce7;
        color: #166534;
    }
    </style>
</head>

<body>

    <div class="wrapper">

        <!-- SIDEBAR SISWA (SAMA DENGAN ADMIN) -->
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
                <a href="/siswa/dashboard">
                    🏠 Dashboard
                </a>

                <a href="/siswa/peminjaman" class="active">
                    📄 Riwayat Peminjaman
                </a>
            </div>

        </div>

        <!-- CONTENT -->
        <div class="content">
            @include('partials.navbar-siswa')

            <h2>📄 Riwayat Peminjaman</h2>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $i => $p)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $p->buku->judul_buku }}</td>
                        <td>{{ $p->tanggal_pinjam }}</td>
                        <td>{{ $p->tanggal_kembali ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $p->status_peminjaman }}">
                                {{ ucfirst($p->status_peminjaman) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">Belum ada riwayat peminjaman</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</body>

</html>
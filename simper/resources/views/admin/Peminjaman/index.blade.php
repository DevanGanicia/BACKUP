<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Manajemen Peminjaman</title>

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
    }

    .logo-text h3 {
        margin: 0;
        font-size: 18px;
        font-weight: bold;
    }

    .logo-text p {
        margin: 2px 0;
        font-size: 12px;
    }

    .logo-text span {
        font-size: 11px;
        opacity: .85;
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
        padding: 24px 30px;
        background: white;
    }

    .header {
        margin-bottom: 20px;
    }

    .header h2 {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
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

    .aksi {
        display: flex;
        gap: 8px;
    }

    .btn {
        padding: 6px 10px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 13px;
    }

    .btn-approve {
        background: #16a34a;
        color: white;
    }

    .btn-reject {
        background: #dc2626;
        color: white;
    }

    .status {
        font-weight: bold;
        text-transform: capitalize;
    }
    </style>
</head>

<body>

    <div class="wrapper">

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="logo-box">
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
                <div class="logo-text">
                    <h3>SIMPER</h3>
                    <p>Sistem Informasi Perpustakaan</p>
                    <span>MA Islamiyah Senori</span>
                </div>
            </div>

            <div class="menu">
                <a href="/admin/dashboard">🏠 Dasbor</a>
                <a href="/admin/peminjaman" class="active">📦 Peminjaman</a>
                <a href="/admin/buku">📚 Buku</a>
                <a href="/admin/siswa">👥 Siswa</a>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="content">
            @include('partials.navbar-admin')


            <div class="header">
                <h2>📦 Manajemen Peminjaman</h2>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Siswa</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($peminjamans as $i => $p)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $p->siswa->nama_lengkap }}</td>
                        <!-- <td>{{ $p->buku->judul_buku }}</td> -->
                        <td>{{ $p->buku->judul_buku ?? 'Buku tidak ditemukan' }}</td>

                        <td>{{ $p->tanggal_pinjam }}</td>
                        <td>{{ $p->tanggal_kembali ?? '-' }}</td>
                        <td>{{ ucfirst($p->status_peminjaman) }}</td>
                        <td>
                            @if($p->status_peminjaman === 'menunggu')
                            <form action="/admin/peminjaman/{{ $p->id_peminjaman }}/approve" method="POST">
                                @csrf
                                @method('PUT')
                                <button onclick="return confirm('Setujui peminjaman?')">
                                    ✅ Setujui
                                </button>
                            </form>
                            @endif

                            @if(in_array($p->status_peminjaman, ['dipinjam','terlambat']))
                            <form action="/admin/peminjaman/{{ $p->id_peminjaman }}/kembalikan" method="POST">
                                @csrf
                                @method('PUT')
                                <button onclick="return confirm('Kembalikan buku?')">
                                    🔄 Kembalikan
                                </button>
                            </form>
                            @endif
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>


        </div>
    </div>

</body>

</html>
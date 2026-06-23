<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Manajemen Siswa</title>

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

    .sidebar h3 {
        margin-top: 0;
        margin-bottom: 30px;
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
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .header h2 {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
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

    .search-box {
        width: 100%;
        margin-bottom: 14px;
    }

    .search-box input {
        width: 100%;
        padding: 10px 14px;
        border-radius: 8px;
        border: 1px solid #ccc;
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
        font-size: 14px;
        border-bottom: 1px solid #eee;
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
        gap: 10px;
    }

    .btn-icon {
        border: none;
        background: none;
        cursor: pointer;
        font-size: 16px;
    }

    .btn-edit {
        color: #16a34a;
    }

    .btn-delete {
        color: #dc2626;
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

            <!-- LOGO AREA -->
            <div class="logo-box">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Sekolah">
                <div class="logo-text">
                    <h3>SIMPER</h3>
                    <p>Sistem Informasi Perpustakaan</p>
                    <span>MA Islamiyah Senori</span>
                </div>
            </div>

            <div class="menu">
                <a href="/admin/dashboard">
                    🏠 Dasbor
                </a>

                <a href="/admin/peminjaman">
                    📦 Peminjaman
                </a>

                <a href="/admin/buku">
                    📚 Buku
                </a>

                <a href="/admin/siswa" class="active">
                    👥 Siswa
                </a>
            </div>

        </div>


        <!-- CONTENT -->
        <div class="content">
            @include('partials.navbar-admin')


            @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
            @endif

            <div class="header">
                <h2>📘 Manajemen Siswa</h2>
                <a href="/admin/siswa/create" class="btn-add">+ Tambah Siswa</a>
            </div>

            <form action="/admin/siswa" method="GET" style="margin-bottom:15px;">
                <input type="text" name="search" placeholder="Cari siswa (nama, NIS, atau kelas)..."
                    value="{{ request('search') }}" style="
            width: 300px;
            padding: 8px 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
        ">
                <button type="submit" style="
            padding: 8px 14px;
            background:#198754;
            color:white;
            border:none;
            border-radius:6px;
            cursor:pointer;
        ">
                    Cari
                </button>
            </form>


            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Lengkap</th>
                        <th>Kelas</th>
                        <th>JK</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($siswas as $i => $siswa)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $siswa->nis }}</td>
                        <td>{{ $siswa->nama_lengkap }}</td>
                        <td>{{ $siswa->kelas_siswa }}</td>
                        <td>{{ $siswa->jenis_kelamin }}</td>
                        <td>{{ $siswa->alamat }}</td>
                        <td class="aksi">
                            <a href="/admin/siswa/{{ $siswa->id_siswa }}/edit" class="btn-icon btn-edit">✏️</a>

                            <form action="/admin/siswa/{{ $siswa->id_siswa }}" method="POST"
                                onsubmit="return confirm('Yakin hapus siswa?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn-icon btn-delete">🗑️</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">Belum ada data siswa</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</body>

</html>
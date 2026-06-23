<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Siswa | SIMPER</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #f5f5f5;
    }

    .container {
        width: 80%;
        margin: 40px auto;
        background: white;
        padding: 20px;
        border-radius: 8px;
    }

    h2 {
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    table th,
    table td {
        border: 1px solid #ddd;
        padding: 10px;
    }

    table th {
        background: #198754;
        color: white;
    }

    .btn {
        padding: 6px 12px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    .btn-danger {
        background: #dc3545;
        color: white;
    }

    .btn-success {
        background: #198754;
        color: white;
    }

    input {
        padding: 6px;
        margin-right: 5px;
    }

    .alert {
        background: #d1e7dd;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 4px;
    }
    </style>
</head>

<body>

    <div class="container">

        <h2>Data Siswa</h2>

        @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
        @endif

        <!-- FORM TAMBAH SISWA -->
        <form method="POST" action="/admin/siswa">
            @csrf
            <input type="text" name="nis" placeholder="NIS" required>
            <input type="text" name="nama" placeholder="Nama Siswa" required>
            <input type="text" name="kelas" placeholder="Kelas" required>
            <button class="btn btn-success">Tambah Siswa</button>
        </form>

        <!-- TABEL SISWA -->
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($siswas as $index => $siswa)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $siswa->nis }}</td>
                    <td>{{ $siswa->nama }}</td>
                    <td>{{ $siswa->kelas }}</td>
                    <td>
                        <form method="POST" action="/admin/siswa/{{ $siswa->id }}"
                            onsubmit="return confirm('Yakin hapus siswa ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</body>

</html>
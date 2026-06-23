<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa</title>
</head>

<body>

    <h2>Daftar Buku Tersedia</h2>

    <table border="1" cellpadding="8">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Aksi</th>
        </tr>

        @foreach ($bukus as $buku)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $buku->judul_buku }}</td>
            <td>{{ $buku->penulis }}</td>
            <td>{{ $buku->penerbit }}</td>
            <td>
                <form action="/siswa/pinjam/{{ $buku->id_buku }}" method="POST">
                    @csrf
                    <button type="submit">Pinjam</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

</body>

</html>
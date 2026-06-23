<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Buku</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f8;
            margin: 0;
            padding: 30px
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 12px
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px
        }

        th,
        td {
            padding: 10px;
            border-bottom: 1px solid #eee
        }

        thead {
            background: #e9f7ef
        }

        .badge-plus {
            color: #16a34a;
            font-weight: bold
        }

        .badge-minus {
            color: #dc2626;
            font-weight: bold
        }
    </style>
</head>

<body>

    <a href="/admin/buku">⬅ Kembali</a>

    <div class="card">
        <h2>📚 {{ $buku->judul_buku }}</h2>
        <p>
            <strong>ISBN:</strong> {{ $buku->isbn }} <br>
            <strong>Penulis:</strong> {{ $buku->penulis }} <br>
            <strong>Penerbit:</strong> {{ $buku->penerbit }} <br>
            <strong>Stok Saat Ini:</strong> {{ $buku->stok }}
        </p>

        <h3>📦 Riwayat Stock Opname</h3>

        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Stok Sistem</th>
                    <th>Stok Fisik</th>
                    <th>Selisih</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($riwayat as $r)
                    <tr>
                        <td>{{ $r->tanggal_opname }}</td>
                        <td>{{ $r->stok_sistem }}</td>
                        <td>{{ $r->stok_fisik }}</td>
                        <td>
                            @if($r->selisih > 0)
                                <span class="badge-plus">+{{ $r->selisih }}</span>
                            @elseif($r->selisih < 0) <span class="badge-minus">{{ $r->selisih }}</span>
                            @else
                                0
                            @endif
                        </td>
                        <td>{{ $r->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada riwayat stock opname</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>

</html>
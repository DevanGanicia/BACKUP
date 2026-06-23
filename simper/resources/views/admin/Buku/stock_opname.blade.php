<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Stock Opname</title>
    <style>
    body {
        margin: 0;
        font-family: Arial
    }

    .overlay {
        position: fixed;
        inset: 0;
        background: linear-gradient(135deg, #0b9444, #0f7f3b);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .card {
        background: #fff;
        width: 420px;
        border-radius: 12px;
        padding: 24px;
    }

    label {
        display: block;
        margin-top: 12px
    }

    input,
    select,
    textarea {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    .footer {
        display: flex;
        justify-content: space-between;
        margin-top: 20px
    }

    .btn {
        padding: 10px 20px;
        border-radius: 8px;
        border: none;
        cursor: pointer
    }

    .save {
        background: #16a34a;
        color: white
    }

    .cancel {
        background: #eee;
        text-decoration: none;
        color: #333
    }
    </style>
</head>

<body>
    <div class="overlay">
        <div class="card">
            <h3>📦 Stock Opname</h3>

            <form method="POST" action="/admin/buku/stock-opname">
                @csrf

                <label>Buku</label>
                <select name="id_buku" required>
                    @foreach($bukus as $buku)
                    <option value="{{ $buku->id_buku }}">
                        {{ $buku->judul_buku }} (stok: {{ $buku->stok }})
                    </option>
                    @endforeach
                </select>

                <label>Stok Fisik</label>
                <input type="number" name="stok_fisik" required>

                <label>Keterangan</label>
                <textarea name="keterangan"></textarea>

                <div class="footer">
                    <a href="/admin/buku" class="btn cancel">Batal</a>
                    <button class="btn save">Simpan</button>
                </div>

            </form>
        </div>
    </div>
</body>

</html>
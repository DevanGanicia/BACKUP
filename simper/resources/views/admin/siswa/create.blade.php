<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa</title>

    <style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
    }

    /* Overlay hijau */
    .overlay {
        position: fixed;
        inset: 0;
        background: linear-gradient(135deg, #0b9444, #0f7f3b);
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Card modal */
    .modal-card {
        background: #fff;
        width: 420px;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, .25);
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .modal-header h3 {
        margin: 0;
        font-size: 18px;
    }

    .close-btn {
        text-decoration: none;
        font-size: 20px;
        color: #555;
    }

    label {
        display: block;
        font-size: 14px;
        margin-top: 12px;
        margin-bottom: 4px;
    }

    input,
    textarea,
    select {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        outline: none;
    }

    textarea {
        resize: none;
        height: 70px;
    }

    .modal-footer {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
    }

    .btn {
        padding: 10px 20px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-weight: bold;
    }

    .btn-cancel {
        background: #eee;
        color: #333;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-save {
        background: #16a34a;
        color: white;
    }
    </style>
</head>

<body>

    <div class="overlay">
        <div class="modal-card">

            <div class="modal-header">
                <h3>Tambah Siswa</h3>
                <a href="/admin/siswa" class="close-btn">&times;</a>
            </div>

            <form action="/admin/siswa" method="POST">
                @csrf

                <label>NIS</label>
                <input type="text" name="nis" required>

                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required>

                <label>Kelas Siswa</label>
                <input type="text" name="kelas_siswa" required>

                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" required>
                    <option value="">-- Pilih --</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>

                <label>Alamat</label>
                <textarea name="alamat" required></textarea>

                <div class="modal-footer">
                    <a href="/admin/siswa" class="btn btn-cancel">Batal</a>
                    <button type="submit" class="btn btn-save">Simpan</button>
                </div>
            </form>

        </div>
    </div>

</body>

</html>
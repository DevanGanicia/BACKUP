<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>SIMPER | Sistem Informasi Perpustakaan</title>

    <style>
    * {
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        margin: 0;
        background: #f4f6f8;
    }

    /* ===== HERO SECTION ===== */
    .hero {
        min-height: 100vh;
        display: flex;
        align-items: center;
        padding: 60px;
        background: linear-gradient(135deg, #0b9444, #0f7f3b);
        color: white;
        position: relative;
        overflow: hidden;
    }

    /* NANTI BISA DIGANTI GAMBAR */
    /*
        .hero {
            background: url('/images/hero-bg.png') no-repeat center;
            background-size: cover;
        }
        */

    .hero-content {
        max-width: 600px;
        z-index: 2;
    }

    .hero h1 {
        font-size: 42px;
        margin-bottom: 16px;
        line-height: 1.3;
    }

    .hero p {
        font-size: 16px;
        line-height: 1.7;
        opacity: 0.95;
        margin-bottom: 28px;
    }

    .btn-login {
        display: inline-block;
        padding: 14px 28px;
        background: #16a34a;
        color: white;
        text-decoration: none;
        border-radius: 10px;
        font-weight: bold;
        transition: 0.2s;
    }

    .btn-login:hover {
        background: #15803d;
    }

    /* ===== DECOR AREA (KANAN) ===== */
    .hero-illustration {
        position: absolute;
        right: 60px;
        bottom: 0;
        width: 420px;
        height: 420px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 50%;
    }

    /* ===== FEATURES ===== */
    .features {
        background: #ffffff;
        padding: 60px;
        text-align: center;
    }

    .features h2 {
        margin-bottom: 40px;
        color: #166534;
    }

    .feature-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 24px;
    }

    .feature-card {
        background: #f9fafb;
        padding: 24px;
        border-radius: 12px;
    }

    .feature-card h4 {
        margin-bottom: 10px;
        color: #166534;
    }

    .feature-card p {
        font-size: 14px;
        color: #555;
    }
    </style>
</head>

<body>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <h1>
                Selamat Datang di <br>
                Sistem Informasi Perpustakaan
            </h1>

            <p>
                SIMPER membantu pengelolaan data buku, peminjaman,
                riwayat transaksi, serta stock opname secara
                mudah dan efisien.
            </p>

            <!-- BUTTON LOGIN -->
            <a href="/login" class="btn-login">
                🔐 Login ke Sistem
            </a>
        </div>

        <!-- TEMPAT ILUSTRASI -->
        <div class="hero-illustration"></div>
    </section>

    <!-- FEATURES -->
    <section class="features">
        <h2>Kenapa Memilih Sistem Kami?</h2>

        <div class="feature-grid">
            <div class="feature-card">
                <h4>📚 Kelola Data Buku</h4>
                <p>Tambah, ubah, dan pantau koleksi buku perpustakaan.</p>
            </div>

            <div class="feature-card">
                <h4>🔄 Peminjaman Buku</h4>
                <p>Proses pinjam & kembali buku secara online.</p>
            </div>

            <div class="feature-card">
                <h4>📦 Stock Opname</h4>
                <p>Pencocokan stok fisik dan sistem dengan mudah.</p>
            </div>
        </div>
    </section>

</body>

</html>
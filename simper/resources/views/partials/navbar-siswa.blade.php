<style>
    .navbar {
        height: 60px;
        background: #ffffff;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 24px;
    }

    .navbar-left h3 {
        margin: 0;
        font-size: 18px;
        color: #166534;
    }

    .navbar-right {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .navbar-user {
        font-weight: 600;
        color: #374151;
    }

    .btn-logout {
        background: #dc2626;
        color: white;
        border: none;
        padding: 6px 14px;
        border-radius: 6px;
        cursor: pointer;
    }
</style>

<div class="navbar">
    <div class="navbar-left">
        <h3>Dashboard Siswa</h3>
    </div>

    <div class="navbar-right">
        <div class="navbar-user">
            👋 Halo, {{ session('nama_siswa') }}
        </div>

        <form action="/logout" method="POST">
            @csrf
            <button class="btn-logout">Logout</button>
        </form>
    </div>
</div>
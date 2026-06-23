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

.navbar-title {
    font-size: 18px;
    font-weight: 700;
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
    <div class="navbar-title">

    </div>

    <div class="navbar-right">
        <div class="navbar-user">
            👋 Halo, {{ session('username') }}
        </div>

        <form action="/logout" method="POST">
            @csrf
            <button class="btn-logout">Logout</button>
        </form>
    </div>
</div>
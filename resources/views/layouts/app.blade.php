
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Perpustakaan Kampus</title>

    <style>
        
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f6fa;
    color: #333;
}

/* SIDEBAR */
.sidebar {
    width: 240px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: #243b64;
    padding: 25px 15px;
    overflow-y: auto;
}

.sidebar h2 {
    color: white;
    text-align: center;
    margin-bottom: 35px;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 13px 15px;
    margin-bottom: 8px;
    border-radius: 7px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #405b88;
}

/* KONTEN */
.main-content {
    margin-left: 240px;
    width: calc(100% - 240px);
    min-height: 100vh;
    padding: 35px;
}

.page-header {
    margin-bottom: 25px;
}

.page-header h1 {
    color: #243b64;
    font-size: 27px;
    margin-bottom: 8px;
}

.page-header p {
    color: #777;
}

/* KOTAK KONTEN */
.content-box {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

/* FORM */
input, select {
    width: 100%;
    max-width: 350px;
    padding: 11px;
    margin: 8px 8px 8px 0;
    border: 1px solid #ddd;
    border-radius: 6px;
}

button {
    padding: 10px 16px;
    background: #243b64;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

button:hover {
    background: #405b88;
}

/* TABEL */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: white;
}

th, td {
    padding: 13px;
    border-bottom: 1px solid #eee;
    text-align: left;
}

th {
    background: #243b64;
    color: white;
}

tr:hover {
    background: #f8f9fc;
}

@media (max-width: 700px) {
    .sidebar {
        width: 180px;
    }

    .main-content {
        margin-left: 180px;
        width: calc(100% - 180px);
        padding: 15px;
    }

    .content-box {
        overflow-x: auto;
    }
}

    </style>

    @stack('styles')
</head>

<body>

    <div class="sidebar">
        <h2>Perpustakaan</h2>

        <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="/buku" class="{{ request()->is('buku*') ? 'active' : '' }}">
            Data Buku
        </a>

        <a href="/anggota" class="{{ request()->is('anggota*') ? 'active' : '' }}">
            Data Anggota
        </a>

        <a href="/peminjaman" class="{{ request()->is('peminjaman*') ? 'active' : '' }}">
            Peminjaman
        </a>

        <a href="/pengembalian" class="{{ request()->is('pengembalian*') ? 'active' : '' }}">
            Pengembalian
        </a>

        <a href="/riwayat" class="{{ request()->is('riwayat*') ? 'active' : '' }}">
            Riwayat
        </a>
    </div>

    <main class="main-content">
        @yield('content')
    </main>

</body>
</html>

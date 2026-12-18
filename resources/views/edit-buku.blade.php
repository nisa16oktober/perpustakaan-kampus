<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6fb;
            padding: 30px;
        }

        .card {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0 15px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        button {
            padding: 12px 20px;
            background: #243b55;
            color: white;
            border: none;
            border-radius: 7px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Edit Data Buku</h2>

    <form action="/buku/{{ $buku->id }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="judul"
            value="{{ $buku->judul }}" required>

        <input type="text" name="penulis"
            value="{{ $buku->penulis }}" required>

        <input type="text" name="penerbit"
            value="{{ $buku->penerbit }}" required>

        <input type="number" name="tahun_terbit"
            value="{{ $buku->tahun_terbit }}" required>

        <input type="number" name="stok"
            value="{{ $buku->stok }}" min="0" required>

        <button type="submit">Simpan Perubahan</button>
    </form>

    <br><br>
    <a href="/buku">Kembali</a>
</div>

</body>
</html>
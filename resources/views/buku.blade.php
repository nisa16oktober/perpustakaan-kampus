
@extends('layouts.app')

@section('title', 'Data Buku')

@section('content')

<div class="page-header">
    <h1>Data Buku</h1>
    <p>Kelola koleksi buku perpustakaan kampus.</p>
</div>

<div class="content-box">

    <h3>Tambah Buku</h3>

    <form action="/buku" method="POST">
        @csrf

        <input type="text" name="judul" placeholder="Judul Buku" required>
        <input type="text" name="penulis" placeholder="Penulis" required>
        <input type="text" name="penerbit" placeholder="Penerbit" required>
        <input type="number" name="tahun_terbit" placeholder="Tahun Terbit" required>
        <input type="number" name="stok" placeholder="Stok" min="0" required>

        <button type="submit">Tambah Buku</button>
    </form>

    <h3 style="margin-top:30px;">Daftar Buku</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        @foreach($bukus as $key => $buku)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $buku->judul }}</td>
            <td>{{ $buku->penulis }}</td>
            <td>{{ $buku->penerbit }}</td>
            <td>{{ $buku->tahun_terbit }}</td>
            <td>{{ $buku->stok }}</td>
            <td>
                <a href="/buku/{{ $buku->id }}/edit">Edit</a>

                <form action="/buku/{{ $buku->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

</div>

@endsection

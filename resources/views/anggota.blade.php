
@extends('layouts.app')

@section('title', 'Data Anggota')

@section('content')

<div class="page-header">
    <h1>Data Anggota</h1>
    <p>Kelola data anggota perpustakaan kampus.</p>
</div>

<div class="content-box">

    <h3>Tambah Anggota</h3>

    <form action="/anggota" method="POST">
        @csrf

        <input type="text" name="nim" placeholder="NIM" required>
        <input type="text" name="nama" placeholder="Nama Anggota" required>
        <input type="text" name="jurusan" placeholder="Jurusan" required>
        <input type="email" name="email" placeholder="Email">
        <input type="text" name="no_hp" placeholder="Nomor HP">

        <button type="submit">Tambah Anggota</button>
    </form>

    <h3 style="margin-top:30px;">Daftar Anggota</h3>

    <table>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>

        @foreach($anggotas as $key => $anggota)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $anggota->nim }}</td>
            <td>{{ $anggota->nama }}</td>
            <td>{{ $anggota->jurusan }}</td>
            <td>{{ $anggota->email }}</td>
            <td>{{ $anggota->no_hp }}</td>
            <td>
                <form action="/anggota/{{ $anggota->id }}" method="POST">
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

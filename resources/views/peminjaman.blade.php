
@extends('layouts.app')

@section('title', 'Peminjaman')

@section('content')

<div class="page-header">
    <h1>Peminjaman Buku</h1>
    <p>Kelola transaksi peminjaman buku.</p>
</div>

<div class="content-box">

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif

    @if($errors->any())
        <p style="color:red;">{{ $errors->first() }}</p>
    @endif

    <h3>Form Peminjaman</h3>

    <form action="/peminjaman" method="POST">
        @csrf

        <select name="buku_id" required>
            <option value="">Pilih Buku</option>
            @foreach($bukus as $buku)
                <option value="{{ $buku->id }}">{{ $buku->judul }}</option>
            @endforeach
        </select>

        <select name="anggota_id" required>
            <option value="">Pilih Anggota</option>
            @foreach($anggotas as $anggota)
                <option value="{{ $anggota->id }}">
                    {{ $anggota->nama }} - {{ $anggota->nim }}
                </option>
            @endforeach
        </select>

        <label>Tanggal Pinjam</label>
        <input type="date" name="tanggal_pinjam" required>

        <label>Tanggal Kembali</label>
        <input type="date" name="tanggal_kembali" required>

        <button type="submit">Simpan Peminjaman</button>
    </form>

    <h3 style="margin-top:30px;">Daftar Peminjaman</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Buku</th>
            <th>Anggota</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        @foreach($peminjamans as $key => $p)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $p->buku->judul }}</td>
            <td>{{ $p->anggota->nama }}</td>
            <td>{{ $p->tanggal_pinjam }}</td>
            <td>{{ $p->tanggal_kembali }}</td>
            <td>{{ $p->status }}</td>
            <td>
                <form action="/peminjaman/{{ $p->id }}" method="POST">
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

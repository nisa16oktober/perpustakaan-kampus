
@extends('layouts.app')

@section('title', 'Riwayat')

@section('content')

<div class="page-header">
    <h1>Riwayat Peminjaman</h1>
    <p>Daftar seluruh transaksi perpustakaan.</p>
</div>

<div class="content-box">

    <table>
        <tr>
            <th>No</th>
            <th>Buku</th>
            <th>Anggota</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
        </tr>

        @foreach($riwayat as $key => $r)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $r->buku->judul }}</td>
            <td>{{ $r->anggota->nama }}</td>
            <td>{{ $r->tanggal_pinjam }}</td>
            <td>{{ $r->tanggal_kembali }}</td>
            <td>{{ $r->status }}</td>
        </tr>
        @endforeach
    </table>

</div>

@endsection

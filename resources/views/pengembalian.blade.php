
@extends('layouts.app')

@section('title', 'Pengembalian')

@section('content')

<div class="page-header">
    <h1>Pengembalian Buku</h1>
    <p>Kelola transaksi pengembalian buku.</p>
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
                @if($p->status == 'Dipinjam')
                    <form action="/pengembalian/{{ $p->id }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit">Kembalikan</button>
                    </form>
                @else
                    Selesai
                @endif
            </td>
        </tr>
        @endforeach
    </table>

</div>

@endsection

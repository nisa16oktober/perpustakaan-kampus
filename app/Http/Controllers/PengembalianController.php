<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;

class PengembalianController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['buku', 'anggota'])->get();

        return view('pengembalian', compact('peminjamans'));
    }

    
public function update($id)
{
    $peminjaman = Peminjaman::findOrFail($id);

    if ($peminjaman->status == 'Dipinjam') {
        $peminjaman->buku->increment('stok');

        $peminjaman->update([
            'status' => 'Dikembalikan'
        ]);
    }

    return redirect('/pengembalian');
}

}

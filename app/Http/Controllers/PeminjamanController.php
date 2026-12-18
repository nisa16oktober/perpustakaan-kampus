<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['buku', 'anggota'])->get();
        $bukus = Buku::all();
        $anggotas = Anggota::all();

        return view('peminjaman', compact(
            'peminjamans', 'bukus', 'anggotas'
        ));
    }

    
public function store(Request $request)
{
    $request->validate([
        'buku_id' => 'required|exists:bukus,id',
        'anggota_id' => 'required|exists:anggotas,id',
        'tanggal_pinjam' => 'required|date',
        'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
    ]);

    $buku = Buku::findOrFail($request->buku_id);

    if ($buku->stok < 1) {
        return back()->with('error', 'Maaf, stok buku sedang habis!');
    }

    $buku->decrement('stok');

    Peminjaman::create($request->all());

    return redirect('/peminjaman')->with('success', 'Peminjaman berhasil disimpan!');
}


    public function destroy($id)
    {
        Peminjaman::findOrFail($id)->delete();

        return redirect('/peminjaman');
    }
}
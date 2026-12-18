<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;

class RiwayatController extends Controller
{
    public function index()
    {
        $riwayat = Peminjaman::with(['buku', 'anggota'])
            ->latest()
            ->get();

        return view('riwayat', compact('riwayat'));
    }
}
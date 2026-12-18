<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggotas = Anggota::all();
        return view('anggota', compact('anggotas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:anggotas,nim',
            'nama' => 'required',
            'jurusan' => 'required',
        ]);

        Anggota::create($request->all());

        return redirect('/anggota');
    }

    public function destroy($id)
    {
        Anggota::findOrFail($id)->delete();

        return redirect('/anggota');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Aktor;
use Illuminate\Http\Request;

use App\Models\Peran;

class PeranController extends Controller
{
    public function index()
    {
        $title = 'Data Peran';
        $perans = Peran::with('aktor')->get();

        return view('peran.index', compact('title', 'perans'));
    }

    public function create()
{
    $title = 'Tambah Data Peran';
    $aktors = Aktor::all();

    return view('peran.create', compact('title', 'aktors'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'aktor_id' => 'required|exists:aktors,id',
        'judul_film' => 'required|string',
        'nama_karakter' => 'required|string',
        'jenis_peran' => 'required|string',
        'tahun_film' => 'required|integer',
        'bayaran' => 'required|numeric',
        'durasi_kontrak' => 'required|string',
        'status' => 'required|string',
    ]);

    Peran::create($validated);

    return to_route('peran.index')->with('success', 'Data peran berhasil ditambahkan.');
}
}

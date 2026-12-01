<?php

namespace App\Http\Controllers;

use App\Models\Aktor;
use Illuminate\Http\Request;

class AktorController extends Controller
{
    public function index()
    {
        return view('aktor.index', [
            'title' => 'Aktor',
            'aktors' => Aktor::latest()->get()
        ]);
    }
    public function create()
 {
    return view('aktor.create', [
        'title' => 'Tambah Data Aktor'
    ]);
 } 

 public function store(Request $request)
{
    $validated = $request->validate([
        'nama_aktor' => 'required|string',
        'tanggal_lahir' => 'required|date',
        'negara' => 'required|string',
        'jenis_kelamin' => 'required|string',
        'biografi' => 'required|string',
    ], [
        'nama_aktor.required' => 'Nama aktor wajib diisi.',
        'nama_aktor.string' => 'Nama aktor harus berupa teks.',

        'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
        'tanggal_lahir.date' => 'Tanggal lahir harus berupa tanggal yang valid.',

        'negara.required' => 'Negara wajib diisi.',
        'negara.string' => 'Negara harus berupa teks.',

        'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
        'jenis_kelamin.string' => 'Jenis kelamin harus berupa teks.',

        'biografi.required' => 'Biografi wajib diisi.',
        'biografi.string' => 'Biografi harus berupa teks.',
    ]);

    Aktor::create($validated);

    return to_route('aktor.index')->with('success', 'Data aktor berhasil ditambahkan.');
}

public function edit(Aktor $aktor)
{
    return view('aktor.edit', [
        'title' => 'Edit Data Aktor',
        'aktor' => $aktor
    ]);
}

public function update(Request $request, Aktor $aktor)
{
    $validated = $request->validate([
        'nama_aktor' => 'required|string',
        'tanggal_lahir' => 'required|date',
        'negara' => 'required|string',
        'jenis_kelamin' => 'required|string',
        'biografi' => 'required|string',
    ], [
        'nama_aktor.required' => 'Nama aktor wajib diisi.',
        'nama_aktor.string' => 'Nama aktor harus berupa teks.',

        'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
        'tanggal_lahir.date' => 'Tanggal lahir harus berupa tanggal yang valid.',

        'negara.required' => 'Negara wajib diisi.',
        'negara.string' => 'Negara harus berupa teks.',

        'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
        'jenis_kelamin.string' => 'Jenis kelamin harus berupa teks.',

        'biografi.required' => 'Biografi wajib diisi.',
        'biografi.string' => 'Biografi harus berupa teks.',
    ]);

    $aktor->update($validated);

    return to_route('aktor.index')->with('success', 'Data aktor berhasil diubah.');
}

public function destroy(Aktor $aktor)
{
    $aktor->delete();

    return to_route('aktor.index')->with('success', 'Data aktor berhasil dihapus.');
}

public function show(Aktor $aktor)
{
    return view('aktor.show', [
        'title' => 'Detail Aktor',
        'aktor' => $aktor
    ]);
}
}



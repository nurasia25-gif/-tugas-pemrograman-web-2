<?php

namespace App\Http\Controllers;

use App\Models\Peran;

class PeranController extends Controller
{
    public function index()
    {
        $title = 'Data Peran';
        $perans = Peran::with('aktor')->get();

        return view('peran.index', compact('title', 'perans'));
    }
}

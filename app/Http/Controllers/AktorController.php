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
}
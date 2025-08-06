<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WaspangController extends Controller
{
    public function index()
    {
        // Menampilkan halaman dashboard waspang
        return view('waspang.dashboard');  // Pastikan kamu memiliki view ini
    }
}

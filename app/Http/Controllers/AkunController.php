<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AkunController extends Controller
{
    public function index()
{
    return view('siswa.akun.index', [
        'title' => 'Detail Akun'
    ]);
}

}

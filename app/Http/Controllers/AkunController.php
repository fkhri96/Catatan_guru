<?php

namespace App\Http\Controllers;

class AkunController extends Controller
{
    public function index()
    {
        return view('guru.akun.index', [
            'title' => 'Detail Akun',
            'menuAktif' => 'akun',
        ]);
    }
}

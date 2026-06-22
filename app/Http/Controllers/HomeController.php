<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function layanan()
    {
        return view('layanan');
    }

    public function dokter()
    {
        return view('dokter');
    }

    public function kontak()
    {
        return view('kontak');
    }
}
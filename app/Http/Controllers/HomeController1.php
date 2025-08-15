<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController1 extends Controller
{
    public function home() {
    return view('home');
    }

    public function about() {
    return view('about');
    }

    public function artikel() {
    return view('artikel/berita');
    }

    public function user() {
    return view('user');
    }

    public function product($id) {
    return view('product', ['id' => $id]);
    }

    public function siswa($nama) {
    return view('siswa', ['nama' => $nama]);
    }
}


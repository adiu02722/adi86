<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function beranda()
    {
        return view('beranda');
    }

    public function about()
    {
        return view('about');
    }

    public function aktivitas()
    {
        return view('aktivitas.index');
    }

    public function kontak()
    {
        return view('kontak');
    }
}

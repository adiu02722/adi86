<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        return view('kontak');
    }

    public function kirim(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|min:3',
            'email' => 'required|email',
            'pesan' => 'required|min:5',
        ]);
        $waMessage = "Halo, saya {$validated['nama']}\n\n".
                     "Email: {$validated['email']}\n".
                     "Pesan: {$validated['pesan']}\n\n".
                     "Dikirim dari Form Kontak Portofolio.";

        $noWa = '6282140603112';

        $url = "https://wa.me/{$noWa}?text=" . urlencode($waMessage);

        return redirect()->away($url);
    }
}

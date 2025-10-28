<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    // Tampilkan form input
    public function formTamu()
    {
        return view('formTamu');
    }

    // Simpan data dari form
    public function simpanTamu(Request $request)
    {
        Tamu::create([
            'NamaTamu' => $request->NamaTamu,
            'NomorKamar' => $request->NomorKamar,
            'TanggalCheckin' => $request->TanggalCheckin,
            'TanggalCheckout' => $request->TanggalCheckout,
            'StatusPembayaran' => $request->StatusPembayaran,
        ]);

        return "Data tamu berhasil disimpan!";
    }

    // Tampilkan daftar mahasiswa
    public function daftarTamu()
    {
        $data = Tamu::all();
        return view('tamu', ['tamu' => $data]);
    }
}

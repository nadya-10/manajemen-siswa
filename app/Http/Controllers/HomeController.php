<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Data array siswa
        $siswas = [
            ['id' => 1, 'nama' => 'Nadya', 'kelas' => 'XI RPL', 'jurusan' => 'Rekayasa Perangkat Lunak'],
            ['id' => 2, 'nama' => 'Rina', 'kelas' => 'XI RPL', 'jurusan' => 'Rekayasa Perangkat Lunak'],
            ['id' => 3, 'nama' => 'Budi', 'kelas' => 'XI TKJ', 'jurusan' => 'Teknik Komputer & Jaringan'],
            ['id' => 4, 'nama' => 'Andi', 'kelas' => 'XI DKV', 'jurusan' => 'Desain Komunikasi Visual'],
        ];

        // Kirim data ke view
        return view('home', compact('siswas'));
    }
}

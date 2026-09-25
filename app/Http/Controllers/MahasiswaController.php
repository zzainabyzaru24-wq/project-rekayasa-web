<?php

namespace App\Http\Controllers;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            'nim' => '12345678',
            'nama' => 'Zain Abyzar',
            'jurusan' => 'SI',
            'kampus' => 'Unpam Viktor',
            'email' => 'zzainabyzaru24@gmail.com',
            'status' => 'Aktif',
        ];

        return view('mahasiswa', compact('mahasiswa'));
    }
}
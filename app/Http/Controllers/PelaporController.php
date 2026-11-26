<?php

namespace App\Http\Controllers;

class PelaporController extends Controller
{
    public function profil()
    {
        $pelapor = [
            'nama' => 'Alya Demo',
            'prodi' => 'S1 Teknik Informatika',
        ];

        $masalah = [
            'Wi-Fi laboratorium sering terputus',
            'Akun e-learning tidak bisa login',
            'Proyektor ruang kelas tidak menyala',
        ];

        return view('pelapor.profil', compact('pelapor', 'masalah'));
    }
}

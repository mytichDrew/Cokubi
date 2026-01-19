<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        // dummy data (nanti ganti dari database)
        $menus = [
            [
                'nama' => 'Coklat Ubi Lumer',
                'harga' => 5000,
                'gambar' => 'ubi-lumer.jpg',
            ],
            [
                'nama' => 'Coklat Keju Premium',
                'harga' => 6000,
                'gambar' => 'coklat-keju.jpg',
            ],
            [
                'nama' => 'Coklat Matcha',
                'harga' => 5000,
                'gambar' => 'matcha.jpg',
            ],
        ];

        return view('menu.index', compact('menus'));
    }
}

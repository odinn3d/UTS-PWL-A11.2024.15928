<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class TransaksiController extends BaseController
{
    public function index()
    {
        // Ubah bagian ini agar mengembalikan view keranjang
        return view('v_keranjang');
    }
}
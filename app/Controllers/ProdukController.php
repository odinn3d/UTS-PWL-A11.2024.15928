<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class ProdukController extends BaseController
{
    public function index()
    {
        // Tambahkan baris return view di bawah ini
        return view('v_produk');
    }
}
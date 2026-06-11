<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('v_home');
    }

    public function profile()
    {
        // Kita ambil data dari session yang diisi saat login
        $data = [
            'username'   => session()->get('username') ?? 'Guest',
            'role'       => session()->get('role') ?? 'No Role',
            'email'      => session()->get('email') ?? '1112415928@dinus.ac.id',
            'login_time' => session()->get('login_time') ?? date('Y-m-d H:i:s'),
        ];

        return view('v_profile', $data);
    }
}
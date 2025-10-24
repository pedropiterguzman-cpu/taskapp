<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $session = session();
        $data = [
            'isLoggedIn' => $session->get('isLoggedIn') ?? false,
            'user_name'  => $session->get('user_name') ?? null,
        ];

        return view('home/index', $data);
    }
}

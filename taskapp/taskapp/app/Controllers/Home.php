<?php
namespace App\Controllers;

use CodeIgniter\Controller;

class Home extends Controller
{
    public function index()
    {
        $session = session();
        $user = null;

        if ($session->has('user_id')) {
            $user = (object) [
                'id'    => $session->get('user_id'),
                'name'  => $session->get('user_name'),
                'email' => $session->get('user_email'),
            ];
        }

        return view('home/index', ['user' => $user]);
    }
}



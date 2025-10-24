<?php

namespace App\Controllers;

class home extends BaseController
{
    public function index(): string
    {
       echo view("Home/index.php");
    }
}

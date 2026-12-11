<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('home');
    }

    public function detalhes($id = 1): string
    {
        return view('veiculo_detalhes');
    }
}
<?php

namespace App\Controllers;

class SobreController extends Controller
{
    public function index(): void
    {
        $this->render('sobre/index', ['title' => 'Sobre nós']);
    }
}

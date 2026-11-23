<?php

namespace App\Controllers;

class CentralController extends Controller
{
    public function index(): void
    {
        $this->render('central/index', ['title' => 'Central de acolhimento']);
    }
}

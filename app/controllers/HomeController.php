<?php

namespace App\Controllers;

/** Fornece a página inicial pública do site. */
class HomeController extends Controller
{
    /** Renderiza a página inicial. */
    public function index(): void
    {
        $this->render('home/index', ['title' => 'entrenós']);
    }
}
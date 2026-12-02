<?php

namespace App\Controllers;

/** Fornece a página institucional e de apresentação da equipe. */
class SobreController extends Controller
{
    /** Renderiza a página "Sobre nós". */
    public function index(): void
    {
        $this->render('sobre/index', ['title' => 'Sobre nós']);
    }
}

<?php

namespace App\Controllers;

/** Fornece informações de apoio, direitos e serviços públicos. */
class CentralController extends Controller
{
    /** Renderiza a central de acolhimento. */
    public function index(): void
    {
        $this->render('central/index', ['title' => 'Central de acolhimento']);
    }
}

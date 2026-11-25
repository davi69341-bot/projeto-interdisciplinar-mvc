<?php

namespace App\Controllers;

class SettingsController extends Controller
{
    public function index(): void
    {
        $this->render('settings/index', [
            'title' => 'Configurações',
        ]);
    }
}

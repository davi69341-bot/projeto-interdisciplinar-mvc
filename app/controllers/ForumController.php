<?php

namespace App\Controllers;

class ForumController extends Controller
{
    public function index(): void
    {
        $this->render('forum/index', ['title' => 'Fórum']);
    }
}

<?php

namespace App\Controllers;

use App\Models\NoticiaService;
use RuntimeException;

class NoticiasController extends Controller
{
    public function index(): void
    {
        try {
            $news = NoticiaService::buscarNoticias();
        } catch (RuntimeException $exception) {
            error_log('Falha ao carregar notícias: ' . $exception->getMessage());
            $this->render('noticias/index', [
                'title' => 'Notícias',
                'noticias' => [],
                'ultimaAtualizacao' => null,
                'erroNoticias' => 'Não foi possível carregar as notícias agora. Tente novamente mais tarde.',
            ]);
            return;
        }

        $this->render('noticias/index', [
            'title' => 'Notícias',
        ] + $news);
    }
}

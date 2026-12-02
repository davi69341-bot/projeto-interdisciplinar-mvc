<?php

namespace App\Controllers;

use App\Models\NoticiaService;
use RuntimeException;

/** Obtém notícias externas e prepara a página mesmo quando o feed está indisponível. */
class NoticiasController extends Controller
{
    /** Carrega o feed RSS e renderiza resultados ou uma mensagem de indisponibilidade. */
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

<?php

namespace App\Controllers;

use App\Models\ForumTopic;
use App\Models\User;

/** Pesquisa conteúdo público e, para usuários conectados, perfis da comunidade. */
class SearchController extends Controller
{
    /** Normaliza a busca e carrega os resultados disponíveis para o visitante. */
    public function index(): void
    {
        $this->startSession();
        $submittedQuery = $_GET['q'] ?? '';
        $query = is_string($submittedQuery)
            ? mb_substr(trim($submittedQuery), 0, 80, 'UTF-8')
            : '';
        $viewerId = (int) ($_SESSION['user_id'] ?? 0);

        $this->render('search/index', [
            'title' => 'Busca',
            'searchQuery' => $query,
            'topics' => $query !== '' ? ForumTopic::search($query) : [],
            'users' => $query !== '' && $viewerId > 0 ? User::all($query) : [],
            'canSearchProfiles' => $viewerId > 0,
        ]);
    }
}

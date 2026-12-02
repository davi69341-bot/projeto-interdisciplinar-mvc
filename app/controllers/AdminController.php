<?php

namespace App\Controllers;

use App\Models\ForumReport;
use App\Models\User;

/** Apresenta e processa a caixa de denúncias para a equipe de moderação. */
class AdminController extends Controller
{
    /** Lista denúncias por status e informa se o usuário pode excluir perfis. */
    public function reports(): void
    {
        $viewerId = $this->requireModeratorOrAdmin();
        $viewer = User::find($viewerId);
        $submittedStatus = $_GET['status'] ?? 'aberta';
        $statuses = ForumReport::statuses();
        $status = is_string($submittedStatus)
            && ($submittedStatus === 'todas' || array_key_exists($submittedStatus, $statuses))
                ? $submittedStatus
                : 'aberta';

        $this->render('admin/reports', [
            'title' => 'Denúncias',
            'isAdminPage' => true,
            'reports' => ForumReport::inbox($status),
            'reportStatuses' => $statuses,
            'selectedStatus' => $status,
            'canDeleteProfiles' => ($viewer['role'] ?? '') === 'admin',
            'notice' => $_SESSION['admin_notice'] ?? null,
        ]);
        unset($_SESSION['admin_notice']);
    }

    /** Atualiza o status de uma denúncia e preserva o filtro atual da caixa. */
    public function updateReportStatus(string $id = ''): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $this->requireModeratorOrAdmin();
        $this->checkCsrf();
        $reportId = filter_var(
            $id,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        if ($reportId === false) {
            http_response_code(404);
            exit('Denúncia não encontrada');
        }

        $submittedStatus = $_POST['status'] ?? '';
        $statuses = ForumReport::statuses();
        if (!is_string($submittedStatus) || !array_key_exists($submittedStatus, $statuses)) {
            http_response_code(422);
            exit('Status inválido');
        }

        if (!ForumReport::updateStatus((int) $reportId, $submittedStatus)) {
            http_response_code(404);
            exit('Denúncia não encontrada');
        }

        $submittedFilter = $_POST['filtro'] ?? 'aberta';
        $filter = is_string($submittedFilter)
            && ($submittedFilter === 'todas' || array_key_exists($submittedFilter, $statuses))
                ? $submittedFilter
                : 'aberta';
        $_SESSION['admin_notice'] = [
            'type' => 'success',
            'message' => 'Status da denúncia atualizado.',
        ];
        header('Location: ' . url('admin/reports?status=' . rawurlencode($filter)));
        exit;
    }

    /** Remove o comentário denunciado e registra a denúncia como analisada. */
    public function removeReportedComment(string $id = ''): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $this->requireModeratorOrAdmin();
        $this->checkCsrf();
        $reportId = filter_var(
            $id,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        if ($reportId === false) {
            http_response_code(404);
            exit('Denúncia não encontrada');
        }

        if (!ForumReport::removeReportedComment((int) $reportId)) {
            http_response_code(404);
            exit('Denúncia de comentário não encontrada');
        }

        $submittedFilter = $_POST['filtro'] ?? 'aberta';
        $statuses = ForumReport::statuses();
        $filter = is_string($submittedFilter)
            && ($submittedFilter === 'todas' || array_key_exists($submittedFilter, $statuses))
                ? $submittedFilter
                : 'aberta';
        $_SESSION['admin_notice'] = [
            'type' => 'success',
            'message' => 'Comentário excluído e denúncia marcada como analisada.',
        ];
        header('Location: ' . url('admin/reports?status=' . rawurlencode($filter)));
        exit;
    }

    /** Remove o tópico denunciado com suas respostas e registra a análise. */
    public function removeReportedTopic(string $id = ''): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $this->requireModeratorOrAdmin();
        $this->checkCsrf();
        $reportId = filter_var(
            $id,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        if ($reportId === false) {
            http_response_code(404);
            exit('Denúncia não encontrada');
        }

        if (!ForumReport::removeReportedTopic((int) $reportId)) {
            http_response_code(404);
            exit('Denúncia de tópico não encontrada');
        }

        $submittedFilter = $_POST['filtro'] ?? 'aberta';
        $statuses = ForumReport::statuses();
        $filter = is_string($submittedFilter)
            && ($submittedFilter === 'todas' || array_key_exists($submittedFilter, $statuses))
                ? $submittedFilter
                : 'aberta';
        $_SESSION['admin_notice'] = [
            'type' => 'success',
            'message' => 'Tópico e respostas excluídos; denúncia marcada como analisada.',
        ];
        header('Location: ' . url('admin/reports?status=' . rawurlencode($filter)));
        exit;
    }

    /** Apaga da caixa somente denúncias que já foram analisadas. */
    public function clearAnalyzed(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $this->requireModeratorOrAdmin();
        $this->checkCsrf();
        $deletedReports = ForumReport::clearAnalyzed();
        $_SESSION['admin_notice'] = [
            'type' => 'success',
            'message' => $deletedReports === 1
                ? 'A denúncia analisada foi removida da caixa.'
                : $deletedReports . ' denúncias analisadas foram removidas da caixa.',
        ];
        header('Location: ' . url('admin/reports?status=analisada'));
        exit;
    }

    /** Autoriza exclusivamente administradores a excluir o perfil denunciado. */
    public function removeReportedProfile(string $id = ''): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $this->requireAdmin();
        $this->checkCsrf();
        $reportId = filter_var(
            $id,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        if ($reportId === false) {
            http_response_code(404);
            exit('Denúncia não encontrada');
        }

        $profileId = ForumReport::reportedProfileId((int) $reportId);
        if ($profileId === null) {
            http_response_code(404);
            exit('Denúncia de perfil não encontrada');
        }

        $submittedFilter = $_POST['filtro'] ?? 'aberta';
        $statuses = ForumReport::statuses();
        $filter = is_string($submittedFilter)
            && ($submittedFilter === 'todas' || array_key_exists($submittedFilter, $statuses))
                ? $submittedFilter
                : 'aberta';

        $_POST['return_to_reports'] = '1';
        $_POST['report_filter'] = $filter;
        (new UserController())->destroy((string) $profileId);
    }
}

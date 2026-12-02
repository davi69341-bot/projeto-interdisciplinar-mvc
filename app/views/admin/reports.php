<!-- Caixa de denúncias: apresenta alvos, motivos e ações disponíveis para a equipe. -->
<section class="admin-reports-page" aria-labelledby="admin-reports-title">
    <header class="admin-reports-header">
        <p class="admin-reports-eyebrow">Painel de moderação</p>
        <h1 id="admin-reports-title">Caixa de denúncias</h1>
        <p>Analise as denúncias enviadas pela comunidade sobre perfis, tópicos e comentários.</p>
    </header>

    <?php if (!empty($notice)): ?>
        <p class="admin-reports-notice" role="status"><?= e($notice['message']) ?></p>
    <?php endif; ?>

    <!-- A mesma caixa pode ser filtrada por status ou mostrar todos os registros. -->
    <nav class="admin-reports-filters" aria-label="Filtrar denúncias">
        <?php foreach (['aberta' => 'Abertas', 'analisada' => 'Analisadas', 'arquivada' => 'Arquivadas', 'todas' => 'Todas'] as $filter => $label): ?>
            <a href="<?= url('admin/reports?status=' . $filter) ?>"
                <?= $selectedStatus === $filter ? 'aria-current="page"' : '' ?>>
                <?= e($label) ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <!-- A ação de limpeza só aparece quando há itens já analisados na caixa. -->
    <?php if ($selectedStatus === 'analisada' && $reports): ?>
        <form class="admin-reports-clear" method="post" action="<?= url('admin/clearAnalyzed') ?>"
            onsubmit="return confirm('Esvaziar a caixa apagando os registros de todas as denúncias analisadas? Os conteúdos removidos não serão restaurados.');">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <button type="submit">
                <i class="bi bi-trash3" aria-hidden="true"></i> Esvaziar denúncias analisadas
            </button>
        </form>
    <?php endif; ?>

    <?php if (!$reports): ?>
        <div class="admin-reports-empty">
            <i class="bi bi-inbox" aria-hidden="true"></i>
            <h2>Nenhuma denúncia nesta caixa</h2>
            <p>Quando alguém denunciar um perfil, tópico ou comentário, ele aparecerá aqui.</p>
        </div>
    <?php else: ?>
        <!-- Cada cartão mostra o alvo e limita as ações conforme tipo e situação. -->
        <div class="admin-reports-list">
            <?php foreach ($reports as $report): ?>
                <article class="admin-report-card">
                    <header class="admin-report-card-header">
                        <div>
                            <span class="admin-report-type"><?= e($report['target_type']) ?></span>
                            <h2>
                                <?= $report['target_type'] === 'Perfil'
                                    ? 'Denúncia contra ' . e($report['profile_name'] ?? 'perfil indisponível')
                                    : e($report['topic_title'] ?? 'Tópico indisponível') ?>
                            </h2>
                        </div>
                        <span class="admin-report-status admin-report-status--<?= e($report['status']) ?>">
                            <?= e($reportStatuses[$report['status']] ?? $report['status']) ?>
                        </span>
                    </header>

                    <dl class="admin-report-meta">
                        <div>
                            <dt>Motivo</dt>
                            <dd><?= e($report['reason']) ?></dd>
                        </div>
                        <div>
                            <dt>Enviada por</dt>
                            <dd><?= e(trim($report['reporter_name'] . ' ' . $report['reporter_last_name'])) ?></dd>
                        </div>
                        <?php if ($report['target_type'] !== 'Perfil'): ?>
                            <div>
                                <dt>Autoria do conteúdo</dt>
                                <dd><?= e($report['target_author'] ?? 'Conta indisponível') ?></dd>
                            </div>
                        <?php endif; ?>
                        <div>
                            <dt>Data</dt>
                            <dd><time datetime="<?= e($report['created_at']) ?>"><?= e(date('d/m/Y \à\s H:i', strtotime($report['created_at']))) ?></time></dd>
                        </div>
                    </dl>

                    <?php if ($report['target_type'] === 'Perfil'): ?>
                        <div class="admin-report-profile-target">
                            <img src="<?= e(userImageAsset($report['profile_photo'] ?? null, 'img/profile-avatar.svg')) ?>"
                                alt="Foto de <?= e($report['profile_name'] ?? 'perfil denunciado') ?>">
                            <div>
                                <span>Perfil denunciado</span>
                                <strong><?= e($report['profile_name'] ?? 'Perfil indisponível') ?></strong>
                            </div>
                        </div>
                    <?php else: ?>
                        <blockquote class="admin-report-content"><?= nl2br(e($report['target_content'] ?? 'Conteúdo indisponível.')) ?></blockquote>
                    <?php endif; ?>

                    <footer class="admin-report-actions">
                        <?php if ($report['target_type'] === 'Perfil'): ?>
                            <?php if (!empty($report['profile_id'])): ?>
                                <a href="<?= url('user/show/' . (int) $report['profile_id']) ?>">
                                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Abrir perfil
                                </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="<?= url('forum/topic/' . (int) $report['topic_id'] . (!empty($report['comment_id']) ? '#comentario-' . (int) $report['comment_id'] : '')) ?>">
                                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Abrir conteúdo
                            </a>
                        <?php endif; ?>
                        <form method="post" action="<?= url('admin/updateReportStatus/' . (int) $report['id']) ?>">
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <input type="hidden" name="filtro" value="<?= e($selectedStatus) ?>">
                            <label class="visually-hidden" for="status-denuncia-<?= (int) $report['id'] ?>">Status da denúncia</label>
                            <select id="status-denuncia-<?= (int) $report['id'] ?>" name="status">
                                <?php foreach ($reportStatuses as $status => $label): ?>
                                    <option value="<?= e($status) ?>" <?= $report['status'] === $status ? 'selected' : '' ?>>
                                        <?= e($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit">Atualizar status</button>
                        </form>
                        <?php if (!empty($report['comment_id'])): ?>
                            <?php if ($report['target_status'] !== 'removido'): ?>
                                <form method="post"
                                    action="<?= url('admin/removeReportedComment/' . (int) $report['id']) ?>"
                                    onsubmit="return confirm('Excluir este comentário do fórum? A denúncia será marcada como analisada.');">
                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                    <input type="hidden" name="filtro" value="<?= e($selectedStatus) ?>">
                                    <button class="admin-report-remove-button" type="submit">
                                        <i class="bi bi-trash3" aria-hidden="true"></i> Excluir comentário
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="admin-report-removed">
                                    <i class="bi bi-check-circle" aria-hidden="true"></i> Comentário já removido
                                </span>
                            <?php endif; ?>
                        <?php elseif ($report['target_type'] === 'Tópico'): ?>
                            <?php if ($report['target_status'] !== 'removida'): ?>
                                <form method="post"
                                    action="<?= url('admin/removeReportedTopic/' . (int) $report['id']) ?>"
                                    onsubmit="return confirm('Excluir este tópico e todas as respostas? A denúncia será marcada como analisada.');">
                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                    <input type="hidden" name="filtro" value="<?= e($selectedStatus) ?>">
                                    <button class="admin-report-remove-button" type="submit">
                                        <i class="bi bi-trash3" aria-hidden="true"></i> Excluir tópico
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="admin-report-removed">
                                    <i class="bi bi-check-circle" aria-hidden="true"></i> Tópico já removido
                                </span>
                            <?php endif; ?>
                        <?php elseif ($report['target_type'] === 'Perfil'): ?>
                            <?php if ($canDeleteProfiles && !empty($report['profile_id'])): ?>
                                <form method="post"
                                    action="<?= url('admin/removeReportedProfile/' . (int) $report['id']) ?>"
                                    onsubmit="return confirm('Excluir permanentemente este perfil e os dados associados? Esta ação não pode ser desfeita.');">
                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                    <input type="hidden" name="filtro" value="<?= e($selectedStatus) ?>">
                                    <button class="admin-report-remove-button" type="submit">
                                        <i class="bi bi-person-x" aria-hidden="true"></i> Excluir perfil
                                    </button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                    </footer>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

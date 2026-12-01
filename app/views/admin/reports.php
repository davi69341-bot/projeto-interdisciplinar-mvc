<section class="admin-reports-page" aria-labelledby="admin-reports-title">
    <header class="admin-reports-header">
        <p class="admin-reports-eyebrow">Painel administrativo</p>
        <h1 id="admin-reports-title">Caixa de denúncias</h1>
        <p>Analise as denúncias enviadas pela comunidade sobre tópicos e comentários.</p>
    </header>

    <?php if (!empty($notice)): ?>
        <p class="admin-reports-notice" role="status"><?= e($notice['message']) ?></p>
    <?php endif; ?>

    <nav class="admin-reports-filters" aria-label="Filtrar denúncias">
        <?php foreach (['aberta' => 'Abertas', 'analisada' => 'Analisadas', 'arquivada' => 'Arquivadas', 'todas' => 'Todas'] as $filter => $label): ?>
            <a href="<?= url('admin/reports?status=' . $filter) ?>"
                <?= $selectedStatus === $filter ? 'aria-current="page"' : '' ?>>
                <?= e($label) ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <?php if (!$reports): ?>
        <div class="admin-reports-empty">
            <i class="bi bi-inbox" aria-hidden="true"></i>
            <h2>Nenhuma denúncia nesta caixa</h2>
            <p>Quando alguém denunciar um tópico ou comentário, ele aparecerá aqui.</p>
        </div>
    <?php else: ?>
        <div class="admin-reports-list">
            <?php foreach ($reports as $report): ?>
                <article class="admin-report-card">
                    <header class="admin-report-card-header">
                        <div>
                            <span class="admin-report-type"><?= e($report['target_type']) ?></span>
                            <h2><?= e($report['topic_title'] ?? 'Tópico indisponível') ?></h2>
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
                        <div>
                            <dt>Autoria do conteúdo</dt>
                            <dd><?= e($report['target_author'] ?? 'Conta indisponível') ?></dd>
                        </div>
                        <div>
                            <dt>Data</dt>
                            <dd><time datetime="<?= e($report['created_at']) ?>"><?= e(date('d/m/Y \à\s H:i', strtotime($report['created_at']))) ?></time></dd>
                        </div>
                    </dl>

                    <blockquote class="admin-report-content"><?= nl2br(e($report['target_content'] ?? 'Conteúdo indisponível.')) ?></blockquote>

                    <footer class="admin-report-actions">
                        <a href="<?= url('forum/topic/' . (int) $report['topic_id'] . (!empty($report['comment_id']) ? '#comentario-' . (int) $report['comment_id'] : '')) ?>">
                            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Abrir conteúdo
                        </a>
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
                    </footer>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

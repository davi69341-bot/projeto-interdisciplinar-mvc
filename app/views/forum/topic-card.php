<?php
/** Cartão reutilizável de tópico; participação anônima não revela iniciais do autor. */
$authorInitial = empty($topic['anonymous'])
    ? mb_strtoupper(mb_substr(trim((string) $topic['author_name']), 0, 1, 'UTF-8'), 'UTF-8')
    : '';
?>
<article class="forum-topic-card">
    <span class="forum-topic-icon" aria-hidden="true">
        <?php if ($authorInitial !== ''): ?>
            <?= e($authorInitial) ?>
        <?php else: ?>
            <i class="bi bi-person-fill" aria-hidden="true"></i>
        <?php endif; ?>
    </span>
    <div class="forum-topic-copy">
        <span class="forum-topic-category"><?= e($topic['category_name']) ?></span>
        <h3><a href="<?= url('forum/topic/' . (int) $topic['id']) ?>"><?= e($topic['title']) ?></a></h3>
        <p><?= e(mb_strimwidth($topic['body'], 0, 220, '…', 'UTF-8')) ?></p>
        <span class="forum-topic-prompt">
            <?= e($topic['author_name']) ?> ·
            <?= e(date('d/m/Y', strtotime($topic['created_at']))) ?> ·
            <?= (int) $topic['reply_count'] ?> <?= (int) $topic['reply_count'] === 1 ? 'resposta' : 'respostas' ?>
        </span>
    </div>
    <a class="forum-topic-arrow" href="<?= url('forum/topic/' . (int) $topic['id']) ?>"
        aria-label="Abrir tópico: <?= e($topic['title']) ?>">
        <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
    </a>
</article>

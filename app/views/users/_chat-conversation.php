<?php if ($chatContact): ?>
    <?php
    /** A imagem de fallback mantém o cabeçalho visível quando o contato não envia foto. */
    $activeChatAvatar = userImageAsset(
        $chatContact['profile_photo'] ?? null,
        'img/profile-avatar.svg'
    );
    ?>
    <header class="community-chat-conversation-header">
        <img src="<?= e($activeChatAvatar) ?>" alt="" class="community-chat-avatar">
        <div>
            <h3><?= e($chatContact['name']) ?> <?= e($chatContact['last_name']) ?></h3>
            <span>Conversa privada</span>
        </div>
        <a href="<?= url('user/show/' . (int) $chatContact['id']) ?>"
            aria-label="Ver perfil de <?= e($chatContact['name']) ?>">
            <i class="bi bi-person" aria-hidden="true"></i>
            <span>Perfil</span>
        </a>
    </header>

    <div class="community-chat-messages" role="log" aria-label="Mensagens da conversa" aria-live="polite">
        <?php if (!$chatMessages): ?>
            <p class="community-chat-empty-thread">
                Ainda não há mensagens. Você pode começar com um olá.
            </p>
        <?php else: ?>
            <?php foreach ($chatMessages as $chatMessage): ?>
                <?php $isOwnMessage = (int) $chatMessage['sender_id'] === $viewerId; ?>
                <article class="community-chat-bubble<?= $isOwnMessage ? ' is-own' : '' ?>">
                    <p><?= e($chatMessage['body']) ?></p>
                    <time datetime="<?= e(date(DATE_ATOM, strtotime($chatMessage['created_at']))) ?>">
                        <?= e(date('d/m H:i', strtotime($chatMessage['created_at']))) ?>
                    </time>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <form class="community-chat-compose" method="post" action="<?= url('user/sendMessage') ?>">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <input type="hidden" name="recipient_id" value="<?= (int) $chatContact['id'] ?>">
        <label class="visually-hidden" for="community-chat-message">Escreva sua mensagem</label>
        <textarea id="community-chat-message" name="message" rows="2" maxlength="2000"
            placeholder="Escreva uma mensagem..." required></textarea>
        <button type="submit" aria-label="Enviar mensagem">
            <i class="bi bi-send" aria-hidden="true"></i>
        </button>
    </form>
<?php else: ?>
    <div class="community-chat-welcome">
        <span><i class="bi bi-chat-heart" aria-hidden="true"></i></span>
        <h3>Uma conversa pode começar com um olá.</h3>
        <p>Escolha uma pessoa na lista para abrir uma conversa privada.</p>
    </div>
<?php endif; ?>

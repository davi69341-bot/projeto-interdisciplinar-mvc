<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="h3 mb-0"><?= e($title) ?></h1>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="<?= url('user/index') ?>">Voltar</a>
        <a class="btn btn-primary" href="<?= url('user/create') ?>">+ Novo usuário</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nome completo</th>
                    <th>E-mail</th>
                    <th>CPF</th>
                    <th>Nascimento</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= e($u['name'] . ' ' . $u['last_name']) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td><?= e(format_cpf($u['cpf'])) ?></td>
                        <td><?= e(format_date($u['birth_date'])) ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-secondary"
                                href="<?= url('user/show/' . (int) $u['id']) ?>">Ver</a>
                            <a class="btn btn-sm btn-primary"
                                href="<?= url('user/edit/' . (int) $u['id']) ?>">Editar</a>
                            <form class="d-inline" method="post"
                                action="<?= url('user/destroy/' . (int) $u['id']) ?>"
                                onsubmit="return confirm('Tem certeza de que deseja excluir este usuário?');">
                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                <button class="btn btn-sm btn-outline-danger" type="submit">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
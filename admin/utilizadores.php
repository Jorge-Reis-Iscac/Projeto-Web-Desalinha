<?php
require __DIR__ . '/inc/so-admin.php';
$titulo = 'Utilizadores';
$lista = $bd->query('SELECT id, nome, email, perfil, criado_em, telefone, aceita_novidades FROM utilizadores ORDER BY id')->fetchAll();
require __DIR__ . '/inc/cabecalho.php';
?>
<p class="mt-2">Contas registadas na base de dados. Apenas Jorge e Liliana podem administrar o website.</p>
<div class="admin-table"><table><thead><tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Novidades</th><th>Perfil</th><th>Data de registo</th></tr></thead><tbody>
<?php foreach ($lista as $u): ?><tr><td><?= (int)$u['id'] ?></td><td><?= e($u['nome']) ?><?= (int)$u['id'] === (int)$utilizador['id'] ? ' (tu)' : '' ?></td><td><?= e($u['email']) ?></td><td><?= e($u["telefone"] ?: "—") ?></td><td><?= $u["aceita_novidades"] ? "Sim" : "Não" ?></td><td><?= eAdmin($u) ? 'Administrador' : 'Cliente' ?></td><td><?= e($u['criado_em']) ?></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php require __DIR__ . '/inc/rodape.php'; ?>

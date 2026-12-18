<?php
require __DIR__ . '/inc/so-admin.php';
$titulo = 'Painel';
$totalProdutos = $bd->query('SELECT COUNT(*) FROM produtos')->fetchColumn();
$totalCategorias = $bd->query('SELECT COUNT(*) FROM categorias')->fetchColumn();
$totalUtilizadores = $bd->query('SELECT COUNT(*) FROM utilizadores')->fetchColumn();
require __DIR__ . '/inc/cabecalho.php';
?>
<p class="mt-2">Bem-vindo(a), <?= e($utilizador['nome']) ?>. A tua sessão está identificada como administrador.</p>
<div class="admin-stats">
<?php foreach (['produtos.php'=>['Produtos',$totalProdutos],'categorias.php'=>['Categorias',$totalCategorias],'utilizadores.php'=>['Utilizadores',$totalUtilizadores]] as $link=>$item): ?>
<a class="admin-card" href="<?= e($link) ?>"><p class="text-sm"><?= e($item[0]) ?></p><p class="font-titulo text-3xl font-bold mt-2"><?= (int)$item[1] ?></p><span class="admin-action text-sm">Consultar ↗</span></a>
<?php endforeach; ?>
</div>
<p class="mt-4 text-sm">A administração e o catálogo consultam a mesma base de dados SQLite.</p>
<?php require __DIR__ . '/inc/rodape.php'; ?>

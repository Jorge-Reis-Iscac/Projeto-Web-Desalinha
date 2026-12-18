<?php
require __DIR__ . '/inc/so-admin.php';
$titulo = 'Produtos';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();
    if (($_POST['acao'] ?? '') === 'apagar') {
        $stmt = $bd->prepare('DELETE FROM produtos WHERE id = ?');
        $stmt->execute([(int)($_POST['id'] ?? 0)]);
        redirecionar('produtos.php');
    }
}
$lista = $bd->query('SELECT p.*, c.nome AS categoria FROM produtos p JOIN categorias c ON c.id = p.categoria_id ORDER BY c.nome, p.nome')->fetchAll();
require __DIR__ . '/inc/cabecalho.php';
?>
<div class="admin-actions"><p><?= count($lista) ?> produtos na base de dados.</p><a class="admin-btn" href="produto.php">+ Novo produto</a></div>
<div class="admin-table"><table><thead><tr><th>Imagem</th><th>Nome</th><th>Categoria</th><th>Preço</th><th>Promoção</th><th>Ações</th></tr></thead><tbody>
<?php foreach ($lista as $p): ?>
<tr>
<td><img src="../<?= e(implode('/', array_map('rawurlencode', explode('/', $p['imagem'])))) ?>" alt="" loading="lazy"></td>
<td><?= e($p['nome']) ?></td><td><?= e($p['categoria']) ?></td><td><?= e(number_format($p['preco'], 2, ',', '.')) ?> €</td>
<td><?= e([''=>'—','metade'=>'50%','3por2'=>'Leva 3, paga 2','ambas'=>'50% + Leva 3, paga 2'][$p['promocao']]) ?></td>
<td><div class="flex gap-3"><a class="admin-action" href="produto.php?id=<?= (int)$p['id'] ?>">Editar</a>
<form method="post" onsubmit="return confirm('Apagar este produto da base de dados?')"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="acao" value="apagar"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="admin-delete" type="submit">Apagar</button></form></div></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php require __DIR__ . '/inc/rodape.php'; ?>
